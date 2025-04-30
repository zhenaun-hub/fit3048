<div class="container mt-5">
    <main id="main-content" class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
        <h2 class="mb-4">Add New Package</h2>

        <?= $this->Form->create($package, ['type' => 'file']) ?>

        <!-- Package Name -->
        <div class="mb-3">
            <?= $this->Form->label('package_name', 'Package Name', ['class' => 'form-label fw-bold']) ?>
            <?= $this->Form->text('package_name', [
                'class' => 'form-control',
                'required' => true
            ]) ?>
        </div>

        <!-- Description -->
        <div class="mb-3">
            <?= $this->Form->label('description', 'Description', ['class' => 'form-label fw-bold']) ?>
            <?= $this->Form->textarea('description', [
                'class' => 'form-control',
                'rows' => 4,
                'placeholder' => 'Enter a description for the package...'
            ]) ?>
        </div>

        <!-- Minimum Price -->
        <div class="mb-3">
            <?= $this->Form->label('min_price', 'Minimum Price ($)', ['class' => 'form-label fw-bold']) ?>
            <?= $this->Form->control('min_price', [
                'label' => false,
                'type' => 'number',
                'step' => '0.01',
                'class' => 'form-control',
                'min' => '0'
            ]) ?>
        </div>

        <!-- Extra Hour Price -->
        <div class="mb-3">
            <?= $this->Form->label('extra_hour_price', 'Extra Hour Price ($)', ['class' => 'form-label fw-bold']) ?>
            <?= $this->Form->control('extra_hour_price', [
                'label' => false,
                'type' => 'number',
                'step' => '0.01',
                'class' => 'form-control',
                'min' => '0'
            ]) ?>
        </div>

        <!-- Image Upload -->
        <div class="mb-3">
            <?= $this->Form->label('image', 'Package Image', ['class' => 'form-label fw-bold']) ?>
            <?= $this->Form->file('image', [
                'class' => 'form-control'
            ]) ?>
        </div>

        <!-- Buttons -->
        <div class="d-flex flex-column flex-md-row gap-2 mt-4">
            <?= $this->Form->button('Create Package', [
                'class' => 'btn btn-primary',
                'onclick' => 'this.disabled=true; this.form.submit();'
            ]) ?>

            <?= $this->Html->link(
                '<i class="bi bi-arrow-left"></i> Back to Package List',
                ['action' => 'index'],
                ['class' => 'btn btn-secondary', 'escape' => false]
            ) ?>
        </div>

        <?= $this->Form->end() ?>
    </main>
</div>
