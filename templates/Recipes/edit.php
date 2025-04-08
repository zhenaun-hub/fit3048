<div class="container mt-5">
    <main id="main-content" class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
        <h2 class="mb-4">Edit Ingredients for: <?= h($cocktail->name) ?></h2>

        <?= $this->Form->create(null, ['type' => 'file']) ?>

        <!-- Cocktail Image Upload -->
        <div class="mb-3">
            <?= $this->Form->label('cocktail_image', 'Cocktail Image', ['class' => 'form-label fw-bold']) ?>
            <?= $this->Form->file('cocktail_image', [
                'id' => 'cocktail_image',
                'class' => 'form-control'
            ]) ?>
        </div>

        <!-- Ingredients Table -->
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
            <tr>
                <th>Stock Name</th>
                <th>Quantity Required (ml)</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($existingRecipes as $index => $recipe): ?>
                <tr>
                    <td><?= h($recipe->stock->name) ?></td>
                    <td>
                        <?= $this->Form->hidden("ingredients[$index][stock_id]", ['value' => $recipe->stock_id]) ?>
                        <?= $this->Form->hidden("ingredients[$index][cocktail_id]", ['value' => $recipe->cocktail_id]) ?>
                        <?= $this->Form->control("ingredients[$index][quantity]", [
                            'label' => false,
                            'type' => 'number',
                            'class' => 'form-control',
                            'min' => 1,
                            'value' => $recipe->quantity,
                            'required' => true
                        ]) ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>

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



