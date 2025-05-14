<?php
declare(strict_types=1);

namespace App\Controller;
use Box\Spout\Writer\Common\Creator\WriterEntityFactory;
use Box\Spout\Common\Entity\Row;
use Cake\I18n\FrozenDate;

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
        /* -------------------------------------------------
         * 1. Re‑build the filtered query (same as index)
         * ------------------------------------------------- */
        $query = $this->StockReports
            ->find()
            ->contain(['Stocks'])
            ->order(['StockReports.created' => 'DESC']);

        // text search: stock name OR action
        $search = trim((string)$this->request->getQuery('search'));
        if ($search !== '') {
            $query->where([
                'OR' => [
                    'Stocks.name LIKE'         => "%{$search}%",
                    'StockReports.action LIKE' => "%{$search}%"
                ]
            ]);
        }

        // date‑range
        $from = $this->request->getQuery('from');
        $to   = $this->request->getQuery('to');
        if ($from && $to) {
            $fromDate = new FrozenDate($from);
            $toDate   = (new FrozenDate($to))->addDays(1);          // inclusive
            $query->where(function ($exp) use ($fromDate, $toDate) {
                return $exp->between('StockReports.created', $fromDate, $toDate);
            });
        }

        $rows = $query->all();   // Spout streams efficiently, so no memory issue

        /* -------------------------------------------------
         * 2. Build XLSX in a temp file
         * ------------------------------------------------- */
        $writer = WriterEntityFactory::createXLSXWriter();
        $tmp    = tmpfile();                                      // OS temp file
        $uri    = stream_get_meta_data($tmp)['uri'];
        $writer->openToFile($uri);

        // header row
        $writer->addRow(WriterEntityFactory::createRowFromArray(
            ['Stock', 'Size (ml)', 'Qty Δ (ml)', 'Action', 'Total Cost ($)', 'Date / Time']
        ));

        // data rows
        foreach ($rows as $r) {
            $qty       = (float)$r->qty_change;
            $unitCost  = (float)($r->cost_after ?? $r->cost_before ?? 0);
            $totalCost = abs($qty) * $unitCost;

            $writer->addRow(WriterEntityFactory::createRowFromArray([
                $r->stock->name,
                $r->stock->size,
                $qty,
                $r->action,
                number_format($totalCost, 2),
                $r->created->format('Y-m-d H:i'),
            ]));
        }
        $writer->close();           // flush to disk

        /* -------------------------------------------------
         * 3. Stream to browser (no “PK…” blob)
         * ------------------------------------------------- */
        $binary = file_get_contents($uri);   // get XLSX bytes
        fclose($tmp);                        // delete temp file

        $filename  = 'stock_reports_' . date('Ymd_His') . '.xlsx';

        // build response
        $response = $this->response
            ->withType('application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
            ->withHeader(
                'Content-Disposition',
                'attachment; filename="' . $filename . '"'
            )
            ->withStringBody($binary);

        ob_end_clean();            // discard any accidental output before headers
        $this->autoRender = false; // skip view rendering
        return $response;
    }
}
