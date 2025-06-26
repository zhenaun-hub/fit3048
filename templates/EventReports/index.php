<?= $this->Html->css('cocktails') ?>
<?= $this->Html->script('autoSubmit') ?>

<div class="container mt-4">
    <main id="main-content" class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
        <div class="text-center my-4">
            <h2 class="fw-bold">Event Reports</h2>
            <hr class="w-100 mx-auto mb-4" />
        </div>


        <!-- Search + Add Row -->
        <div class="row g-3 mb-2">
            <div class="col-md-8">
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
<!--                    <button class="btn btn-primary" type="submit">Search</button>-->
                </div>
            </div>
            <div class="col-md-4 text-end">
                <?= $this->Html->link(
                    '<i class="bi bi-plus-circle"></i> Add Report',
                    ['action' => 'add'],
                    ['class' => 'btn btn-warning', 'escape' => false]
                ) ?>

                <?= $this->Html->link(
                    '<i class="bi bi-file-earmark-pdf"></i> Export as PDF',
                    ['action' => 'downloadForm'],
                    ['class' => 'btn btn-outline-dark', 'escape' => false]
                ) ?>
            </div>
        </div>

        <!-- Date Range Row -->
        <div class="row g-3 align-items-end mb-3">
            <div class="col-md-3">
                <?= $this->Form->control('from', [
                    'type' => 'text',
                    'value' => $this->request->getQuery('from'),
                    'label' => 'From Date',
                    'templates' => ['input' => '<input type="date" name="{{name}}"{{attrs}}/>'],
                    'class' => 'form-control',
                ]) ?>
            </div>
            <div class="col-md-3">
                <?= $this->Form->control('to', [
                    'type' => 'text',
                    'value' => $this->request->getQuery('to'),
                    'label' => 'To Date',
                    'templates' => ['input' => '<input type="date" name="{{name}}"{{attrs}}/>'],
                    'class' => 'form-control',
                ]) ?>
            </div>
        </div>
        <?= $this->Form->end() ?>


        <!-- Table -->
        <table class="table table-striped table-bordered">
            <thead>
            <tr>
                <th>Event Name</th>
                <th>Date</th>
                <th>Event Type</th>
                <th>Total Cost</th>
                <th>Total Cost (excl.GST)</th>
                <th>Actions</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($eventReports as $report): ?>
                <?php
                $totalCost = 0.0;
                // Add cocktail costs
                foreach ($report->event_report_items as $item) {
                    $totalCost += $item->cost;
                }
                // Add stock costs
                if (!empty($report->event_report_stocks)) {
                    foreach ($report->event_report_stocks as $stock) {
                        $totalCost += $stock->cost;
                    }
                }
                $costBeforeTax = $totalCost / 1.1;
                ?>

                <tr>
                    <td><?= h($report->customer_event) ?></td>
                    <td><?= h($report->event_date->format('d/m/Y')) ?></td>
                    <td><?= h($report->event->event_type ?? 'N/A') ?></td>
                    <td>$<?= number_format($totalCost, 2) ?></td>
                    <td>$<?= number_format($costBeforeTax, 2) ?></td>
                    <td class="d-flex gap-2">
                        <?= $this->Html->link('View Consumed Products', ['action' => 'view', $report->id], ['class' => 'btn btn-info btn-sm','style' => ' color:white;border: 2px solid black;font-weight: bold']) ?>
                        <?= $this->Html->link('Edit', ['action' => 'edit', $report->id], ['class' => 'btn btn-success btn-sm','style' => ' border: 2px solid black;font-weight: bold']) ?>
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

<script>
    // Auto-submit when both date fields are selected
    const fromInput = document.querySelector('input[name="from"]');
    const toInput = document.querySelector('input[name="to"]');
    const form = document.getElementById('filterForm');

    function checkAndSubmitDateFilter() {
        if (fromInput.value && toInput.value) {
            form.submit();
        }
    }

    fromInput.addEventListener('change', checkAndSubmitDateFilter);
    toInput.addEventListener('change', checkAndSubmitDateFilter);
</script>
