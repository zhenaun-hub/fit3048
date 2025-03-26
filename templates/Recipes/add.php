<div class="container mt-5">
    <main id="main-content" class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <h2>Add Ingredients to: <?= h($cocktail->name) ?></h2>

    <?= $this->Form->create(null) ?>
    <div class="mb-3">
        <input type="text" id="stock-search" class="form-control" placeholder="Search stock by name...">
    </div>

    <table class="table table-bordered table-striped" id="stock-table">
        <thead>
        <tr>
            <th>Select</th>
            <th>Stock Name</th>
            <th>Available Quantity (ml)</th>
            <th>Quantity Needed (ml)</th>
            <th>Note</th>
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
                <td><?= h($stock->quantity) ?></td>
                <td>
                    <input type="number" name="ingredients[<?= $index ?>][quantity]" class="form-control" min="1">
                </td>
                <td>
                    <input type="text" name="ingredients[<?= $index ?>][note]" class="form-control">
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <div class="d-flex justify-content-between mt-4">
        <?= $this->Form->button('Save Ingredients', ['class' => 'btn btn-primary']) ?>
        <?= $this->Html->link('Back to Cocktail List', ['controller' => 'Cocktails', 'action' => 'index'], ['class' => 'btn btn-secondary']) ?>
    </div>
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

