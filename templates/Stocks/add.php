<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Stock $stock
 * @var \Cake\Collection\CollectionInterface|array<string> $categories
 */
?>
<div class="row">
    <aside class="column">
        ...
    </aside>
    <div class="column column-80">
        <div class="stocks form content">
            <?= $this->Form->create($stock) ?>
            <fieldset>
                <legend><?= __('Add Stock') ?></legend>
                <?php
                echo $this->Form->control('category_id', ['options' => $categories]);

                echo $this->Form->control('name');
                echo $this->Form->control('selection');

                echo $this->Form->control('size', [
                    'id' => 'stock-size',
                    'label' => 'Size (ml)',
                    'type' => 'number',
                    'step' => '1',
                ]);

                echo $this->Form->control('cost', [
                    'id' => 'stock-cost',
                    'label' => 'Total Cost',
                    'type' => 'number',
                    'step' => '0.01',
                ]);

                // cost_per_ml stored in DB. Handled in beforeSave().
                echo $this->Form->hidden('cost_per_ml', [
                    'id' => 'stock-cost-per-ml-hidden',
                ]);

                // Show cost per 30 ml as read-only for the user:
                ?>
                <div>
                    <?= $this->Form->label('cost_30_ml', 'Cost per 30 ml') ?>
                    <?= $this->Form->text('cost_30_ml', [
                        'id' => 'stock-cost-per-30ml',
                        'readonly' => true,
                    ]) ?>
                </div>
                <?php

                echo $this->Form->control('quantity');
                echo $this->Form->control('parlevel');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>

<!-- JavaScript for real-time cost per 30 ml -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const sizeInput        = document.getElementById('stock-size');
        const costInput        = document.getElementById('stock-cost');
        const hiddenCostPerMl  = document.getElementById('stock-cost-per-ml-hidden');
        const displayCost30ml  = document.getElementById('stock-cost-per-30ml');

        function updateCostFields() {
            const sizeVal = parseFloat(sizeInput.value) || 0;
            const costVal = parseFloat(costInput.value) || 0;
            let perMl = 0;
            let per30ml = 0;

            if (sizeVal > 0) {
                perMl    = costVal / sizeVal;   // cost per ml
                per30ml  = perMl * 30;         // cost per 30 ml
            }

            // Show cost per 30 ml on the page
            // Round to 2 decimals, or however many you prefer
            displayCost30ml.value = per30ml.toFixed(2);

            // Optionally store cost_per_ml in hidden field so it’s posted if you want
            //hiddenCostPerMl.value = perMl.toFixed(4); // store with more precision
        }

        sizeInput.addEventListener('input', updateCostFields);
        costInput.addEventListener('input', updateCostFields);
    });
</script>
