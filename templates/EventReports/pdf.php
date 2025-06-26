<style>
    body {
        font-family: Arial, sans-serif;
        font-size: 12px;
    }

    h3 {
        font-size: 22px; /* Increased from 14px to 18px */
        font-decoration: underline;
        margin-bottom: 12px;
    }

    .report-block {
        margin-bottom: 20px;
        page-break-inside: avoid;
    }

    .report-block p {
        margin: 2px 0;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        font-size: 11px;
        margin-top: 5px;
    }

    table, th, td {
        border: 1px solid #888;
    }

    th, td {
        padding: 4px;
        text-align: left;
    }

    th {
        background-color: #f0f0f0;
    }

    .summary-title {
        font-size: 13px;
        font-weight: bold;
        margin-top: 10px;
        margin-bottom: 10px;
    }

    hr {
        border: none;
        border-top: 1px solid #aaa;
        margin: 15px 0;
    }
</style>


<h3>Event Reports from <?= h($from) ?> to <?= h($to) ?></h3>

<?php
$totalCost = 0;
$totalCostBeforeTax = 0;
$cocktailSummary = [];
$stockSummary = [];

// Aggregate data
foreach ($eventReports as $report) {
    foreach ($report->event_report_items as $item) {
        $cocktailName = $item->cocktail->name ?? 'Unknown';
        $cocktailSummary[$cocktailName]['qty'] = ($cocktailSummary[$cocktailName]['qty'] ?? 0) + $item->quantity;
        $cocktailSummary[$cocktailName]['cost'] = ($cocktailSummary[$cocktailName]['cost'] ?? 0) + $item->cost;
        $cocktailSummary[$cocktailName]['costBeforeTax'] = ($cocktailSummary[$cocktailName]['costBeforeTax'] ?? 0) + ($item->cost / 1.1);
        $totalCost += $item->cost;
        $totalCostBeforeTax += ($item->cost / 1.1);
    }
}

foreach ($eventReports as $report) {
    foreach ($report->event_report_stocks as $stockItem) {
        $stockName = $stockItem->stock->name ?? 'Unknown';
        $stockSummary[$stockName]['qty'] = ($stockSummary[$stockName]['qty'] ?? 0) + $stockItem->quantity;
        $stockSummary[$stockName]['cost'] = ($stockSummary[$stockName]['cost'] ?? 0) + $stockItem->cost;
        $stockSummary[$stockName]['costBeforeTax'] = ($stockSummary[$stockName]['costBeforeTax'] ?? 0) + ($stockItem->cost / 1.1);
        $totalCost += $stockItem->cost;
        $totalCostBeforeTax += ($stockItem->cost / 1.1);
    }
}
?>

<!-- Total and Cocktail Summary -->
<div class="summary-title" style="font-size: 16px; color: #0d6efd;">
    Total Cost for All Events: $<?= number_format($totalCost, 2) ?><br>
    Total Cost Before Tax: $<?= number_format($totalCostBeforeTax, 2) ?>
</div>

<?php if (!empty($cocktailSummary)): ?>
    <div class="summary-title">Total Consumed Cocktails</div>
    <table>
        <thead>
        <tr>
            <th>Cocktail</th>
            <th>Total Quantity</th>
            <th>Total Cost ($)</th>
            <th>Total Cost excl.GST($)</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($cocktailSummary as $cocktail => $data): ?>
            <tr>
                <td><?= h($cocktail) ?></td>
                <td><?= $data['qty'] ?></td>
                <td><?= number_format($data['cost'], 2) ?></td>
                <td><?= number_format($data['costBeforeTax'], 2) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php if (!empty($stockSummary)): ?>
    <div class="summary-title">Total Consumed Stocks</div>
    <table>
        <thead>
        <tr>
            <th>Stock</th>
            <th>Total Quantity</th>
            <th>Total Cost ($)</th>
            <th>Total Cost excl.GST($)</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($stockSummary as $stock => $data): ?>
            <tr>
                <td><?= h($stock) ?></td>
                <td><?= $data['qty'] ?></td>
                <td><?= number_format($data['cost'], 2) ?></td>
                <td><?= number_format($data['costBeforeTax'], 2) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>


<hr>

<!-- Detailed Event Reports -->
<?php foreach ($eventReports as $report): ?>
    <?php
    $reportTotalCost = 0;
    foreach ($report->event_report_items as $item) {
        $reportTotalCost += $item->cost;
    }
    foreach ($report->event_report_stocks as $stockItem) {
        $reportTotalCost += $stockItem->cost;
    }
    $reportTotalCostBeforeTax = $reportTotalCost / 1.1;
    ?>
    <div class="report-block">
        <p><strong>Event:</strong> <?= h($report->customer_event) ?> (<?= h($report->event_date->format('d M Y')) ?>)</p>
        <p><strong>Type:</strong> <?= h($report->event->event_type ?? 'N/A') ?></p>
        <p><strong>Total Cost:</strong> $<?= number_format($reportTotalCost, 2) ?> | <strong>Cost excl.GST($)</strong> $<?= number_format($reportTotalCostBeforeTax, 2) ?></p>
        <?php if (!empty($report->notes)): ?>
            <p><strong>Notes:</strong> <?= h($report->notes) ?></p>
        <?php endif; ?>

        <?php if (!empty($report->event_report_items)): ?>
            <table>
                <thead>
                <tr>
                    <th>Cocktail</th>
                    <th>Qty</th>
                    <th>Cost ($)</th>
                    <th>Cost excl.GST($)</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($report->event_report_items as $item): ?>
                    <tr>
                        <td><?= h($item->cocktail->name ?? 'Unknown') ?></td>
                        <td><?= h($item->quantity) ?></td>
                        <td><?= number_format($item->cost, 2) ?></td>
                        <td><?= number_format($item->cost / 1.1, 2) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>

        <?php if (!empty($report->event_report_stocks)): ?>
            <table>
                <thead>
                <tr>
                    <th>Stock</th>
                    <th>Qty</th>
                    <th>Cost ($)</th>
                    <th>Cost excl.GST($)</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($report->event_report_stocks as $stockItem): ?>
                    <tr>
                        <td><?= h($stockItem->stock->name ?? 'Unknown') ?></td>
                        <td><?= h($stockItem->quantity) ?></td>
                        <td><?= number_format($stockItem->cost, 2) ?></td>
                        <td><?= number_format($stockItem->cost / 1.1, 2) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>

    </div>

<?php endforeach; ?>
