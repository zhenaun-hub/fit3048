<?= $this->Html->css('cocktails') ?>
<?= $this->Html->script('autoSubmit') ?>

<div class="container mt-4">
    <main id="main-content" class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
        <h2 class="text-center mb-3">Event Reports</h2>

        <!-- Search & Add -->
        <div class="d-flex justify-content-between flex-wrap gap-2 mb-3">
            <div class="col-md-6">
                <?= $this->Form->create(null, ['type' => 'get', 'id' => 'filterForm']) ?>
                <div class="input-group">
                    <?= $this->Form->control('search', [
                        'type' => 'text',
                        'id' => 'searchName',
                        'value' => $this->request->getQuery('search'),
                        'class' => 'form-control',
                        'placeholder' => 'Search Name or Type',
                        'label' => false
                    ]) ?>
                </div>
                <?= $this->Form->end() ?>
            </div>

            <div>
                <?= $this->Html->link(
                    '<i class="bi bi-plus-circle"></i> Add Report',
                    ['action' => 'add'],
                    ['class' => 'btn btn-warning', 'escape' => false]
                ) ?>
            </div>
        </div>

        <!-- Table -->
        <table class="table table-striped table-bordered">
            <thead>
            <tr>
                <th>Event Name</th>
                <th>Date</th>
                <th>Event Type</th>
                <th>Total Cost</th>
                <th>Actions</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($eventReports as $report): ?>
                <?php
                $totalCost = 0.0;
                foreach ($report->event_report_items as $item) {
                    $totalCost += $item->cost;
                }
                ?>
                <tr>
                    <td><?= h($report->customer_event) ?></td>
                    <td><?= h($report->event_date->format('d/m/Y')) ?></td>
                    <td><?= h($report->event->event_type ?? 'N/A') ?></td>
                    <td>$<?= number_format($totalCost, 2) ?></td>
                    <td class="d-flex gap-2">
                        <?= $this->Html->link('View Consumed Products', ['action' => 'view', $report->id], ['class' => 'btn btn-info btn-sm']) ?>
                        <?= $this->Html->link('Edit', ['action' => 'edit', $report->id], ['class' => 'btn btn-success btn-sm']) ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>

        <?= $this->Paginator->numbers() ?>

        <!-- Back to Dashboard -->
        <div class="mt-4">
            <?= $this->Html->link('Back to Dashboard', ['controller' => 'Dashboard', 'action' => 'index'], [
                'class' => 'btn btn-light',
                'style' => 'border: 2px solid black; font-weight: bold;'
            ]) ?>
        </div>
    </main>
</div>

<script>
    // Enable auto-submit for search
    setupAutoSubmit('searchName', 'filterForm');
</script>
