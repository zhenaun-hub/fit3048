<div class="container-fluid">
    <div class="row">
        <!-- Main Content Wrapper -->
        <main id="main-content" class="col-md-9 ms-sm-auto col-lg-10 px-md-4">

            <div class="d-flex justify-content-center mt-5">
                <div class="card p-4 shadow" style="width: 500px; border-radius: 8px;">
                    <h2 class="text-center mb-4 fw-bold">Add New Stock</h2>

                    <?= $this->Form->create($stock) ?>

                    <!-- Hidden Category ID -->
                    <?= $this->Form->hidden('category_id', ['value' => $categoryId]) ?>

                    <!-- Category (Hidden as the default category is set) -->
                    <div class="mb-3">
                        <?= $this->Form->control('category_id', [
                            'type' => 'hidden',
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

                    <!-- Selection (Dropdown + Input) -->
                    <div class="mb-3">
                        <label for="existingSelection" class="form-label fw-bold">Select Existing Selection</label>
                        <select id="existingSelection" class="form-select" onchange="document.getElementById('selectionInput').value = this.value;">
                            <option value="">-- Choose Existing Selection --</option>
                            <?php foreach ($allSelections as $selection): ?>
                                <option value="<?= h($selection) ?>"><?= h($selection) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <?= $this->Form->control('selection', [
                            'type' => 'text',
                            'id' => 'selectionInput',
                            'class' => 'form-control',
                            'label' => ['text' => 'Or Enter New Selection', 'class' => 'fw-bold'],
                            'placeholder' => 'Enter new selection...',
                            'required' => true
                        ]) ?>
                    </div>

                    <!-- Inline Row for Size and Quantity -->
                    <div class="row mb-3">
                        <div class="col">
                            <?= $this->Form->control('size', [
                                'type' => 'number',
                                'step' => '1',
                                'min' => '0',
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
                                'min' => '0',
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
                            'min' => '0',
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
                            'required' => true,
                            'value' => $stock->parlevel
                        ]) ?>
                    </div>

                    <!-- Confirm and Cancel Buttons -->
                    <div class="d-flex justify-content-center gap-2">
                        <?= $this->Form->button('Save', [
                            'class' => 'btn btn-primary px-4',
                            'onclick' => 'this.disabled=true; this.form.submit();',
                            'style' => 'border: 2px solid black; font-weight: bold;'
                        ]) ?>

                        <!-- Fix Cancel Button -->
                        <?= $this->Html->link('Cancel',
                            ['action' => 'index', $categoryId],
                            [
                                'class' => 'btn btn-light px-4',
                                'style' => 'border: 2px solid black; font-weight: bold;'
                            ]
                        ) ?>
                    </div>

                    <?= $this->Form->end() ?>
                </div>
            </div>
        </main>
    </div>
</div>

