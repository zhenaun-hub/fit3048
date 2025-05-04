<div class="container mt-5">
    <h2>Step 1: Your Details</h2>

    <?= $this->Form->create(null) ?>

    <div class="mb-3">
        <?= $this->Form->control('customer_first_name', [
            'label' => 'First Name',
            'required' => true,
            'class' => 'form-control'
        ]) ?>
    </div>

    <div class="mb-3">
        <?= $this->Form->control('customer_last_name', [
            'label' => 'Last Name',
            'required' => true,
            'class' => 'form-control'
        ]) ?>
    </div>

    <div class="mb-3">
        <?= $this->Form->control('customer_email', [
            'label' => 'Email (optional)',
            'required' => false,
            'class' => 'form-control'
        ]) ?>
    </div>

    <div class="mb-3">
        <?= $this->Form->control('customer_contact_number', [
            'label' => 'Phone (optional)',
            'required' => false,
            'class' => 'form-control'
        ]) ?>
    </div>

    <?= $this->Form->button('Next', ['class' => 'btn btn-primary']) ?>
    <?= $this->Form->end() ?>
</div>

