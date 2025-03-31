<div class="container-fluid">
    <div class="row">
        <!-- Main Content Wrapper -->
        <main id="main-content" class="col-md-9 ms-sm-auto col-lg-10 px-md-4">

            <div class="d-flex justify-content-center mt-5">
                <div class="card p-4 shadow" style="width: 500px; border-radius: 8px;">
                    <h2 class="text-center mb-4 fw-bold">Edit Stock</h2>

                    <!-- Form with Modern Design -->
                    <?= $this->Form->create($stock) ?>

                    <!-- Category -->
                    <div class="mb-3">
                        <?= $this->Form->control('category_id', [
                            'type' => 'select',
                            'options' => $categories,
                            'class' => 'form-select',
                            'label' => [
                                'text' => 'Category',
                                'class' => 'fw-bold'
                            ],
                            'empty' => 'Select Category',
                            'required' => true
                        ]) ?>
                    </div>

                    <!-- Name -->
                    <div class="mb-3">
                        <?= $this->Form->control('name', [
                            'type' => 'text',
                            'class' => 'form-control',
                            'label' => [
                                'text' => 'Stock Name',
                                'class' => 'fw-bold'
                            ],
                            'placeholder' => 'Enter stock name...',
                            'required' => true
                        ]) ?>
                    </div>

                    <!-- Selection -->
                    <div class="mb-3">
                        <?= $this->Form->control('selection', [
                            'type' => 'text',
                            'class' => 'form-control',
                            'label' => [
                                'text' => 'Selection',
                                'class' => 'fw-bold'
                            ],
                            'placeholder' => 'Enter selection...',
                            'required' => true
                        ]) ?>
                    </div>

                    <!-- Inline Row for Size and Quantity -->
                    <div class="row mb-3">
                        <div class="col">
                            <?= $this->Form->control('size', [
                                'type' => 'number',
                                'step' => '1',
                                'class' => 'form-control',
                                'label' => [
                                    'text' => 'Size (ml/bottle)',
                                    'class' => 'fw-bold'
                                ],
                                'placeholder' => 'Enter size...',
                                'required' => true
                            ]) ?>
                        </div>
                        <div class="col">
                            <?= $this->Form->control('quantity_bottles', [
                                'type' => 'number',
                                'step' => '1',
                                'class' => 'form-control',
                                'label' => [
                                    'text' => 'Quantity (bottles)',
                                    'class' => 'fw-bold'
                                ],
                                'placeholder' => 'Enter quantity...',
                                'required' => true
                            ]) ?>
                        </div>
                    </div>

                    <!-- Cost -->
                    <div class="mb-3">
                        <?= $this->Form->control('cost', [
                            'type' => 'number',
                            'step' => '0.01',
                            'class' => 'form-control',
                            'label' => [
                                'text' => 'Cost (per bottle)',
                                'class' => 'fw-bold'
                            ],
                            'placeholder' => 'Enter cost...',
                            'required' => true
                        ]) ?>
                    </div>

                    <!-- Par Level -->
                    <div class="mb-3">
                        <?= $this->Form->control('parlevel', [
                            'type' => 'number',
                            'step' => '1',
                            'class' => 'form-control',
                            'label' => [
                                'text' => 'Par Level',
                                'class' => 'fw-bold'
                            ],
                            'placeholder' => 'Enter par level...',
                            'required' => true
                        ]) ?>
                    </div>

                    <!-- Save and Cancel Buttons -->
                    <div class="d-flex justify-content-center gap-2">
                        <?= $this->Form->button('Save', [
                            'class' => 'btn btn-primary px-4',
                            'onclick' => 'this.disabled=true; this.form.submit();',
                            'style' => 'border: 2px solid black; font-weight: bold;'
                        ]) ?>
                        <?= $this->Html->link('Cancel', ['action' => 'index', $stock->category_id], [
                            'class' => 'btn btn-light px-4',
                            'style' => 'border: 2px solid black; font-weight: bold;'
                        ]) ?>
                    </div>

                    <?= $this->Form->end() ?>

                    <!-- Delete Button -->
                    <div class="text-center mt-4">
                        <?= $this->Form->postLink('Delete',
                            ['action' => 'delete', $stock->id],
                            [
                                'confirm' => 'Are you sure you want to delete this stock?',
                                'class' => 'btn btn-danger mt-2',
                                'style' => 'border: 2px solid black; font-weight: bold;'
                            ]
                        ) ?>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

