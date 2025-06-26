<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * EventReportStocks Controller
 *
 * @property \App\Model\Table\EventReportStocksTable $EventReportStocks
 */
class EventReportStocksController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->EventReportStocks->find()
            ->contain(['EventReports', 'Stocks']);
        $eventReportStocks = $this->paginate($query);

        $this->set(compact('eventReportStocks'));
    }

    /**
     * View method
     *
     * @param string|null $id Event Report Stock id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $eventReportStock = $this->EventReportStocks->get($id, contain: ['EventReports', 'Stocks']);
        $this->set(compact('eventReportStock'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $eventReportStock = $this->EventReportStocks->newEmptyEntity();
        if ($this->request->is('post')) {
            $eventReportStock = $this->EventReportStocks->patchEntity($eventReportStock, $this->request->getData());
            if ($this->EventReportStocks->save($eventReportStock)) {
                $this->Flash->success(__('The event report stock has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The event report stock could not be saved. Please, try again.'));
        }
        $eventReports = $this->EventReportStocks->EventReports->find('list', limit: 200)->all();
        $stocks = $this->EventReportStocks->Stocks->find('list', limit: 200)->all();
        $this->set(compact('eventReportStock', 'eventReports', 'stocks'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Event Report Stock id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $eventReportStock = $this->EventReportStocks->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $eventReportStock = $this->EventReportStocks->patchEntity($eventReportStock, $this->request->getData());
            if ($this->EventReportStocks->save($eventReportStock)) {
                $this->Flash->success(__('The event report stock has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The event report stock could not be saved. Please, try again.'));
        }
        $eventReports = $this->EventReportStocks->EventReports->find('list', limit: 200)->all();
        $stocks = $this->EventReportStocks->Stocks->find('list', limit: 200)->all();
        $this->set(compact('eventReportStock', 'eventReports', 'stocks'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Event Report Stock id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $eventReportStock = $this->EventReportStocks->get($id);
        if ($this->EventReportStocks->delete($eventReportStock)) {
            $this->Flash->success(__('The event report stock has been deleted.'));
        } else {
            $this->Flash->error(__('The event report stock could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
