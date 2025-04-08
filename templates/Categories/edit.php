<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Category $category
 */
?>

<div class="container mt-5 create-category-form">
    <div class="d-flex justify-content-center">
        <div class="card p-4 shadow" style="width: 400px; border-radius: 8px; margin-top: 30px;">
            <h2 class="text-center mb-4 fw-bold">Edit Category</h2>

            <?= $this->Form->create($category) ?>
            <div class="mb-3">
                <?= $this->Form->control('name', [
                    'type' => 'text',
                    'class' => 'form-control',
                    'label' => [
                        'text' => 'Category Name',
                        'class' => 'fw-bold'
                    ],
                    'placeholder' => 'Enter category name...',
                    'required' => true
                ]) ?>
            </div>

            <div class="d-flex justify-content-center gap-2">
                <?= $this->Form->button('Confirm', [
                    'class' => 'btn btn-primary px-4',
                    'style' => 'border: 2px solid black; font-weight: bold;',
                    'onclick' => 'this.disabled=true; this.form.submit();',
                ]) ?>
                <?= $this->Html->link('Cancel', ['action' => 'index'], [
                    'class' => 'btn btn-light px-4',
                    'style' => 'border: 2px solid black; font-weight: bold;'
                ]) ?>
            </div>

            <?= $this->Form->end() ?>

            <!-- Delete Button -->
            <div class="text-center mt-4">
                <?= $this->Form->postLink('Delete',
                    ['action' => 'delete', $category->id],
                    [
                        'confirm' => 'Are you sure you want to delete this category?',
                        'class' => 'btn btn-danger mt-2',
                        'style' => 'border: 2px solid black; font-weight: bold;'
                    ])
                ?>
            </div>
        </div>
    </div>
</div>

