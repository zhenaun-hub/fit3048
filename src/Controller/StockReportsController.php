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
        $query = $this->StockReports
            ->find()
            ->contain(['Stocks'])
            ->order(['StockReports.created' => 'DESC']);

        $reports = $this->paginate(
            $query,
            [                 // ← paginator config goes here
                'limit'          => 25,
                'sortableFields' => [     // Cake 4.4 / 4.5
                    'StockReports.id',
                    'StockReports.action',
                    'StockReports.qty_change',
                    'StockReports.created',
                    'Stocks.name',
                    'Stocks.size',
                ],
            ]
        );

        $this->set(compact('reports'));
    }
}
