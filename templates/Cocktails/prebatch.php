<div class="container mt-5">
    <main id="main-content" class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
        <h2 class="mb-4">Prebatch Cocktail: <?= h($cocktail->name) ?></h2>

        <?= $this->Form->create(null) ?>
        <div class="mb-3">
            <?= $this->Form->control('quantity', [
                'type' => 'number',
                'label' => 'Quantity to Produce',
                'min' => 1,
                'default' => 1,
                'class' => 'form-control',
                'required' => true,
                'id' => 'quantity-input',
            ]) ?>
        </div>

        <h4>Ingredients:</h4>
        <table class="table table-bordered table-striped">
            <thead>
            <tr>
                <th>Stock Name</th>
                <th>Required Quantity per Cocktail (ml)</th>
                <th>Available Stock (ml)</th>
                <th>Cost per ml</th>
                <th>Total Required Quantity (ml)</th>
                <th>Total Cost</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($cocktail->recipes as $recipe): ?>
                <tr>
                    <td><?= h($recipe->stock->name) ?></td>
                    <td><?= h($recipe->quantity) ?></td>
                    <td><?= h($recipe->stock->quantity) ?></td>
                    <td>$<?= h(number_format($recipe->stock->cost_per_ml, 2)) ?></td>
                    <td class="total-required" data-quantity="<?= h($recipe->quantity) ?>">0</td>
                    <td class="total-cost" data-cost-per-ml="<?= h($recipe->stock->cost_per_ml) ?>">$0.00</td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>

        <div class="mb-3">
            <strong>Estimated Total Cost: </strong> <span id="estimated-total-cost">$0.00</span>
        </div>

        <div class="d-flex justify-content-between mt-4">
            <?= $this->Form->button('Confirm Prebatch', ['class' => 'btn btn-primary',
                'onclick' => 'this.disabled=true; this.form.submit();',]) ?>
            <?= $this->Html->link('Back to Cocktail List', ['action' => 'index'], ['class' => 'btn btn-secondary']) ?>
        </div>
        <?= $this->Form->end() ?>
    </main>
</div>

<script>
    document.getElementById('quantity-input').addEventListener('input', function () {
        let quantity = parseInt(this.value) || 0;
        let totalCost = 0;

        document.querySelectorAll('.total-required').forEach(function (element) {
            let requiredPerCocktail = parseFloat(element.getAttribute('data-quantity'));
            let totalRequired = requiredPerCocktail * quantity;
            element.textContent = totalRequired.toFixed(2);

            let costPerMl = parseFloat(element.nextElementSibling.getAttribute('data-cost-per-ml'));
            let totalIngredientCost = totalRequired * costPerMl;
            element.nextElementSibling.textContent = '$' + totalIngredientCost.toFixed(2);

            totalCost += totalIngredientCost;
        });

        document.getElementById('estimated-total-cost').textContent = '$' + totalCost.toFixed(2);
    });
</script>

