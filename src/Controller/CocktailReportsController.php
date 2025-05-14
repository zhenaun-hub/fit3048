<?php
declare(strict_types=1);

namespace App\Controller;
use Box\Spout\Writer\Common\Creator\WriterEntityFactory;
use Cake\I18n\FrozenDate;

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
        /* -------------------------------------------------
         * 1.  Build the SAME filtered query as index()
         * ------------------------------------------------- */
        $query = $this->CocktailReports
            ->find()
            ->contain(['Cocktails'])
            ->order(['CocktailReports.created' => 'DESC']);

        // text search: cocktail name OR action
        $search = trim((string)$this->request->getQuery('search'));
        if ($search !== '') {
            $query->where([
                'OR' => [
                    'Cocktails.name LIKE'         => "%{$search}%",
                    'CocktailReports.action LIKE' => "%{$search}%"
                ]
            ]);
        }

        // date‑range filter (inclusive)
        $from = $this->request->getQuery('from');
        $to   = $this->request->getQuery('to');
        if ($from && $to) {
            $fromDate = new FrozenDate($from);
            $toDate   = (new FrozenDate($to))->addDays(1);
            $query->where(function ($exp) use ($fromDate, $toDate) {
                return $exp->between('CocktailReports.created', $fromDate, $toDate);
            });
        }

        $rows = $query->all();

        /* -------------------------------------------------
         * 2.  Create the XLSX in a temp file (Spout)
         * ------------------------------------------------- */
        $writer = WriterEntityFactory::createXLSXWriter();
        $tmp    = tmpfile();                               // OS temp file
        $uri    = stream_get_meta_data($tmp)['uri'];
        $writer->openToFile($uri);

        // header
        $writer->addRow(
            WriterEntityFactory::createRowFromArray(
                ['Cocktail', 'Qty Δ', 'Action', 'Cost Each', 'Total Cost', 'Date / Time']
            )
        );

        // data
        foreach ($rows as $r) {
            $qty        = (float)$r->qty_change;
            $totalCost  = ($r->cost_each ?? 0) * abs($qty);

            $writer->addRow(WriterEntityFactory::createRowFromArray([
                $r->cocktail->name,
                $qty,
                $r->action,
                $r->cost_each,
                number_format($totalCost, 2),
                $r->created->format('Y-m-d H:i'),
            ]));
        }
        $writer->close();

        /* -------------------------------------------------
         * 3.  Stream to browser
         * ------------------------------------------------- */
        $binary = file_get_contents($uri);   // grab file contents
        fclose($tmp);                        // delete temp file

        // build download response
        $response = $this->response
            ->withType('application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
            ->withHeader(
                'Content-Disposition',
                'attachment; filename="cocktail_reports_' . date('Ymd_His') . '.xlsx"'
            )
            ->withStringBody($binary);

        ob_end_clean();      // discard any stray output (fixes “PK …” blob)
        $this->autoRender = false;
        return $response;
    }
}
