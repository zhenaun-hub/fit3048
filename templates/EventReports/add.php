<div class="container mt-5">
    <main id="main-content" class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h2 class="mb-4">Add New Event Report</h2>

                        <?= $this->Form->create($eventReport) ?>

                        <!-- Event Name -->
                        <div class="mb-3">
                            <?= $this->Form->control('customer_event', [
                                'label' => 'Event Name',
                                'class' => 'form-control',
                                'required' => true
                            ]) ?>
                        </div>

                        <!-- Event Type -->
                        <div class="mb-3">
                            <?= $this->Form->control('event_id', [
                                'label' => 'Event Type',
                                'options' => $events,
                                'empty' => 'Select Event Type',
                                'class' => 'form-select',
                                'required' => true
                            ]) ?>
                        </div>

                        <!-- Date -->
                        <div class="mb-3">
                            <?= $this->Form->control('event_date', [
                                'label' => 'Event Date',
                                'type' => 'date',
                                'class' => 'form-control',
                                'required' => true
                            ]) ?>
                        </div>

                        <!-- Optional Notes -->
                        <div class="mb-3">
                            <?= $this->Form->control('notes', [
                                'label' => 'Notes (Optional)',
                                'class' => 'form-control',
                                'rows' => 3
                            ]) ?>
                        </div>

                        <!-- Dynamic Item Entry -->
                        <h5 class="mt-4">Consumed Cocktails</h5>

                        <div id="item-container">
                            <?php for ($i = 0; $i < 1; $i++): ?>
                                <div class="row g-2 mb-3">
                                    <div class="col-md-5">
                                        <?= $this->Form->control("event_report_items.$i.cocktail_id", [
                                            'label' => 'Cocktail',
                                            'options' => $cocktails,
                                            'empty' => 'Select Cocktail',
                                            'class' => 'form-select',
                                            'required' => true
                                        ]) ?>
                                    </div>
                                    <div class="col-md-3">
                                        <?= $this->Form->control("event_report_items.$i.quantity", [
                                            'label' => 'Quantity  (Serve)',
                                            'type' => 'number',
                                            'min' => 1,
                                            'class' => 'form-control',
                                            'required' => true
                                        ]) ?>
                                    </div>
                                    <div class="col-md-3">
                                        <?= $this->Form->control("event_report_items.$i.cost", [
                                            'label' => 'Cost ($)',
                                            'type' => 'number',
                                            'step' => '0.01',
                                            'class' => 'form-control',
                                            'required' => true
                                        ]) ?>
                                    </div>
                                </div>
                            <?php endfor; ?>
                        </div>

                        <div class="mb-3">
                            <button type="button" class="btn btn-secondary btn-sm" onclick="addItem()">+ Add Another Item</button>
                        </div>

                        <h5 class="mt-4">Consumed Stocks</h5>

                        <div id="stock-container">
                            <?php for ($i = 0; $i < 1; $i++): ?>
                                <div class="row g-2 mb-3">
                                    <div class="col-md-5">
                                        <?= $this->Form->control("event_report_stocks.$i.stock_id", [
                                            'label' => 'Stock Item',
                                            'options' => $stocks,
                                            'empty' => 'Select Stock',
                                            'class' => 'form-select',
                                            'required' => true
                                        ]) ?>
                                    </div>
                                    <div class="col-md-3">
                                        <?= $this->Form->control("event_report_stocks.$i.quantity", [
                                            'label' => 'Quantity (ml/unit)',
                                            'type' => 'number',
                                            'step' => '0.01',
                                            'class' => 'form-control',
                                            'required' => true
                                        ]) ?>
                                    </div>
                                    <div class="col-md-3">
                                        <?= $this->Form->control("event_report_stocks.$i.cost", [
                                            'label' => 'Cost ($)',
                                            'type' => 'number',
                                            'step' => '0.01',
                                            'class' => 'form-control',
                                            'required' => true
                                        ]) ?>
                                    </div>
                                </div>
                            <?php endfor; ?>
                        </div>

                        <div class="mb-3">
                            <button type="button" class="btn btn-secondary btn-sm" onclick="addStock()">+ Add Another Stock</button>
                        </div>


                        <div class="d-flex flex-column flex-md-row justify-content-between gap-2 mt-3">
                            <?= $this->Form->button('Save Report', [
                                'class' => 'btn btn-primary',
                                'onclick' => 'this.disabled=true; this.form.submit();'
                            ]) ?>

                            <?= $this->Html->link(
                                '<i class="bi bi-arrow-left"></i> Back to Reports',
                                ['action' => 'index'],
                                ['class' => 'btn btn-secondary', 'escape' => false]
                            ) ?>
                        </div>

                        <?= $this->Form->end() ?>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<script>
    let itemIndex = 1;

    function addItem() {
        const container = document.getElementById('item-container');
        const row = document.createElement('div');
        row.classList.add('row', 'g-2', 'mb-3');
        row.innerHTML = `
            <div class="col-md-5">
                <label for="event-report-items-${itemIndex}-cocktail-id">Cocktail</label>
                <select name="event_report_items[${itemIndex}][cocktail_id]" class="form-select" required>
                    <option value="">-- Select Cocktail --</option>
                    <?php foreach ($cocktails as $id => $name): ?>
                        <option value="<?= $id ?>"><?= h($name) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label for="event-report-items-${itemIndex}-quantity">Quantity</label>
                <input type="number" name="event_report_items[${itemIndex}][quantity]" class="form-control" min="1" required>
            </div>
            <div class="col-md-3">
                <label for="event-report-items-${itemIndex}-cost">Cost ($)</label>
                <input type="number" name="event_report_items[${itemIndex}][cost]" class="form-control" step="0.01" required>
            </div>
        `;
        container.appendChild(row);
        itemIndex++;
    }
</script>

<script>
    let stockIndex = 1;

    function addStock() {
        const container = document.getElementById('stock-container');
        const row = document.createElement('div');
        row.classList.add('row', 'g-2', 'mb-3');
        row.innerHTML = `
        <div class="col-md-5">
            <label>Stock Item</label>
            <select name="event_report_stocks[${stockIndex}][stock_id]" class="form-select" required>
                <option value="">-- Select Stock --</option>
                <?php foreach ($stocks as $id => $name): ?>
                    <option value="<?= $id ?>"><?= h($name) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3">
            <label>Quantity</label>
            <input type="number" name="event_report_stocks[${stockIndex}][quantity]" class="form-control" step="0.01" required>
        </div>
        <div class="col-md-3">
            <label>Cost ($)</label>
            <input type="number" name="event_report_stocks[${stockIndex}][cost]" class="form-control" step="0.01" required>
        </div>
    `;
        container.appendChild(row);
        stockIndex++;
    }
</script>

