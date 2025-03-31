

<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Category $category
 */
?>

<div class="container mt-5 create-category-form" style="padding-top: 40px">
    <!-- Center the form -->
    <div class="d-flex justify-content-center">
        <div class="card p-4 shadow" style="width: 400px; border-radius: 8px;">
            <h2 class="text-center mb-4 fw-bold">Create Category</h2>

            <!-- Centered Flash Message -->
            <div class="container">
                <?php $flashMessage = $this->Flash->render(); ?>
                <?php if (!empty($flashMessage)): ?>
                    <div id="flash-message" class="d-flex justify-content-center alert alert-info" role="alert">
                        <?= $flashMessage ?>
                    </div>
                <?php endif; ?>

                <?= $this->fetch('content') ?>
            </div>

            <?= $this->Form->create($category) ?>
            <div class="mb-3">
                <?= $this->Form->control('name', [
                    'type' => 'text',
                    'class' => 'form-control',
                    'label' => [
                        'text' => 'Category Name',
                        'class' => 'fw-bold',
                    ],
                    'placeholder' => 'Enter category name...',
                    'required' => true,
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
                    'style' => 'border: 2px solid black; font-weight: bold;',
                ]) ?>
            </div>

            <?= $this->Form->end() ?>
        </div>
    </div>
</div>


