<div class="container mt-5">
    <main id="main-content" class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <h2>Edit Ingredients for: <?= h($cocktail->name) ?></h2>

    <?= $this->Form->create() ?>
    <table class="table table-bordered table-striped">
        <thead>
        <tr>
            <th>Stock Name</th>
            <th>Current Quantity (ml)</th>
            <th>New Quantity (ml)</th>
            <th>Note</th>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($existingRecipes as $index => $recipe): ?>
            <tr>
                <td><?= h($recipe->stock->name) ?></td>
                <td><?= h($recipe->stock->quantity + $recipe->quantity) ?></td>
                <td>
                    <input type="hidden" name="ingredients[<?= $index ?>][id]" value="<?= $recipe->id ?>">
                    <input type="number" name="ingredients[<?= $index ?>][quantity]" value="<?= $recipe->quantity ?>" class="form-control" min="1">
                </td>
                <td>
                    <input type="text" name="ingredients[<?= $index ?>][note]" value="<?= h($recipe->note) ?>" class="form-control">
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <div class="d-flex justify-content-between mt-4">
        <?= $this->Form->button('Update Ingredients', ['class' => 'btn btn-primary']) ?>
        <?= $this->Html->link('Back to Cocktail List', ['controller' => 'Cocktails', 'action' => 'index'], ['class' => 'btn btn-secondary']) ?>
    </div>
    <?= $this->Form->end() ?>
    </main>
</div>
