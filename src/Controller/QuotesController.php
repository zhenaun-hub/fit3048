<?php
declare(strict_types=1);

namespace App\Controller;
use Cake\Core\Configure;
use Cake\Mailer\Mailer;

/**
 * Quotes Controller
 *
 * @property \App\Model\Table\QuotesTable $Quotes
 */
class QuotesController extends AppController
{
    // Tells CakePHP to load HubspotComponent.php from src/Controller/Component/
    public $components = ['Hubspot'];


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
            }
            else {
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
        $minDuration = floatval($event->time_duration);
        $suburbs = [
            'Melbourne', 'Geelong', 'Ballarat', 'Bendigo', 'Shepparton', 'Warrnambool',
            'Traralgon', 'Wodonga', 'Sunbury', 'Frankston', 'Dandenong', 'Melton',
            'Mildura', 'Pakenham', 'Cranbourne', 'Rowville', 'Berwick', 'Hoppers Crossing',
            'Reservoir', 'Epping'
        ];

        $this->set(compact('minDuration', 'suburbs'));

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
            if ($duration < $minDuration) {
                $errors[] = "Duration must be at least {$minDuration} hours.";
            }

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
            ->all();

        $this->set(compact('packageList'));

        if ($this->request->is(['post', 'put'])) {
            $selectedPackageId = $this->request->getData('package_id');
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
        $eventPackage = $this->fetchTable('Eventpackages')->find()
            ->where(['event_id' => $eventId, 'package_id' => $packageId])
            ->contain(['Packages'])
            ->firstOrFail();

        // Price calculations
        $pricePerHour = floatval($eventPackage->price);
        $extraPricePerHour = floatval($eventPackage->extra_price ?? 0);
        $duration = floatval($eventData['duration']);
        $guests = intval($eventData['number_of_guest']);

        // Use event's minimum duration
        $includedDuration = floatval($this->fetchTable('Events')->get($eventId)->time_duration);
        $event = $this->fetchTable('Events')->get($eventId);
        $extraHours = max($duration - $includedDuration, 0);

        // New calculation logic
        $baseCost = $guests * $pricePerHour * $includedDuration;
        $extraCost = $guests * $extraPricePerHour * $extraHours;
        $totalPrice = $baseCost + $extraCost;

        $minPrice = floatval($eventPackage->package->min_price);
        $showMinPriceWarning = $totalPrice < $minPrice;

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
            'minPrice'
        ));

        $mailer = new Mailer('default');
        $mailer->setFrom(['info@cockatoococktails.com.au' => 'Cockatoo Cocktails'])
            ->setTo($customerData['customer_email'])
            ->setEmailFormat('html')
            ->setSubject('Cockatoo Cocktail - Quote Confirmation')
            ->viewBuilder()
            ->setTemplate('quote_confirmation')
            ->setLayout('default');

        $mailer->setViewVars([
            'customer' => $customerData,
            'event' => $event,
            'package' => $eventPackage->package,
            'eventData' => $eventData,
            'pricePerHour' => $pricePerHour,
            'extraPricePerHour' => $extraPricePerHour,
            'includedDuration' => $includedDuration,
            'extraHours' => $extraHours,
            'totalPrice' => $totalPrice
        ]);

        $mailer->deliver();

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
        $eventPackage = $this->fetchTable('Eventpackages')->find()
            ->where(['event_id' => $eventId, 'package_id' => $packageId])
            ->contain(['Packages'])
            ->firstOrFail();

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

        // Send to HubSpot
        $this->loadComponent('Hubspot');
        $this->Hubspot->sendQuoteToHubspot(
            [
                'firstname' => $customerData['customer_first_name'],
                'lastname' => $customerData['customer_last_name'],
                'email' => $customerData['customer_email'],
                'phone' => $customerData['customer_contact_number']
            ],
            [
                'dealname' => $event->event_type . ' - ' . $eventPackage->package->package_name,
                'amount' => $totalPrice,
                'closedate' => (new \DateTime($eventData['date_of_event']))->format('Y-m-d'),
                'description' =>
                    "Suburb: {$eventData['event_suburb']}\n" .
                    "Duration: {$eventData['duration']} hours\n" .
                    "Guests: {$eventData['number_of_guest']}\n" .
                    "Package: {$eventPackage->package->package_name}"
            ]
        );
    }




    public function beforeFilter(\Cake\Event\EventInterface $event)
    {
        parent::beforeFilter($event);

        // Allow unauthenticated access to the quote steps
        $this->Authentication->addUnauthenticatedActions(['step1', 'step2', 'step3', 'step4', 'step5', 'step6']);
    }


}
