<?= $this->Html->css('cocktails') ?>
<?= $this->Html->script('autoSubmit') ?>

<div class="container mt-4">
    <main id="main-content" class="col-md-9 ms-sm-auto col-lg-10 px-md-4">

        <!-- Heading -->
        <div class="text-center my-4">
            <h2 class="fw-bold">Stock Reports</h2>
            <hr class="w-100 mx-auto mb-4" />
        </div>

        <!-- Search + buttons row -->
        <?= $this->Form->create(null, ['type' => 'get', 'id' => 'filterForm']) ?>
        <div class="row g-3 mb-2">
            <div class="col-md-8">
                <div class="input-group">
                    <?= $this->Form->control('search', [
                        'id'          => 'searchName',
                        'value'       => $this->request->getQuery('search'),
                        'class'       => 'form-control',
                        'placeholder' => 'Search stock name or action…',
                        'label'       => false
                    ]) ?>
                </div>
            </div>
            <div class="col-md-4 text-end">
                <!-- optional: if you’ll build an “add manual report” page -->
                <?= $this->Html->link(
                    '<i class="bi bi-plus-circle"></i> Add Manual Entry',
                    ['action' => 'add'],
                    ['class' => 'btn btn-warning', 'escape' => false]
                ) ?>

                <?= $this->Html->link(
                    '<i class="bi bi-file-earmark-spreadsheet"></i> Export CSV',
                    ['action' => 'export'],
                    ['class' => 'btn btn-outline-dark', 'escape' => false]
                ) ?>
            </div>
        </div>

        <!-- Date‑range row -->
        <div class="row g-3 align-items-end mb-3">
            <div class="col-md-3">
                <?= $this->Form->control('from', [
                    'value'      => $this->request->getQuery('from'),
                    'label'      => 'From Date',
                    'templates'  => ['input' => '<input type="date" name="{{name}}"{{attrs}}/>'],
                    'class'      => 'form-control',
                ]) ?>
            </div>
            <div class="col-md-3">
                <?= $this->Form->control('to', [
                    'value'     => $this->request->getQuery('to'),
                    'label'     => 'To Date',
                    'templates' => ['input' => '<input type="date" name="{{name}}"{{attrs}}/>'],
                    'class'     => 'form-control',
                ]) ?>
            </div>
        </div>
        <?= $this->Form->end() ?>

        <!-- Report table -->
        <table class="table table-striped table-bordered">
            <thead>
            <tr>
                <th>Stock</th>
                <th>Size(ml)</th>
                <th>Qty Δ(ml)</th>
                <th>Action</th>
                <th>Total Cost($)</th>
                <th>Date/Time</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($reports as $row): ?>
                <?php
                $unitCost  = $row->cost_after ?? $row->cost_before ?? 0;
                $totalCost = abs($row->qty_change) * $unitCost;
                ?>
                <tr>
                    <td><?= h($row->stock->name) ?></td>
                    <td class="text-end"><?= h($row->stock->size) ?></td>
                    <td class="text-end"><?= number_format($row->qty_change, 1) ?></td>
                    <td><?= h($row->action) ?></td>
                    <td class="text-end">$<?= number_format($totalCost, 2) ?></td>
                    <td><?= $row->created->format('d M Y H:i') ?></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>

        <!-- Pagination -->
        <div class="d-flex justify-content-center">
            <?= $this->Paginator->first('<<') ?>
            <?= $this->Paginator->numbers() ?>
            <?= $this->Paginator->last('>>') ?>
        </div>

        <!-- Back to dashboard -->
        <div class="mt-4">
            <?= $this->Html->link('Back to Dashboard',
                ['controller' => 'Users', 'action' => 'dashboard'],
                ['class' => 'btn btn-light', 'style' => 'border: 2px solid black; font-weight: bold;']
            ) ?>
        </div>
    </main>
</div>

<script>
    // instant search
    setupAutoSubmit('searchName', 'filterForm');

    // auto‑submit date range
    const fromInput = document.querySelector('input[name="from"]');
    const toInput   = document.querySelector('input[name="to"]');
    const form      = document.getElementById('filterForm');
    function submitIfReady() { if (fromInput.value && toInput.value) form.submit(); }
    fromInput.addEventListener('change', submitIfReady);
    toInput.addEventListener('change', submitIfReady);
</script>
