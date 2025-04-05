<div class="container mt-5">
    <main id="main-content" class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
        <h2 class="mb-4">Edit Ingredients for: <?= h($cocktail->name) ?></h2>

        <?= $this->Form->create($cocktail, ['type' => 'file']) ?>
        <table class="table table-bordered table-striped">
            <thead>
            <tr>
                <th>Stock Name</th>
                <th>Current Quantity Required (ml)</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($existingRecipes as $index => $recipe): ?>
                <tr>
                    <td><?= h($recipe->stock->name) ?></td>
                    <td>
                        <input type="hidden" name="ingredients[<?= $index ?>][stock_id]" value="<?= $recipe->stock_id ?>">
                        <input type="hidden" name="ingredients[<?= $index ?>][cocktail_id]" value="<?= $recipe->cocktail_id ?>">
                        <input type="number" name="ingredients[<?= $index ?>][quantity]" value="<?= h($recipe->quantity) ?>" class="form-control" min="1" required>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>

        <!-- Estimated Cost Display -->
        <div class="mt-3">
            <strong>Estimated Cost: $<?= number_format($estimatedCost, 2) ?></strong>
        </div>

        <div class="mb-3">
            <?= $this->Form->label('cocktail_notes', 'Cocktail Notes') ?>
            <?= $this->Form->textarea('cocktail_notes', [
                'id' => 'cocktail_notes',
                'class' => 'form-control',
                'rows' => 4,
                'value' => $cocktail->notes, // pre-fill the existing notes
            ]) ?>
        </div>

        <div class="mb-3">
            <label for="cocktail_image" class="form-label">Cocktail Image</label>
            <?= $this->Form->file('cocktail_image', [
                'id' => 'cocktail_image',
                'class' => 'form-control',
                'accept' => 'image/*'
            ]) ?>
            <small class="form-text text-muted">Select a new image to replace the current one</small>
        </div>

        <?php if (!empty($cocktail->image)): ?>
        <div class="mb-3">
            <label>Current Image:</label>
            <div>
                <img src="<?= $this->Url->image('cocktails/' . h($cocktail->image)) ?>" alt="Cocktail Image" class="img-thumbnail" style="max-height: 200px; max-width: 200px;">
            </div>
        </div>
        <?php endif; ?>

        <div id="image-preview" class="d-none mb-3">
            <label>New Image Preview:</label>
            <div>
                <img id="preview-img" src="#" alt="New Image Preview" class="img-thumbnail" style="max-height: 200px; max-width: 200px;">
            </div>
        </div>

        <div class="d-flex justify-content-between mt-4">
            <?= $this->Form->button('Update Ingredients', ['class' => 'btn btn-primary']) ?>
            <?= $this->Html->link('Back to Cocktail List', ['controller' => 'Cocktails', 'action' => 'index'], ['class' => 'btn btn-secondary']) ?>

        <?= $this->Form->end() ?>

            <!-- delete button should be outside the form -->
            <?= $this->Form->postLink(
                'Delete Cocktail',
                ['controller' => 'Cocktails', 'action' => 'delete', $cocktail->id],
                [
                    'confirm' => 'Are you sure you want to delete this cocktail and all its ingredients?',
                    'class' => 'btn btn-danger'
                ]
            ) ?>
        </div>
    </main>
</div>

<!-- 添加图片预览脚本 -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const imageInput = document.getElementById('cocktail_image');
        if (imageInput) {
            const previewContainer = document.getElementById('image-preview');
            const previewImage = document.getElementById('preview-img');

            imageInput.addEventListener('change', function() {
                const file = this.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.addEventListener('load', function() {
                        previewImage.setAttribute('src', this.result);
                        previewContainer.classList.remove('d-none');
                    });
                    reader.readAsDataURL(file);
                } else {
                    previewContainer.classList.add('d-none');
                }
            });
        }
    });
</script>


