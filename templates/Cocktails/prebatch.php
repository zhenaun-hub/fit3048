<div class="container mt-5">
    <main id="main-content" class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
        <h2>Prebatch for: <?= h($cocktail->name) ?></h2>

        <!-- Centered Flash Message -->
        <div class="container">
            <?php $flashMessage = $this->Flash->render(); ?>
            <?php if (!empty($flashMessage)): ?>
                <div id="flash-message" class="d-flex justify-content-center alert alert-danger" role="alert">
                    <?= $flashMessage ?>
                </div>
            <?php endif; ?>

            <?= $this->fetch('content') ?>
        </div>


        <?= $this->Form->create($cocktail) ?>
        <div class="mb-3">
            <label for="pouches">Number of 1L Pouches</label>
            <?= $this->Form->number('pouches', [
                'min' => 1,
                'id' => 'pouches',           // We'll reference this in JS
                'class' => 'form-control',
                'required' => true
            ]) ?>
        </div>

        <h4>Ingredients:</h4>
        <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead>
            <tr>
                <th>Stock Name</th>
                <th>Required per Cocktail (ml)</th>
                <th>Available Stock (ml)</th>
                <th>Cost per ml</th>
                <th>Total Required (ml)</th>
                <th>Total Cost</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($cocktail->recipes as $recipe): ?>
                <tr>
                    <td><?= h($recipe->stock->name) ?></td>
                    <td><?= h($recipe->quantity) ?></td>
                    <td><?= h($recipe->stock->quantity) ?></td>
                    <td>
                        $<?= number_format($recipe->stock->cost_per_ml, 2) ?>
                        <br>
                        $<?= number_format($recipe->stock->cost_per_ml / 1.1, 2) ?> (excl. GST)
                    </td>

                    <!-- We'll dynamically fill these columns based on pouches -->
                    <td class="total-required"
                        data-quantity="<?= h($recipe->quantity) ?>">
                        0
                    </td>
                    <td class="total-cost"
                        data-cost-per-ml="<?= h($recipe->stock->cost_per_ml) ?>">
                        $0.00
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        </div>

        <div class="mb-3">
            <strong>Estimated Total Cost: </strong>
            <span id="estimated-total-cost">$0.00</span>
        </div>
        <div class = "mb-3">
            <strong>Number of Cocktails can be made: </strong>
            <span id = "number-cocktails"> 0</span>
        </div>

        <div class="d-flex justify-content-between mt-4">
            <?= $this->Form->button('Confirm Prebatch', [
                'class' => 'btn btn-primary',
                'onclick' => 'this.disabled=true; this.form.submit();',
            ]) ?>
            <?= $this->Html->link('Back to Cocktail List', ['action' => 'index'], ['class' => 'btn btn-secondary']) ?>
        </div>
        <?= $this->Form->end() ?>
    </main>
</div>

<script>
    document.getElementById('pouches').addEventListener('input', function () {
        // 1) pouches typed by user
        let pouches = parseFloat(this.value) || 0;

        // 2) sumOfIngredients = sum of each recipe->quantity
        let sumOfIngredients = 0;
        document.querySelectorAll('.total-required').forEach(function (elem) {
            let recipeQty = parseFloat(elem.getAttribute('data-quantity')) || 0;
            sumOfIngredients += recipeQty;
        });

        // 3) cocktails = (pouches * 1000 ml) / sumOfIngredients (if sumOfIngredients > 0)
        let numCocktails = 0;
        if (sumOfIngredients > 0 && pouches > 0) {
            numCocktails = (pouches * 1000) / sumOfIngredients;
        }

        // 4) For each ingredient row, recalc total required and cost
        let totalCost = 0;
        document.querySelectorAll('tbody tr').forEach(function (row) {
            let totalRequiredCell = row.querySelector('.total-required');
            if (!totalRequiredCell) return; // skip header or odd row

            let perCocktail = parseFloat(totalRequiredCell.getAttribute('data-quantity')) || 0;
            let totalRequired = perCocktail * numCocktails;
            totalRequiredCell.textContent = totalRequired.toFixed(2);

            let costCell = row.querySelector('.total-cost');
            let costPerMl = parseFloat(costCell.getAttribute('data-cost-per-ml')) || 0;
            let rowCost = totalRequired * costPerMl;
            costCell.textContent = '$' + rowCost.toFixed(2);

            totalCost += rowCost;
        });

        // 5) Show the new total cost
        document.getElementById('estimated-total-cost').textContent = '$' + totalCost.toFixed(2);
        document.getElementById('number-cocktails').textContent= numCocktails.toFixed(1);
    });
</script>
