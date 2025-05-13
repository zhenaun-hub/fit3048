<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * StockReports Controller
 *
 * @property \App\Model\Table\StockReportsTable $StockReports
 */
class StockReportsController extends AppController
{
    public function index()
    {
        // ------------------------------------------------------
        // 0. build the base query
        // ------------------------------------------------------
        $query = $this->StockReports
            ->find()
            ->contain(['Stocks'])
            ->order(['StockReports.created' => 'DESC']);

        // ------------------------------------------------------
        // 1. free‑text search  (name OR action)
        // ------------------------------------------------------
        $search = trim((string)$this->request->getQuery('search'));
        if ($search !== '') {
            $query->where([
                'OR' => [
                    'Stocks.name LIKE'        => "%{$search}%",
                    'StockReports.action LIKE'=> "%{$search}%",
                ]
            ]);
        }

        // ------------------------------------------------------
        // 2. date‑range filter (created BETWEEN from & to)
        // ------------------------------------------------------
        $from = $this->request->getQuery('from');
        $to   = $this->request->getQuery('to');

        if ($from && $to) {
            try {
                $fromDate = new \Cake\I18n\FrozenDate($from);
                $toDate   = new \Cake\I18n\FrozenDate($to);
                $toDate   = $toDate->addDays(1);            // include full end‑day
                $query->where(function ($exp) use ($fromDate, $toDate) {
                    return $exp->between('StockReports.created', $fromDate, $toDate);
                });
            } catch (\Exception $e) {
                // invalid dates – ignore filter or flash a warning
            }
        }

        // ------------------------------------------------------
        // 3. pagination with sortable fields
        // ------------------------------------------------------
        $reports = $this->paginate($query, [
            'limit' => 25          // no sortableFields list
        ]);

        $this->set(compact('reports', 'search', 'from', 'to'));
    }
}
