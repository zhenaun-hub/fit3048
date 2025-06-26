<?php
declare(strict_types=1);

namespace App\Controller;

use Dompdf\Dompdf;
use Dompdf\Options;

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
        $search = $this->request->getQuery('search');
        $from = $this->request->getQuery('from');
        $to = $this->request->getQuery('to');

        $query = $this->EventReports->find('all', [
            'contain' => ['Events', 'EventReportItems', 'EventReportStocks']
        ]);

        if ($search) {
            $query->where([
                'OR' => [
                    'LOWER(EventReports.customer_event) LIKE' => '%' . strtolower($search) . '%',
                    'LOWER(Events.event_type) LIKE' => '%' . strtolower($search) . '%',
                ]
            ]);
        }

        if ($from && $to) {
            // Ensure both dates are valid
            try {
                $fromDate = new \DateTime($from);
                $toDate = new \DateTime($to);
                $query->where(function ($exp, $q) use ($fromDate, $toDate) {
                    return $exp->between('EventReports.event_date', $fromDate->format('Y-m-d'), $toDate->format('Y-m-d'));
                });
            } catch (\Exception $e) {
                // Optionally log or handle invalid date formats
            }
        }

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
        $eventReport = $this->EventReports->get($id, [
            'contain' => ['Events', 'EventReportItems' => ['Cocktails'], 'EventReportStocks' => ['Stocks']],
        ]);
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
        $events = $this->EventReports->Events->find('list')->toArray();
        $cocktails = $this->EventReports->EventReportItems->Cocktails->find('list')->toArray();
        $stocks = $this->EventReports->EventReportStocks->Stocks->find('list')->toArray();

        if ($this->request->is('post')) {
            $data = $this->request->getData();

            $eventReport = $this->EventReports->patchEntity(
                $eventReport,
                $data,
                ['associated' => ['EventReportItems', 'EventReportStocks']]
            );

            if ($this->EventReports->save($eventReport)) {
                $this->Flash->success(__('The event report has been saved.'));
                return $this->redirect(['action' => 'index']);
            }

            $this->Flash->error(__('The event report could not be saved. Please, try again.'));
        }

        $this->set(compact('eventReport', 'events', 'cocktails', 'stocks'));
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
        $eventReport = $this->EventReports->get($id, [
            'contain' => ['EventReportItems', 'EventReportStocks']
        ]);

        if ($this->request->is(['patch', 'post', 'put'])) {

            // Step 1: Remove all existing items
            $this->EventReports->EventReportItems->deleteAll(['event_report_id' => $id]);
            $this->EventReports->EventReportStocks->deleteAll(['event_report_id' => $id]);

            // Step 2: Patch new data
            $eventReport = $this->EventReports->patchEntity(
                $eventReport,
                $this->request->getData(),
                ['associated' => ['EventReportItems', 'EventReportStocks']]
            );

            if ($this->EventReports->save($eventReport)) {
                $this->Flash->success(__('The event report has been saved.'));
                return $this->redirect(['action' => 'index']);
            }

            $this->Flash->error(__('The event report could not be saved. Please, try again.'));
        }

        $events = $this->EventReports->Events->find('list')->toArray();
        $cocktails = $this->EventReports->EventReportItems->Cocktails->find('list')->toArray();
        $stocks = $this->EventReports->EventReportStocks->Stocks->find('list')->toArray();
        $this->set(compact('eventReport', 'events', 'cocktails', 'stocks'));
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

    public function downloadForm()
    {
        // Just render the form view (download_form.php)
    }

    public function downloadPdf()
    {
        $from = $this->request->getQuery('from');
        $to = $this->request->getQuery('to');

        if (!$from || !$to) {
            $this->Flash->error('Please provide a valid date range.');
            return $this->redirect(['action' => 'downloadForm']);
        }

        $eventReports = $this->EventReports->find('all', [
            'contain' => [
                'Events', 'EventReportItems' => ['Cocktails'],
                'EventReportStocks' => ['Stocks']
            ],
            'conditions' => [
                'EventReports.event_date >=' => $from,
                'EventReports.event_date <=' => $to
            ]
        ])->all();

        // Load the PDF view
        $this->viewBuilder()->disableAutoLayout();
        $this->viewBuilder()->setTemplate('pdf');
        $this->set(compact('eventReports', 'from', 'to'));

        // Render view as HTML
        $html = $this->render()->getBody();

        // Generate PDF
        $options = new Options();
        $options->set('defaultFont', 'DejaVu Sans');
        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        $dompdf->stream('EventReports_' . date('Ymd_His') . '.pdf', ['Attachment' => true]);

        return null;
    }



}
