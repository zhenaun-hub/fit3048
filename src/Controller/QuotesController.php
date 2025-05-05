<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Quotes Controller
 *
 * @property \App\Model\Table\QuotesTable $Quotes
 */
class QuotesController extends AppController
{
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

        if ($this->request->is(['post', 'put'])) {
            $data = $this->request->getData();

            // Store customer info in session
            $this->getRequest()->getSession()->write('Quote.customer', $data);

            // ✅ Redirect to step2
            return $this->redirect(['action' => 'step2']);
        }
    }


    public function step2()
    {
        $this->viewBuilder()->setLayout('public');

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

        // guard: user must have completed step2
        if (!$session->check('Quote.event_id')) {
            if ($eventId) {
                $session->write('Quote.event_id', $eventId);
            } else {
                return $this->redirect(['action' => 'step2']);
            }
        }

        if ($this->request->is(['post', 'put'])) {
            // basic server‑side validation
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
            if (empty($data['duration']) || $data['duration'] <= 0) {
                $errors[] = 'Duration must be positive.';
            }

            if ($errors) {
                foreach ($errors as $msg) {
                    $this->Flash->error($msg);
                }
            } else {
                $session->write('Quote.eventDetails', $data);
            }
            // ① Compile payload for HubSpot
            $payload = [
                'customer'     => $session->read('Quote.customer'),
                'event'        => [
                    'id'   => $session->read('Quote.event_id'),
                    'type' => $this->fetchTable('Events')
                        ->get($session->read('Quote.event_id'))
                        ->event_type,
                ],
                'eventDetails' => $data,
            ];
            // Send to HubSpot (synchronously here; queue for prod)
            $hubspot = new HubSpotService();
            if (!$hubspot->sendDraftQuote($payload)) {
                $this->Flash->error(
                    'We could not sync your request to our booking system. '
                    . 'Please try again, or contact us directly.'
                );
                return $this->redirect(['action' => 'step3']);
            }

            // ③ Redirect to STEP4  – package selection
            return $this->redirect(['action' => 'step4']);

        }

        // no variables needed in the template, but keep method symmetrical
    }

    public function step4()
    {
        $this->viewBuilder()->setLayout('public');
        $session = $this->getRequest()->getSession();

        // Ensure step3 completed
        if (!$session->check('Quote.eventDetails')) {
            return $this->redirect(['action' => 'step3']);
        }

        // Pull packages relevant to the chosen event, or all
        $packages = $this->fetchTable('Packages')->find('all')->all();

        // Handle package selection
        if ($this->request->is(['post', 'put'])) {
            $packageId = (int)$this->request->getData('package_id');
            $session->write('Quote.package_id', $packageId);
            return $this->redirect(['action' => 'confirm']);
        }

        $this->set(compact('packages'));
    }
    public function beforeFilter(\Cake\Event\EventInterface $event)
    {
        parent::beforeFilter($event);

        // Allow unauthenticated access to the quote steps
        $this->Authentication->addUnauthenticatedActions(['step1', 'step2', 'step3', 'step4', 'step5']);
    }


}
