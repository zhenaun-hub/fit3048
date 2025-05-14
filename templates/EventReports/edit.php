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

                <div class="table-responsive">
                    <table class="table table-bordered mt-3">
                        <thead>
                        <tr>
                            <th>Cocktail</th>
                            <th>Quantity</th>
                            <th>Cost ($)</th>
                            <th>Cost excl.GST($)</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($eventReport->event_report_items as $i => $item): ?>
                            <tr>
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

                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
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
