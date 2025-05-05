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

        // Load all events with images and event_type
        $events = $this->fetchTable('Events')->find('all')->all();

        // Handle event selection submission
        if ($this->request->is(['post', 'put'])) {
            $data = $this->request->getData();

            // Store selected event ID in session
            $this->getRequest()->getSession()->write('Quote.event_id', $data['event_id']);

            return $this->redirect(['action' => 'step3']);
        }

        $this->set(compact('events'));
    }




    public function beforeFilter(\Cake\Event\EventInterface $event)
    {
        parent::beforeFilter($event);

        // Allow unauthenticated access to the quote steps
        $this->Authentication->addUnauthenticatedActions(['step1', 'step2', 'step3', 'step4', 'step5']);
    }


}
