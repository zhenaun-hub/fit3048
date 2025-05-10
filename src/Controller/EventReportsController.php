<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * EventReports Controller
 *
 * @property \App\Model\Table\EventReportsTable $EventReports
 */
class EventReportsController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->EventReports->find()
            ->contain(['Events']);
        $eventReports = $this->paginate($query);

        $this->set(compact('eventReports'));
    }

    /**
     * View method
     *
     * @param string|null $id Event Report id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $eventReport = $this->EventReports->get($id, contain: ['Events', 'EventReportItems']);
        $this->set(compact('eventReport'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $eventReport = $this->EventReports->newEmptyEntity();
        if ($this->request->is('post')) {
            $eventReport = $this->EventReports->patchEntity($eventReport, $this->request->getData());
            if ($this->EventReports->save($eventReport)) {
                $this->Flash->success(__('The event report has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The event report could not be saved. Please, try again.'));
        }
        $events = $this->EventReports->Events->find('list', limit: 200)->all();
        $this->set(compact('eventReport', 'events'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Event Report id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $eventReport = $this->EventReports->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $eventReport = $this->EventReports->patchEntity($eventReport, $this->request->getData());
            if ($this->EventReports->save($eventReport)) {
                $this->Flash->success(__('The event report has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The event report could not be saved. Please, try again.'));
        }
        $events = $this->EventReports->Events->find('list', limit: 200)->all();
        $this->set(compact('eventReport', 'events'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Event Report id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $eventReport = $this->EventReports->get($id);
        if ($this->EventReports->delete($eventReport)) {
            $this->Flash->success(__('The event report has been deleted.'));
        } else {
            $this->Flash->error(__('The event report could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
