<h2>Prebatch: <?= h($cocktail->name) ?></h2>

<?= $this->Form->create() ?>
<div class="mb-3">
    <?= $this->Form->control('quantity', [
        'label' => 'Number of Cocktails to Prebatch',
        'type' => 'number',
        'min' => 1,
        'required' => true,
        'class' => 'form-control'
    ]) ?>
</div>

<?= $this->Form->button('Prebatch', ['class' => 'btn btn-success']) ?>
<?= $this->Html->link('Back', ['action' => 'index'], ['class' => 'btn btn-secondary']) ?>
<?= $this->Form->end() ?>

