<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Core\Configure;
use Cake\Mailer\Mailer;
use Cake\Mailer\Email;

/**
 * Quotes Controller
 *
 * @property \App\Model\Table\QuotesTable $Quotes
 */
class QuotesController extends AppController
{
    // Tells CakePHP to load HubspotComponent.php from src/Controller/Component/
    public $components = ['Hubspot'];


    public function initialize(): void
    {
        parent::initialize();
        $this->loadComponent('Hubspot');
    }

    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->Quotes->find()
            ->contain(['Events', 'Packages', 'Customers']);
        $quotes = $this->paginate($query);

        $this->set(compact('quotes'));
    }

    /**
     * View method
     *
     * @param string|null $id Quote id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $quote = $this->Quotes->get($id, contain: ['Events', 'Packages', 'Customers']);
        $this->set(compact('quote'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $quote = $this->Quotes->newEmptyEntity();
        if ($this->request->is('post')) {
            $quote = $this->Quotes->patchEntity($quote, $this->request->getData());
            if ($this->Quotes->save($quote)) {
                $this->Flash->success(__('The quote has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The quote could not be saved. Please, try again.'));
        }
        $events = $this->Quotes->Events->find('list', limit: 200)->all();
        $packages = $this->Quotes->Packages->find('list', limit: 200)->all();
        $customers = $this->Quotes->Customers->find('list', limit: 200)->all();
        $this->set(compact('quote', 'events', 'packages', 'customers'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Quote id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $quote = $this->Quotes->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $quote = $this->Quotes->patchEntity($quote, $this->request->getData());
            if ($this->Quotes->save($quote)) {
                $this->Flash->success(__('The quote has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The quote could not be saved. Please, try again.'));
        }
        $events = $this->Quotes->Events->find('list', limit: 200)->all();
        $packages = $this->Quotes->Packages->find('list', limit: 200)->all();
        $customers = $this->Quotes->Customers->find('list', limit: 200)->all();
        $this->set(compact('quote', 'events', 'packages', 'customers'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Quote id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $quote = $this->Quotes->get($id);
        if ($this->Quotes->delete($quote)) {
            $this->Flash->success(__('The quote has been deleted.'));
        } else {
            $this->Flash->error(__('The quote could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }

    public function step1()
    {
        // tells CakePHP to use the templates/layout/public.php file as the page layout
        // instead of the default templates/layout/default.php.
        $this->viewBuilder()->setLayout('public');

        $customer = $this->fetchTable('Customers')->newEmptyEntity();

        if ($this->request->is(['post', 'put'])) {
            $data = $this->request->getData();

            $customer = $this->fetchTable('Customers')->patchEntity($customer, $data);

            if ($customer->getErrors()) {
                $this->Flash->error('Please correct the errors before continuing.');
            } else {
                $this->getRequest()->getSession()->write('Quote.customer', $data);
                return $this->redirect(['action' => 'step2']);
            }
        }

        $this->set(compact('customer'));
    }


    public function step2()
    {
        $this->viewBuilder()->setLayout('public');

        if (!$this->getRequest()->getSession()->check('Quote.customer')) {
            $this->Flash->error('Please enter your details first.');
            return $this->redirect(['action' => 'step1']);
        }

        // ① fetch events for card grid
        $events = $this->fetchTable('Events')
            ->find('all')
            ->select(['id', 'event_type', 'image'])
            ->all();

        // ② handle the small POST form anchored to each card
        if ($this->request->is(['post', 'put'])) {
            $eventId = (int)$this->request->getData('event_id');

            // safety‑check: ensure the ID exists in the DB
            if (!$this->fetchTable('Events')->exists(['id' => $eventId])) {
                $this->Flash->error('Please select a valid event type.');
                return $this->redirect($this->request->getRequestTarget());
            }

            $this->getRequest()
                ->getSession()
                ->write('Quote.event_id', $eventId);

            return $this->redirect(['action' => 'step3']);
        }

        $this->set(compact('events'));
    }


    public function step3()
    {
        $this->viewBuilder()->setLayout('public');
        $session = $this->getRequest()->getSession();

        if (!$session->check('Quote.customer')) {
            $this->Flash->error('Please enter your details first.');
            return $this->redirect(['action' => 'step1']);
        }

        if (!$session->check('Quote.event_id')) {
            $this->Flash->error('Please select an event first.');
            return $this->redirect(['action' => 'step2']);
        }

        // ✅ Load minimum duration for the selected event
        $eventId = $session->read('Quote.event_id');
        $event = $this->fetchTable('Events')->get($eventId);
        $isMasterclass = stripos($event->event_type, 'masterclass') !== false;
        $minDuration = floatval($event->time_duration);
        $suburbs = [
            'Abbotsford', 'Aberfeldie', 'Aintree', 'Airport West', 'Albanvale',
            'Albert Park', 'Albion', 'Alphington', 'Altona', 'Altona Meadows',
            'Altona North', 'Ardeer', 'Armadale', 'Ascot Vale', 'Ashburton',
            'Ashwood', 'Aspendale', 'Aspendale Gardens', 'Attwood', 'Avondale Heights',
            'Balaclava', 'Balwyn', 'Balwyn North', 'Bayswater', 'Bayswater North',
            'Beaconsfield', 'Beaumaris', 'Belgrave', 'Belgrave Heights', 'Belgrave South',
            'Bellfield', 'Bentleigh', 'Bentleigh East', 'Berwick', 'Bittern',
            'Black Rock', 'Blackburn', 'Blackburn North', 'Blackburn South',
            'Blairgowrie', 'Bonbeach', 'Bonnie Brook', 'Boronia', 'Botanic Ridge',
            'Box Hill', 'Box Hill North', 'Box Hill South', 'Braeside', 'Braybrook',
            'Briar Hill', 'Brighton', 'Brighton East', 'Broadmeadows', 'Brookfield',
            'Brooklyn', 'Brunswick', 'Brunswick East', 'Brunswick West', 'Bulleen',
            'Bundoora', 'Burnley', 'Burnside', 'Burnside Heights', 'Burwood',
            'Burwood East', 'Cairnlea', 'Calder Park', 'Camberwell', 'Campbellfield',
            'Canterbury', 'Capel Sound', 'Carlton', 'Carlton North', 'Carnegie',
            'Caroline Springs', 'Carrum', 'Carrum Downs', 'Caulfield', 'Caulfield East',
            'Caulfield North', 'Caulfield South', 'Chadstone', 'Chelsea', 'Chelsea Heights',
            'Cheltenham', 'Chirnside Park', 'Clarinda', 'Clayton', 'Clayton South', 'Clifton Hill',
            'Clyde', 'Clyde North', 'Cobblebank', 'Coburg', 'Coburg North', 'Collingwood',
            'Coolaroo', 'Craigieburn', 'Cranbourne', 'Cranbourne East', 'Cranbourne North',
            'Cranbourne South', 'Cranbourne West', 'Cremorne', 'Crib Point', 'Croydon',
            'Croydon Hills', 'Croydon North', 'Croydon South', 'Dallas', 'Dandenong',
            'Dandenong North', 'Dandenong South', 'Deanside', 'Deepdene', 'Deer Park',
            'Delahey', 'Derrimut', 'Diamond Creek', 'Dingley Village', 'Docklands',
            'Doncaster', 'Doncaster East', 'Donvale', 'Doreen', 'Doveton', 'Dromana',
            'Eaglemont', 'East Melbourne', 'Edithvale', 'Elsternwick', 'Eltham',
            'Eltham North', 'Elwood', 'Emerald', 'Endeavour Hills', 'Epping',
            'Essendon', 'Essendon Fields', 'Essendon North', 'Essendon West',
            'Eumemmerring', 'Exford', 'Eynesbury', 'Fairfield', 'Fawkner',
            'Ferntree Gully', 'Fieldstone', 'Fitzroy', 'Fitzroy North',
            'Flemington', 'Footscray', 'Forest Hill', 'Frankston',
            'Frankston North', 'Frankston South', 'Fraser Rise', 'Gardenvale',
            'Gladstone Park', 'Glen Huntly', 'Glen Iris', 'Glen Waverley', 'Glenroy',
            'Gowanbrae', 'Grangefields', 'Greensborough', 'Greenvale', 'Hadfield',
            'Hallam', 'Hampton', 'Hampton East', 'Hampton Park', 'Harkness', 'Hastings',
            'Hawthorn', 'Hawthorn East', 'Heatherton', 'Heathmont', 'Heidelberg',
            'Heidelberg Heights', 'Heidelberg West', 'Highett', 'Hillside', 'Hoppers Crossing',
            'Hughesdale', 'Huntingdale', 'Hurstbridge', 'Ivanhoe', 'Ivanhoe East',
            'Jacana', 'Junction Village', 'Kealba', 'Keilor', 'Keilor Downs',
            'Keilor East', 'Keilor Lodge', 'Keilor North', 'Keilor Park',
            'Kensington', 'Kew', 'Kew East', 'Keysborough', 'Kilsyth', 'Kilsyth South',
            'Kings Park', 'Kingsbury', 'Kingsville', 'Knoxfield', 'Kooyong', 'Kurunjang',
            'Lalor', 'Langwarrin', 'Laverton', 'Laverton North', 'Lilydale', 'Lower Plenty',
            'Lynbrook', 'Lyndhurst', 'Lysterfield', 'Macleod', 'Mambourin', 'Maidstone',
            'Malvern', 'Malvern East', 'Manor Lakes', 'Maribyrnong', 'McCrae', 'McKinnon',
            'Meadow Heights', 'Melbourne', 'Melbourne Airport', 'Melton', 'Melton South',
            'Melton West', 'Mentone', 'Mernda', 'Middle Park', 'Mill Park', 'Mitcham',
            'Mont Albert', 'Montmorency', 'Montrose', 'Moonee Ponds', 'Moorabbin',
            'Moorabbin Airport', 'Mooroolbark', 'Mordialloc', 'Mornington', 'Mount Cottrell',
            'Mount Eliza', 'Mount Evelyn', 'Mount Martha', 'Mount Waverley', 'Mulgrave',
            'Murrumbeena', 'Narre Warren', 'Narre Warren North', 'Narre Warren South',
            'Newport', 'Niddrie', 'Noble Park', 'Noble Park North', 'North Melbourne',
            'North Warrandyte', 'Northcote', 'Notting Hill', 'Nunawading', 'Oak Park',
            'Oakleigh', 'Oakleigh East', 'Oakleigh South', 'Officer', 'Ormond', 'Pakenham',
            'Park Orchards', 'Parkdale', 'Parkville', 'Parwan', 'Pascoe Vale',
            'Pascoe Vale South', 'Patterson Lakes', 'Plenty', 'Plumpton', 'Point Cook',
            'Port Melbourne', 'Portsea', 'Prahran', 'Preston', 'Princes Hill',
            'Ravenhall', 'Research', 'Reservoir', 'Richmond', 'Ringwood', 'Ringwood East',
            'Ringwood North', 'Ripponlea', 'Rockbank', 'Rosanna', 'Rosebud',
            'Rowville', 'Roxburgh Park', 'Rye', 'Safety Beach', 'Sandringham',
            'Sassafras', 'Scoresby', 'Seabrook', 'Seaford', 'Seaholme', 'Seddon',
            'Selby', 'Somerton', 'Somerville', 'Sorrento', 'South Kingsville',
            'South Melbourne', 'South Morang', 'South Wharf', 'South Yarra', 'Southbank',
            'Spotswood', 'Springvale', 'Springvale South', 'St Albans', 'St Andrews Beach',
            'St Helena', 'St Kilda', 'St Kilda East', 'St Kilda West', 'Strathmore',
            'Strathmore Heights', 'Strathtulloh', 'Sunbury', 'Sunshine',
            'Sunshine North', 'Sunshine West', 'Surrey Hills', 'Sydenham',
            'Tarneit', 'Taylors Hill', 'Taylors Lakes', 'Tecoma', 'Templestowe',
            'Templestowe Lower', 'The Basin', 'Thomastown', 'Thornbury', 'Thornhill Park',
            'Toolern Vale', 'Toorak', 'Tootgarook', 'Tottenham', 'Travancore',
            'Truganina', 'Tullamarine', 'Tyabb', 'Upper Ferntree Gully', 'Upwey',
            'Vermont', 'Vermont South', 'Viewbank', 'Wantirna', 'Wantirna South',
            'Warrandyte', 'Warrandyte South', 'Warranwood', 'Waterways', 'Watsonia',
            'Watsonia North', 'Wattle Glen', 'Weir Views', 'Werribee', 'Werribee South',
        'West Footscray', 'West Melbourne', 'Westmeadows', 'Wheelers Hill',
            'Williams Landing', 'Williamstown', 'Williamstown North', 'Windsor',
            'Wollert', 'Wonga Park', 'Wyndham Vale', 'Yallambie', 'Yarraville',
        ];


        $this->set(compact('minDuration', 'suburbs', 'isMasterclass'));

        if ($this->request->is(['post', 'put'])) {
            $data = $this->request->getData();
            $errors = [];

            if (empty($data['date_of_event'])) {
                $errors[] = 'Please choose a date for the event.';
            }
            if (empty($data['event_suburb'])) {
                $errors[] = 'Suburb is required.';
            }
            if (empty($data['number_of_guest']) || $data['number_of_guest'] < 1) {
                $errors[] = 'Guests must be at least 1.';
            }

            $duration = isset($data['duration']) ? floatval($data['duration']) : 0;
//            if ($duration < $minDuration) {
//                $errors[] = "Duration must be at least {$minDuration} hours.";
//            }

            if ($errors) {
                foreach ($errors as $msg) {
                    $this->Flash->error($msg);
                }
            } else {
                $session->write('Quote.eventDetails', $data);
                return $this->redirect(['action' => 'step4']);
            }
        }
    }


    public function step4()
    {
        $this->viewBuilder()->setLayout('public');
        $session = $this->getRequest()->getSession();

        // Guard clause
        if (!$session->check('Quote.customer')) {
            $this->Flash->error('Please enter your details first.');
            return $this->redirect(['action' => 'step1']);
        }

        if (!$session->check('Quote.event_id')) {
            $this->Flash->error('Please select an event first.');
            return $this->redirect(['action' => 'step2']);
        }

        if (!$session->check('Quote.eventDetails')) {
            $this->Flash->error('Please enter your event preferences first.');
            return $this->redirect(['action' => 'step3']);
        }


        $eventId = $session->read('Quote.event_id');

        // Fetch event packages linked to the selected event
        $eventPackagesTable = $this->fetchTable('Eventpackages');
        $packageList = $eventPackagesTable->find()
            ->where(['event_id' => $eventId])
            ->contain(['Packages'])
            ->orderDesc('Packages.priority')
            ->all();

        $this->set(compact('packageList'));

        if ($this->request->is(['post', 'put'])) {
            $selectedPackageId = (int)$this->request->getData('package_id');
            if (!$selectedPackageId) {
                $this->Flash->error('Please select a package.');
                return;
            }

            $session->write('Quote.package_id', $selectedPackageId);
            return $this->redirect(['action' => 'step5']);
        }
    }


    public function step5()
    {
        $this->viewBuilder()->setLayout('public');
        $session = $this->getRequest()->getSession();

        // Guard clauses
        if (!$session->check('Quote.customer')) {
            $this->Flash->error('Please enter your details first.');
            return $this->redirect(['action' => 'step1']);
        }

        if (!$session->check('Quote.event_id')) {
            $this->Flash->error('Please select an event first.');
            return $this->redirect(['action' => 'step2']);
        }

        if (!$session->check('Quote.eventDetails')) {
            $this->Flash->error('Please enter your event preferences first.');
            return $this->redirect(['action' => 'step3']);
        }

        if (!$session->check('Quote.package_id')) {
            $this->Flash->error('Please select a package first.');
            return $this->redirect(['action' => 'step4']);
        }

        // Get session data
        $customerData = $session->read('Quote.customer');
        $eventData = $session->read('Quote.eventDetails');
        $eventId = $session->read('Quote.event_id');
        $packageId = $session->read('Quote.package_id');

        // Fetch EventPackage details including price and extra_price
        $eventPackage = $this->fetchTable('Eventpackages')->get(
            [$eventId, $packageId],                    // composite PK
            ['contain' => ['Packages']]
        );

        // Price calculations
        $pricePerHour = floatval($eventPackage->price);
        $extraPricePerHour = floatval($eventPackage->extra_price ?? 0);
        $duration = floatval($eventData['duration']);
        $guests = intval($eventData['number_of_guest']);

        // Use event's minimum duration
        $includedDuration = floatval($this->fetchTable('Events')->get($eventId)->time_duration);
        $extraHours = max($duration - $includedDuration, 0);

        // New calculation logic
        $baseCost = $guests * $pricePerHour;
        $extraCost = $guests * $extraPricePerHour * $extraHours;
        $totalPrice = $baseCost + $extraCost;

        $minPrice = floatval($eventPackage->package->min_price);
        $showMinPriceWarning = $totalPrice < $minPrice;

        $event = $this->fetchTable('Events')->get($eventId);
        $isMasterclass = stripos($event->event_type, 'masterclass') !== false;

        $this->set(compact(
            'customerData',
            'eventData',
            'eventPackage',
            'pricePerHour',
            'extraPricePerHour',
            'includedDuration',
            'extraHours',
            'baseCost',
            'extraCost',
            'guests',
            'duration',
            'totalPrice',
            'showMinPriceWarning',
            'minPrice',
            'event',
            'isMasterclass'
        ));
    }

    public function step6()
    {
        $this->viewBuilder()->setLayout('public');
        $session = $this->getRequest()->getSession();

        // Ensure session data exists
        if (!$session->check('Quote.customer') || !$session->check('Quote.event_id') || !$session->check('Quote.eventDetails') || !$session->check('Quote.package_id')) {
            $this->Flash->error('Session expired or incomplete data. Please start again.');
            return $this->redirect(['action' => 'step1']);
        }

        // Load data
        $customerData = $session->read('Quote.customer');
        $eventData = $session->read('Quote.eventDetails');
        $eventId = $session->read('Quote.event_id');
        $packageId = $session->read('Quote.package_id');

        $event = $this->fetchTable('Events')->get($eventId);
        $eventPackage = $this->fetchTable('Eventpackages')->get(
            [$eventId, $packageId],                    // composite PK
            ['contain' => ['Packages']]
        );

        // Price calculations
        $pricePerHour = floatval($eventPackage->price);
        $extraPricePerHour = floatval($eventPackage->extra_price ?? 0);
        $duration = floatval($eventData['duration']);
        $guests = intval($eventData['number_of_guest']);

        // Use event's minimum duration
        $includedDuration = floatval($event->time_duration);
        $extraHours = max($duration - $includedDuration, 0);

        // New calculation logic
        $baseCost = $guests * $pricePerHour * $includedDuration;
        $extraCost = $guests * $extraPricePerHour * $extraHours;
        $totalPrice = $baseCost + $extraCost;

        if ($this->request->is('post')) {
            // Save customer
            $customer = $this->fetchTable('Customers')->newEntity($customerData);
            $this->fetchTable('Customers')->save($customer);

            // Save quote
            $quote = $this->Quotes->newEmptyEntity();
            $quote->customer_id = $customer->id;
            $quote->event_id = $eventId;
            $quote->package_id = $packageId;
            $quote->quote_date = new \DateTime();
            $quote->total_price = $totalPrice;
            $this->Quotes->save($quote);

            // HubSpot
            $this->Hubspot->sendQuoteToHubspot([
                'firstname' => $customerData['customer_first_name'],
                'lastname' => $customerData['customer_last_name'],
                'email' => $customerData['customer_email'],
                'phone' => $customerData['customer_contact_number']
            ], [
                'dealname' => $event->event_type . ' - ' . $eventPackage->package->package_name,
                'amount' => $totalPrice,
                'closedate' => (new \DateTime($eventData['date_of_event']))->format('Y-m-d'),
                'description' =>
                    "Suburb: {$eventData['event_suburb']}\n" .
                    "Duration: {$eventData['duration']} hours\n" .
                    "Guests: {$eventData['number_of_guest']}\n" .
                    "Package: {$eventPackage->package->package_name}"
            ]);

            // Email
            $mailer = new Mailer('default');
            $mailer->setTo($customerData['customer_email'])
                ->setSubject('Your Cocktail Quote Request')
                ->setEmailFormat('html')
                ->setViewVars([
                    'customerName' => $customerData['customer_first_name'] . ' ' . $customerData['customer_last_name'],
                    'customerEmail' => $customerData['customer_email'],
                    'customerPhone' => $customerData['customer_contact_number'],
                    'eventName' => $event->event_type,
                    'eventDate' => $eventData['date_of_event'],
                    'packageName' => $eventPackage->package->package_name,
                    'quoteAmount' => number_format($totalPrice, 2)
                ]);
            $mailer->viewBuilder()
                ->setTemplate('quote_submission')
                ->setLayout('default'); // optional, or use 'quote' if you made a custom layout

            $mailer->deliver();

            // Clear session
            $session->delete('Quote');

            // Show thanks page
            return $this->redirect(['action' => 'thanks']);
        }

        // For GET – show confirmation
        $this->set(compact(
            'customerData', 'eventData', 'eventPackage',
            'pricePerHour', 'extraPricePerHour',
            'includedDuration', 'extraHours',
            'baseCost', 'extraCost', 'totalPrice', 'event'
        ));
    }


    public function beforeFilter(\Cake\Event\EventInterface $event)
    {
        parent::beforeFilter($event);

        // Allow unauthenticated access to the quote steps
        $this->Authentication->addUnauthenticatedActions(['step1', 'step2', 'step3', 'step4', 'step5', 'step6']);
    }


}
