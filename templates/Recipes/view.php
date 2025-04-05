<div class="container mt-5">
    <main id="main-content" class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
        <h2 class="mb-4">Recipe Details for: <?= h($cocktail->name) ?></h2>

        <div class="row mb-4">
            <div class="col-md-6">
                <?php if (!empty($cocktail->image)): ?>
                    <div class="cocktail-image my-3">
                        <?= $this->Html->image('cocktails/' . $cocktail->image, ['alt' => $cocktail->name, 'class' => 'img-fluid rounded', 'style' => 'max-width:300px;']) ?>
                    </div>
                <?php else: ?>
                    <p>No image uploaded for this cocktail.</p>
                <?php endif; ?>
            </div>
        </div>

        <table class="table table-bordered table-striped">
            <thead>
            <tr>
                <th>Stock Name</th>
                <th>Quantity Required (ml)</th>
                <th>Cost</th>
            </tr>
            </thead>
            <tbody>
            <?php if (isset($recipes) && count($recipes) > 0): ?>
                <?php foreach ($recipes as $recipe): ?>
                    <tr>
                        <td><?= h($recipe->stock->name) ?></td>
                        <td><?= h($recipe->quantity) ?> ml</td>
                        <td>$<?= number_format($recipe->quantity * $recipe->stock->cost_per_ml, 2) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="3" class="text-center">No ingredients found for this cocktail.</td>
                </tr>
            <?php endif; ?>
            </tbody>
        </table>

        <div class="mt-3">
            <strong>Estimated Total Cost: $<?= number_format($estimatedCost ?? 0, 2) ?></strong>
        </div>

        <?php if (!empty($cocktail->notes)): ?>
            <div class="mt-4 mb-3">
                <h4>Notes:</h4>
                <div class="card">
                    <div class="card-body">
                        <?= nl2br(h($cocktail->notes)) ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <div class="mt-4">
            <?= $this->Html->link('Back to Cocktail List', ['controller' => 'Cocktails', 'action' => 'index'], ['class' => 'btn btn-secondary']) ?>
            <?= $this->Html->link('Edit Recipe', ['controller' => 'Recipes', 'action' => 'edit', $cocktail->id], ['class' => 'btn btn-primary mx-2']) ?>
        </div>
    </main>
</div>
