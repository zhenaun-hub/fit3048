<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * EventReportItems Controller
 *
 * @property \App\Model\Table\EventReportItemsTable $EventReportItems
 */
class EventReportItemsController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->EventReportItems->find()
            ->contain(['EventReports', 'Cocktails']);
        $eventReportItems = $this->paginate($query);

        $this->set(compact('eventReportItems'));
    }

    /**
     * View method
     *
     * @param string|null $id Event Report Item id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $eventReportItem = $this->EventReportItems->get($id, contain: ['EventReports', 'Cocktails']);
        $this->set(compact('eventReportItem'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $eventReportItem = $this->EventReportItems->newEmptyEntity();
        if ($this->request->is('post')) {
            $eventReportItem = $this->EventReportItems->patchEntity($eventReportItem, $this->request->getData());
            if ($this->EventReportItems->save($eventReportItem)) {
                $this->Flash->success(__('The event report item has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The event report item could not be saved. Please, try again.'));
        }
        $eventReports = $this->EventReportItems->EventReports->find('list', limit: 200)->all();
        $cocktails = $this->EventReportItems->Cocktails->find('list', limit: 200)->all();
        $this->set(compact('eventReportItem', 'eventReports', 'cocktails'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Event Report Item id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $eventReportItem = $this->EventReportItems->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $eventReportItem = $this->EventReportItems->patchEntity($eventReportItem, $this->request->getData());
            if ($this->EventReportItems->save($eventReportItem)) {
                $this->Flash->success(__('The event report item has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The event report item could not be saved. Please, try again.'));
        }
        $eventReports = $this->EventReportItems->EventReports->find('list', limit: 200)->all();
        $cocktails = $this->EventReportItems->Cocktails->find('list', limit: 200)->all();
        $this->set(compact('eventReportItem', 'eventReports', 'cocktails'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Event Report Item id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $eventReportItem = $this->EventReportItems->get($id);
        if ($this->EventReportItems->delete($eventReportItem)) {
            $this->Flash->success(__('The event report item has been deleted.'));
        } else {
            $this->Flash->error(__('The event report item could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
