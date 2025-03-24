<?= $this->Form->create($stock) ?>
<fieldset>
    <legend><?= __('Add Stock') ?></legend>
    <?php
    echo $this->Form->control('category_id', ['options' => $categories]);
    echo $this->Form->control('name');
    echo $this->Form->control('selection');

    // ml per bottle
    echo $this->Form->control('size', [
        'type' => 'number',
        'step' => '1',
        'label' => 'Size (ml per bottle)',
    ]);

    // cost per bottle
    echo $this->Form->control('cost', [
        'type' => 'number',
        'step' => '0.01',
        'label' => 'Cost (per bottle)',
    ]);

    // store in DB as total ml
    echo $this->Form->control('quantity_bottles', [
        'type' => 'number',
        'step' => '1',
        'label' => 'Quantity (bottles)',
    ]);

    // we do not show cost_per_ml because we compute it, but if you want:
    echo $this->Form->hidden('cost_per_ml');

    echo $this->Form->control('parlevel');
    ?>
</fieldset>
<?= $this->Form->button(__('Submit')) ?>
<?= $this->Form->end() ?>
