<!-- File: templates/Cocktails/deplete_pouches.php -->
<div class="container mt-4">
    <main id="main-content" class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <h2>Deplete Cocktails by Pouches: <?= h($cocktail->name) ?></h2>

    <p>Current Cocktails: <?= h($cocktail->quantity) ?></p>

    <?= $this->Form->create(null) ?>
    <div class="mb-3">
        <label for="pouches" class="form-label">Number of 1L Pouches to Remove</label>
        <?= $this->Form->number('pouches', [
            'min' => 1,
            'class' => 'form-control',
            'required' => true
        ]) ?>
    </div>

    <?= $this->Form->button(__('Deplete'), ['class' => 'btn btn-danger']) ?>
    <?= $this->Form->end() ?>

    <div class="mt-3">
        <?= $this->Html->link('Back to Cocktail List', ['action' => 'index'], ['class' => 'btn btn-secondary']) ?>
    </div>
    </main>
</div>
