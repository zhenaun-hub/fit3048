<div class="container mt-5">
    <main id="main-content" class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <h2>Add Ingredients to: <?= h($cocktail->name) ?></h2>

        <!-- Centered Flash Message -->
        <div class="container">
            <?php $flashMessage = $this->Flash->render(); ?>
            <?php if (!empty($flashMessage)): ?>
                <div id="flash-message" class="d-flex justify-content-center alert alert-primary" role="alert">
                    <?= $flashMessage ?>
                </div>
            <?php endif; ?>
        </div>

        <?= $this->Form->create(null, ['type' => 'file']) ?>
        <div class="mb-3">
            <label for="cocktail_image" class="form-label">Cocktail Image</label>
            <?= $this->Form->file('cocktail_image', [
                'id' => 'cocktail_image',
                'class' => 'form-control',
                'type' => 'file',
                'accept' => 'image/png, image/jpeg, image/jpg, image/gif'
            ]) ?>
        </div>
        <div class="mb-3">
            <input type="text" id="stock-search" class="form-control" placeholder="Search stock by name...">
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-striped" id="stock-table">
                <thead>
                <tr>
                    <th>Select</th>
                    <th>Stock Name</th>
                    <th>Volume size (ml)</th>
                    <th>Available Quantity (ml)</th>
                    <th>Quantity Needed (ml)</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($stocks as $index => $stock): ?>
                    <tr>
                        <td>
                            <input type="checkbox" name="ingredients[<?= $index ?>][selected]" class="stock-checkbox">
                            <input type="hidden" name="ingredients[<?= $index ?>][stock_id]" value="<?= $stock->id ?>">
                        </td>
                        <td><?= h($stock->name) ?></td>
                        <td><?= h($stock->size) ?> ml</td>
                        <td><?= h($stock->quantity) ?>
                            <?= $stock->quantity == 0 ? '<span class="text-danger"> (Out of stock)</span>' : '' ?>
                        <td>
                            <input type="number" name="ingredients[<?= $index ?>][quantity]" class="form-control" min="1">
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>


        <!-- Cost display -->
        <div class="mt-3">
            <strong>Estimated Cost: $<span id="estimated-cost">0.00</span></strong>
        </div>

        <div class="mb-3">
            <label for="cocktail_notes" class="form-label">Cocktail Notes</label>
            <?= $this->Form->textarea('cocktail_notes', [
                'id' => 'cocktail_notes',
                'rows' => 4,
                'class' => 'form-control',
                'placeholder' => 'Enter a description or special notes for this cocktail...'
            ]) ?>
        </div>

        <script>
            function calculateCost() {
                let rows = document.querySelectorAll('#stock-table tbody tr');
                let totalCost = 0;

                rows.forEach(row => {
                    const checkbox = row.querySelector('input[type="checkbox"]');
                    const qtyInput = row.querySelector('input[name*="[quantity]"]');
                    const stockIdInput = row.querySelector('input[name*="[stock_id]"]');
                    const stockId = stockIdInput.value;

                    if (checkbox.checked) {
                        const qty = parseFloat(qtyInput.value) || 0;
                        const costPerML = parseFloat(<?= json_encode(array_column($stocks, 'cost_per_ml', 'id')) ?>[stockId]);
                        totalCost += qty * costPerML;
                    }
                });

                document.getElementById('estimated-cost').innerText = totalCost.toFixed(2);
            }

            // Trigger cost calculation
            document.querySelectorAll('input[type="checkbox"], input[name*="[quantity]"]').forEach(input => {
                input.addEventListener('input', calculateCost);
            });
        </script>


    <div class="d-flex justify-content-between mt-4">
        <?= $this->Form->button('Save Ingredients', ['class' => 'btn btn-primary',
            'onclick' => 'this.disabled=true; this.form.submit();',]) ?>
        <?= $this->Html->link('Back to Cocktail List', ['controller' => 'Cocktails', 'action' => 'index'], ['class' => 'btn btn-secondary']) ?>
    </div>

        <!-- Validation Script: Prevent form submission if quantity is empty or invalid -->
        <script>
            document.querySelector('form').addEventListener('submit', function (e) {
                let hasError = false;
                const rows = document.querySelectorAll('#stock-table tbody tr');

                rows.forEach(row => {
                    const checkbox = row.querySelector('input[type="checkbox"]');
                    const quantityInput = row.querySelector('input[name*="[quantity]"]');

                    if (checkbox.checked) {
                        const qty = quantityInput.value.trim();

                        if (!qty || isNaN(qty) || Number(qty) <= 0) {
                            row.style.backgroundColor = '#ffe6e6'; // highlight row
                            hasError = true;
                        } else {
                            row.style.backgroundColor = '';
                        }
                    }
                });

                if (hasError) {
                    alert("Please enter a valid quantity (number > 0) for all selected ingredients.");
                    e.preventDefault(); // stop form submission
                }
            });
        </script>

    <?= $this->Form->end() ?>


    </main>
</div>

<script>
    // Simple stock search/filter
    document.getElementById('stock-search').addEventListener('keyup', function () {
        let search = this.value.toLowerCase();
        document.querySelectorAll('#stock-table tbody tr').forEach(row => {
            let name = row.children[1].innerText.toLowerCase();
            row.style.display = name.includes(search) ? '' : 'none';
        });
    });
</script>

