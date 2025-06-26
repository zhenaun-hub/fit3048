<div class="container mt-5">
    <main id="main-content" class="col-md-9 ms-sm-auto col-lg-10 px-md-4">

        <h2 class="text-center mb-4">Edit Event Report</h2>

        <?= $this->Form->create($eventReport) ?>

        <!-- Event Info Card -->
        <div class="card mb-4 shadow-sm">
            <div class="card-body">
                <h5 class="card-title">Event Information</h5>

                <div class="mb-3">
                    <?= $this->Form->control('customer_event', [
                        'label' => 'Event Name',
                        'class' => 'form-control',
                        'required' => true
                    ]) ?>
                </div>

                <div class="mb-3">
                    <?= $this->Form->control('event_id', [
                        'label' => 'Event Type',
                        'options' => $events,
                        'class' => 'form-select',
                        'required' => true
                    ]) ?>
                </div>

                <div class="mb-3">
                    <?= $this->Form->control('event_date', [
                        'label' => 'Event Date',
                        'type' => 'date',
                        'class' => 'form-control',
                        'required' => true
                    ]) ?>
                </div>

                <div class="mb-3">
                    <?= $this->Form->control('notes', [
                        'label' => 'Notes',
                        'class' => 'form-control',
                        'rows' => 3
                    ]) ?>
                </div>
            </div>
        </div>

        <!-- Items Table -->
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="card-title">Consumed Cocktails</h5>

                <div id="item-container" class="table-responsive">
                    <table class="table table-bordered mt-3">
                        <thead>
                        <tr>
                            <th>Cocktail</th>
                            <th>Quantity</th>
                            <th>Cost ($)</th>
                            <th>Cost excl.GST($)</th>
                            <th></th>
                        </tr>
                        </thead>
                        <tbody id="item-body">
                        <?php $index = 0; ?>
                        <?php foreach ($eventReport->event_report_items as $i => $item): ?>
                            <tr class="item-row">
                                <td>
                                    <?= $this->Form->control("event_report_items.$i.cocktail_id", [
                                        'label' => false,
                                        'options' => $cocktails,
                                        'class' => 'form-select',
                                    ]) ?>
                                </td>
                                <td>
                                    <?= $this->Form->control("event_report_items.$i.quantity", [
                                        'label' => false,
                                        'type' => 'number',
                                        'class' => 'form-control',
                                    ]) ?>
                                </td>
                                <td>
                                    <?= $this->Form->control("event_report_items.$i.cost", [
                                        'label' => false,
                                        'type' => 'number',
                                        'step' => '0.01',
                                        'class' => 'form-control cost-input',
                                        'data-index' => $i,
                                    ]) ?>
                                </td>
                                <td>
                                    <input
                                        type="text"
                                        class="form-control cost-before-tax"
                                        id="cost-before-tax-<?= $i ?>"
                                        value="$<?= number_format($item->cost / 1.1, 2) ?>"
                                        readonly
                                    >
                                </td>
                                <td>
                                    <button type="button" class="btn btn-danger btn-sm remove-item">✖</button>
                                </td>
                            </tr>
                            <?php $index++; ?>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div class="mt-2">
                    <button type="button" class="btn btn-secondary btn-sm" onclick="addItem()">+ Add Another Row</button>
                </div>

            </div>
        </div>

        <!-- Consumed Stocks Table -->
        <div class="card shadow-sm mt-4">
            <div class="card-body">
                <h5 class="card-title">Consumed Stocks</h5>

                <div id="stock-container" class="table-responsive">
                    <table class="table table-bordered mt-3">
                        <thead>
                        <tr>
                            <th>Stock Item</th>
                            <th>Quantity (ml/unit)</th>
                            <th>Cost ($)</th>
                            <th>Cost excl.GST ($)</th>
                            <th></th>
                        </tr>
                        </thead>
                        <tbody id="stock-body">
                        <?php $stockIndex = 0; ?>
                        <?php foreach ($eventReport->event_report_stocks as $i => $item): ?>
                            <tr class="stock-row">
                                <td>
                                    <?= $this->Form->control("event_report_stocks.$i.stock_id", [
                                        'label' => false,
                                        'options' => $stocks,
                                        'class' => 'form-select'
                                    ]) ?>
                                </td>
                                <td>
                                    <?= $this->Form->control("event_report_stocks.$i.quantity", [
                                        'label' => false,
                                        'type' => 'number',
                                        'class' => 'form-control'
                                    ]) ?>
                                </td>
                                <td>
                                    <?= $this->Form->control("event_report_stocks.$i.cost", [
                                        'label' => false,
                                        'type' => 'number',
                                        'step' => '0.01',
                                        'class' => 'form-control stock-cost-input',
                                        'data-stock-index' => $i,
                                    ]) ?>
                                </td>
                                <td>
                                    <input type="text" class="form-control stock-cost-before-tax"
                                           id="stock-cost-before-tax-<?= $i ?>"
                                           value="$<?= number_format($item->cost / 1.1, 2) ?>" readonly>
                                </td>
                                <td>
                                    <button type="button" class="btn btn-danger btn-sm remove-stock">✖</button>
                                </td>
                            </tr>
                            <?php $stockIndex++; ?>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div class="mt-2">
                    <button type="button" class="btn btn-secondary btn-sm" onclick="addStock()">+ Add Another Stock</button>
                </div>
            </div>
        </div>


        <!-- Save & Delete Buttons -->
        <div class="d-flex justify-content-between align-items-center mt-4">
            <div>
                <?= $this->Form->button('Save Changes', ['class' => 'btn btn-primary']) ?>
            </div>

            <div>
                <?= $this->Form->end() ?> <!-- Close the form here to avoid nesting -->

                <?= $this->Form->postLink(
                    'Delete Report',
                    ['action' => 'delete', $eventReport->id],
                    [
                        'class' => 'btn btn-danger',
                        'confirm' => 'Are you sure you want to delete this report?'
                    ]
                ) ?>
            </div>
        </div>

        <!-- Back Button -->
        <div class="mt-4">
            <?= $this->Html->link('Back to Reports', ['action' => 'index'], [
                'class' => 'btn btn-secondary'
            ]) ?>
        </div>
        <br>
    </main>
