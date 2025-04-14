<div class="container mt-5">
    <main id="main-content" class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
        <h2 class="mb-4">Recipe Details for: <?= h($cocktail->name) ?></h2>

        <?php if (!empty($cocktail->image)): ?>
            <?= $this->Html->image('cocktails/' . $cocktail->image, ['alt' => $cocktail->name,
                'class' => 'img-fluid rounded shadow-sm mb-3',
                'style' => 'max-width:300px; height:auto;']) ?>
        <?php else: ?>
            <p>No image uploaded for this cocktail.</p>
        <?php endif; ?>

        <table class="table table-bordered table-striped">
            <thead>
            <tr>
                <th>Stock Name</th>
                <th>Volume size (ml)</th>
                <th>Quantity Required (ml)</th>
                <th>Cost</th>
                <th>Cost (excl. GST)</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($recipes as $recipe): ?>
                <tr>
                    <td><?= h($recipe->stock->name) ?></td>
                    <td><?= h($recipe->stock->size) ?> ml</td>
                    <td><?= h($recipe->quantity) ?> ml</td>

                    <?php
                    $totalCostIncl = $recipe->quantity * $recipe->stock->cost_per_ml;
                    $totalCostExcl = $totalCostIncl / 1.1;
                    $gst = $totalCostIncl - $totalCostExcl;
                    ?>
                    <td>
                        $<?= $this->Number->format($totalCostIncl, ['places' => 2]) ?>
                    </td>
                    <td>
                        $<?= $this->Number->format($totalCostExcl, ['places' => 2]) ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>

        <div class="mt-2">
            <strong>Estimated Total Cost: $<?= number_format($estimatedCost, 2) ?></strong>
        </div>

        <div class="mt-2">
            <strong>Serving Size:</strong>
            <?= $this->Number->format($cocktail->serving_size, ['places' => 2]) ?> ml
        </div>

        <?php if (!empty($cocktail->notes)): ?>
            <div class="mb-3">
                <strong>Notes:</strong>
                <p><?= h($cocktail->notes) ?></p>
            </div>
        <?php endif; ?>

        <div class="mt-4">
            <?= $this->Html->link('Back to Cocktail List', ['controller' => 'Cocktails', 'action' => 'index'], ['class' => 'btn btn-secondary']) ?>
        </div>
    </main>
</div>
