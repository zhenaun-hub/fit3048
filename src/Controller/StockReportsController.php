<?php
declare(strict_types=1);

namespace App\Controller;
use Box\Spout\Writer\Common\Creator\WriterEntityFactory;
use Box\Spout\Common\Entity\Row;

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

    public function exportExcel()
    {
        // --------------------------------------------------
        // 1. Build the SAME filtered query used in index()
        // --------------------------------------------------
        $query = $this->StockReports->find()
            ->contain(['Stocks'])
            ->order(['StockReports.created' => 'DESC']);

        $search = trim((string)$this->request->getQuery('search'));
        if ($search !== '') {
            $query->where([
                'OR' => [
                    'Stocks.name LIKE'         => "%{$search}%",
                    'StockReports.action LIKE' => "%{$search}%",
                ]
            ]);
        }

        $from = $this->request->getQuery('from');
        $to   = $this->request->getQuery('to');
        if ($from && $to) {
            $fromDate = new \Cake\I18n\FrozenDate($from);
            $toDate   = (new \Cake\I18n\FrozenDate($to))->addDays(1);
            $query->where(function ($exp) use ($fromDate, $toDate) {
                return $exp->between('StockReports.created', $fromDate, $toDate);
            });
        }

        $rows = $query->all();   // pull everything (Spout streams efficiently)

        // --------------------------------------------------
        // 2. Create the XLSX in a temp file
        // --------------------------------------------------
        $writer = WriterEntityFactory::createXLSXWriter();

        // Spout writes to a real file path; use PHP temp
        $temp   = tmpfile();
        $tempUri= stream_get_meta_data($temp)['uri'];
        $writer->openToFile($tempUri);

        // Header row
        $writer->addRow(
            WriterEntityFactory::createRowFromArray(
                ['Stock', 'Size (ml)', 'Qty Δ (ml)', 'Action', 'Total Cost ($)', 'Date/Time']
            )
        );

        // Data rows
        foreach ($rows as $r) {
            $qty       = (float)$r->qty_change;                       // ← cast once
            $unitCost  = (float)($r->cost_after ?? $r->cost_before ?? 0);
            $totalCost = abs($qty) * $unitCost;

            $writer->addRow(WriterEntityFactory::createRowFromArray([
                $r->stock->name,
                $r->stock->size,
                $qty,                    // already float; Spout converts automatically
                $r->action,
                number_format($totalCost, 2),
                $r->created->format('Y-m-d H:i'),
            ]));
        }

        $writer->close();   // flush to disk

        // --------------------------------------------------
        // 3. Stream the temp file to the browser
        // --------------------------------------------------
        $filename = 'stock_reports_' . date('Ymd_His') . '.xlsx';
        $this->response = $this->response
            ->withType('application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
            ->withDownload($filename);

        $this->autoRender = false;      // no template
        readfile($tempUri);             // push file contents
        fclose($temp);                  // clean up temp file
    }
}