</div>

<!-- JavaScript: Dynamic Cost Before Tax -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const costInputs = document.querySelectorAll('.cost-input');

        costInputs.forEach(input => {
            input.addEventListener('input', function() {
                const index = this.getAttribute('data-index');
                const cost = parseFloat(this.value.replace(/[^0-9.]/g, '')) || 0;
                const costBeforeTax = cost / 1.1;

                const taxInput = document.getElementById('cost-before-tax-' + index);
                if (taxInput) {
                    taxInput.value = '$' + costBeforeTax.toFixed(2); // ✅ 保留两位小数
                }
            });
        });
    });
</script>

<script>
    let itemIndex = <?= $index ?>; // start after the last existing index

    // Recalculate GST-free cost
    function bindCostEvents() {
        document.querySelectorAll('.cost-input').forEach(input => {
            input.addEventListener('input', function () {
                const index = this.getAttribute('data-index');
                const cost = parseFloat(this.value.replace(/[^0-9.]/g, '')) || 0;
                const costBeforeTax = cost / 1.1;
                const taxInput = document.getElementById('cost-before-tax-' + index);
                if (taxInput) {
                    taxInput.value = '$' + costBeforeTax.toFixed(2);
                }
            });
        });
    }

    // Remove row
    function bindRemoveButtons() {
        document.querySelectorAll('.remove-item').forEach(btn => {
            btn.onclick = function () {
                this.closest('.item-row').remove();
            };
        });
    }

    function addItem() {
        const tbody = document.getElementById('item-body');
        const row = document.createElement('tr');
        row.className = 'item-row';

        row.innerHTML = `
            <td>
                <select name="event_report_items[${itemIndex}][cocktail_id]" class="form-select" required>
                    <option value="">-- Select Cocktail --</option>
                    <?php foreach ($cocktails as $id => $name): ?>
                        <option value="<?= $id ?>"><?= h($name) ?></option>
                    <?php endforeach; ?>
                </select>
            </td>
            <td>
                <input type="number" name="event_report_items[${itemIndex}][quantity]" class="form-control" min="1" required>
            </td>
            <td>
                <input type="number" name="event_report_items[${itemIndex}][cost]" class="form-control cost-input" data-index="${itemIndex}" step="0.01" required>
            </td>
            <td>
                <input type="text" id="cost-before-tax-${itemIndex}" class="form-control cost-before-tax" value="$0.00" readonly>
            </td>
            <td>
                <button type="button" class="btn btn-danger btn-sm remove-item">✖</button>
            </td>
        `;

        tbody.appendChild(row);
        bindCostEvents();
        bindRemoveButtons();
        itemIndex++;
    }

    document.addEventListener('DOMContentLoaded', function () {
        bindCostEvents();
        bindRemoveButtons();
    });
</script>

<script>
    let stockIndex = <?= $stockIndex ?>;

    function addStock() {
        const tbody = document.getElementById('stock-body');
        const row = document.createElement('tr');
        row.className = 'stock-row';

        row.innerHTML = `
            <td>
                <select name="event_report_stocks[${stockIndex}][stock_id]" class="form-select" required>
                    <option value="">-- Select Stock --</option>
                    <?php foreach ($stocks as $id => $name): ?>
                        <option value="<?= $id ?>"><?= h($name) ?></option>
                    <?php endforeach; ?>
                </select>
            </td>
            <td>
                <input type="number" name="event_report_stocks[${stockIndex}][quantity]" class="form-control" step="0.01" min="0" required>
            </td>
            <td>
                <input type="number" name="event_report_stocks[${stockIndex}][cost]" class="form-control stock-cost-input" data-stock-index="${stockIndex}" step="0.01" required>
            </td>
            <td>
                <input type="text" id="stock-cost-before-tax-${stockIndex}" class="form-control stock-cost-before-tax" value="$0.00" readonly>
            </td>
            <td>
                <button type="button" class="btn btn-danger btn-sm remove-stock">✖</button>
            </td>
        `;

        tbody.appendChild(row);
        bindStockEvents();
        bindRemoveStock();
        stockIndex++;
    }

    function bindStockEvents() {
        document.querySelectorAll('.stock-cost-input').forEach(input => {
            input.addEventListener('input', function () {
                const index = this.getAttribute('data-stock-index');
                const cost = parseFloat(this.value.replace(/[^0-9.]/g, '')) || 0;
                const costBeforeTax = cost / 1.1;
                const taxInput = document.getElementById('stock-cost-before-tax-' + index);
                if (taxInput) {
                    taxInput.value = '$' + costBeforeTax.toFixed(2);
                }
            });
        });
    }

    function bindRemoveStock() {
        document.querySelectorAll('.remove-stock').forEach(btn => {
            btn.onclick = function () {
                this.closest('.stock-row').remove();
            };
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        bindStockEvents();
        bindRemoveStock();
    });
</script>

