<div class="container mt-5">
    <main id="main-content" class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
        <h2 class="mb-4">Edit Ingredients for: <?= h($cocktail->name) ?></h2>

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

        <!-- Cocktail Image Upload -->
        <div class="mb-3">
            <?= $this->Form->label('cocktail_image', 'Cocktail Image', ['class' => 'form-label fw-bold']) ?>
            <?= $this->Form->file('cocktail_image', [
                'id' => 'cocktail_image',
                'class' => 'form-control',
                'accept' => 'image/png, image/jpeg, image/jpg, image/gif'
            ]) ?>
        </div>

        <!-- Ingredients Table -->
        <div class="mb-3">
            <input type="text" id="stock-search" class="form-control" placeholder="Search stock by name...">
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                <tr>
                    <th>Select</th>
                    <th>Stock Name</th>
                    <th>Size (ml)</th>
                    <th>Available Qty (ml)</th>
                    <th>Quantity Required (ml)</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($stocks as $index => $stock): ?>
                    <?php
                    // Check if this stock is already in the recipe
                    $existing = null;
                    foreach ($existingRecipes as $recipe) {
                        if ($recipe->stock_id === $stock->id) {
                            $existing = $recipe;
                            break;
                        }
                    }
                    ?>
                    <tr>
                        <td>
                            <input type="checkbox" name="ingredients[<?= $index ?>][selected]"
                                   class="form-check-input"
                                <?= $existing ? 'checked' : '' ?>>
                            <input type="hidden" name="ingredients[<?= $index ?>][stock_id]" value="<?= $stock->id ?>">
                            <input type="hidden" name="ingredients[<?= $index ?>][cocktail_id]" value="<?= $cocktail->id ?>">
                        </td>
                        <td><?= h($stock->name) ?></td>
                        <td><?= h($stock->size) ?> ml</td>
                        <td><?= h($stock->quantity) ?> ml</td>
                        <td>
                            <input type="number"
                                   name="ingredients[<?= $index ?>][quantity]"
                                   class="form-control"
                                   min="1"
                                   value="<?= $existing ? h($existing->quantity) : '' ?>">
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Estimated Cost -->
        <div class="mt-3">
            <strong>Estimated Cost: </strong> $<?= number_format($estimatedCost, 2) ?>
        </div>

        <!-- Cocktail Notes -->
        <div class="mb-3 mt-3">
            <?= $this->Form->label('cocktail_notes', 'Cocktail Notes', ['class' => 'form-label fw-bold']) ?>
            <?= $this->Form->textarea('cocktail_notes', [
                'id' => 'cocktail_notes',
                'class' => 'form-control',
                'rows' => 4,
                'value' => $cocktail->notes
            ]) ?>
        </div>

        <!-- Action Buttons -->
        <div class="d-flex flex-column flex-md-row justify-content-between gap-2 mt-4">

            <?= $this->Form->button('Update Ingredients', [
                'class' => 'btn btn-primary',
                'onclick' => 'this.disabled=true; this.form.submit();'
            ]) ?>

            <?= $this->Html->link(
                '<i class="bi bi-arrow-left"></i> Back to Cocktail List',
                ['controller' => 'Cocktails', 'action' => 'index'],
                ['class' => 'btn btn-secondary', 'escape' => false]
            ) ?>

            <?= $this->Form->end() ?>

            <!-- Delete Cocktail Button -->
            <?= $this->Form->postLink(
                '<i class="bi bi-trash"></i> Delete Cocktail',
                ['controller' => 'Cocktails', 'action' => 'delete', $cocktail->id],
                [
                    'class' => 'btn btn-danger',
                    'confirm' => 'Are you sure you want to delete this cocktail and all its ingredients?',
                    'escape' => false
                ]
            ) ?>
        </div>
    </main>
</div>

<script>
    document.getElementById('stock-search').addEventListener('keyup', function () {
        const search = this.value.toLowerCase();
        document.querySelectorAll('table tbody tr').forEach(row => {
            const name = row.children[1].innerText.toLowerCase(); // Stock name column
            row.style.display = name.includes(search) ? '' : 'none';
        });
    });
</script>



