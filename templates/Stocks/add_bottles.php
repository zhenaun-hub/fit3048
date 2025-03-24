<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Stock $stock
 */
?>
    <h1>Add Bottles to <?= h($stock->name) ?></h1>

<?= $this->Form->create($stock) ?>
    <p>Current quantity (ml): <?= h($stock->quantity) ?></p>

    <p>
        Size (ml/bottle): <?= h($stock->size) ?>
    </p>

<?= $this->Form->control('bottles_to_add', [
    'type' => 'number',
    'step' => '1',
    'label' => 'How many bottles to add?',
    'min' => '1',
]) ?>

<?= $this->Form->button(__('Add Bottles')) ?>
<?= $this->Form->end() ?>
<?php
