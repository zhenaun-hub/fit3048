<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Stock $stock
 */
?>
    <h1>Remove Bottles from <?= h($stock->name) ?></h1>

<?= $this->Form->create($stock) ?>
    <p>Current quantity (ml): <?= h($stock->quantity) ?></p>
    <p>
        Size (ml/bottle): <?= h($stock->size) ?>
    </p>

<?= $this->Form->control('bottles_to_remove', [
    'type' => 'number',
    'step' => '1',
    'label' => 'How many bottles to remove?',
    'min' => '1',
]) ?>

<?= $this->Form->button(__('Remove Bottles')) ?>
<?= $this->Form->end() ?>
<?php
