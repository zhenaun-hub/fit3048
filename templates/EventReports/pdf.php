<style>
    body {
        font-family: Arial, sans-serif;
        font-size: 12px;
    }

    h3 {
        font-size: 14px;
        margin-bottom: 10px;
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
</style>

<h3>Event Reports from <?= h($from) ?> to <?= h($to) ?></h3>

<?php foreach ($eventReports as $report): ?>
    <div class="report-block">
        <p><strong>Event:</strong> <?= h($report->customer_event) ?> (<?= h($report->event_date->format('d M Y')) ?>)</p>
        <p><strong>Type:</strong> <?= h($report->event->event_type ?? 'N/A') ?></p>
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
                </tr>
                </thead>
                <tbody>
                <?php foreach ($report->event_report_items as $item): ?>
                    <tr>
                        <td><?= h($item->cocktail->name ?? 'Unknown') ?></td>
                        <td><?= h($item->quantity) ?></td>
                        <td><?= number_format($item->cost, 2) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
<?php endforeach; ?>
