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
        // default ordering
        $query = $this->StockReports->find()
            ->contain(['Stocks'])        // join to get name / size
            ->order(['StockReports.created' => 'DESC']);

        // allow sorting by joined columns
        $this->paginate = [
            'limit'   => 25,
            'sortWhitelist' => [
                'StockReports.id',
                'StockReports.action',
                'StockReports.qty_change',
                'StockReports.created',
                'Stocks.name',
                'Stocks.size',
            ],
        ];

        $reports = $this->paginate($query);
        $this->set(compact('reports'));
    }

}
