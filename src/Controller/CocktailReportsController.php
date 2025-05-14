<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * CocktailReports Controller
 *
 * @property \App\Model\Table\CocktailReportsTable $CocktailReports
 */
class CocktailReportsController extends AppController
{
    public function index()
    {
        $query = $this->CocktailReports
            ->find()
            ->contain(['Cocktails'])                      // join to get names
            ->order(['CocktailReports.created' => 'DESC']);

        /* ------------- search filter ------------- */
        $search = trim((string)$this->request->getQuery('search'));
        if ($search !== '') {
            $query->where([
                'OR' => [
                    'Cocktails.name LIKE'          => "%{$search}%",
                    'CocktailReports.action LIKE'  => "%{$search}%"
                ]
            ]);
        }

        /* ------------- date‑range filter ---------- */
        $from = $this->request->getQuery('from');
        $to   = $this->request->getQuery('to');
        if ($from && $to) {
            $fromDate = new \Cake\I18n\FrozenDate($from);
            $toDate   = (new \Cake\I18n\FrozenDate($to))->addDays(1);
            $query->where(function ($exp) use ($fromDate, $toDate) {
                return $exp->between('CocktailReports.created', $fromDate, $toDate);
            });
        }

        /* ------------- paginate (no sorting links) */
        $reports = $this->paginate($query, ['limit' => 25]);
        $this->set(compact('reports', 'search', 'from', 'to'));
    }

    /* -------- Excel export (Spout) ------------- */
    public function exportExcel()
    {
        $query = $this->CocktailReports
            ->find()
            ->contain(['Cocktails'])
            ->order(['CocktailReports.created' => 'DESC']);

        /* repeat filters exactly as above … */

        $rows = $query->all();

        $writer = \Box\Spout\Writer\Common\Creator\WriterEntityFactory::createXLSXWriter();
        $tmp    = tmpfile();
        $uri    = stream_get_meta_data($tmp)['uri'];
        $writer->openToFile($uri);

        $writer->addRow(\Box\Spout\Writer\Common\Creator\WriterEntityFactory::createRowFromArray(
            ['Cocktail', 'Qty Δ', 'Action', 'Cost Each', 'Total Cost', 'Date/Time']
        ));

        foreach ($rows as $r) {
            $totalCost = ($r->cost_each ?? 0) * abs((float)$r->qty_change);
            $writer->addRow(\Box\Spout\Writer\Common\Creator\WriterEntityFactory::createRowFromArray([
                $r->cocktail->name,
                $r->qty_change,
                $r->action,
                $r->cost_each,
                number_format($totalCost, 2),
                $r->created->format('Y-m-d H:i'),
            ]));
        }

        $writer->close();

        $this->response = $this->response
            ->withType('application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
            ->withDownload('cocktail_reports_' . date('Ymd_His') . '.xlsx');

        $this->autoRender = false;
        readfile($uri);
        fclose($tmp);
    }
}
