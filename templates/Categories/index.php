<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Category> $categories
 */
?>

<div class="container-fluid">
    <div class="row">
        <!-- Main Content Wrapper -->
        <main id="main-content" class="col-md-9 ms-sm-auto col-lg-10 px-md-4">

            <!-- Page Header -->
            <div class="text-center my-4">
                <h2 class="fw-bold">All Categories</h2>
            </div>

            <!-- Centered Flash Message -->
            <div class="container">
                <?php $flashMessage = $this->Flash->render(); ?>
                <?php if (!empty($flashMessage)): ?>
                    <div id="flash-message" class="d-flex justify-content-center alert alert-success" role="alert">
                        <?= $flashMessage ?>
                    </div>
                <?php endif; ?>

                <?= $this->fetch('content') ?>
            </div>

            <!-- Search and Create Category -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <?= $this->Form->create(null, ['type' => 'get', 'id' => 'filterForm']) ?>

                <div class="input-group w-50">
<!--                    <span class="input-group-text bg-light">-->
<!--                        <i class="bi bi-search"></i>-->
<!--                    </span>-->
                    <?= $this->Form->control('search', [
                        'type' => 'text',
                        'id' => 'searchName',
                        'value' => $this->request->getQuery('search'),
                        'class' => 'form-control',
                        'placeholder' => 'Search Categories Name...',
                        'label' => false,
                        'style' => 'width: 400px;'
                    ]) ?>
                </div>

                <?= $this->Form->end() ?>

                <!-- Create Category Button -->
                <?= $this->Html->link('Create Category', ['action' => 'add'], [
                    'class' => 'btn btn-warning',
                    'style' => 'border: 2px solid black; font-weight: bold;'
                ]) ?>
            </div>

            <!-- Category List -->
            <div class="list-group" id="category-list">
                <?php foreach ($categories as $category): ?>
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <span class="fs-5"><?= h($category->name) ?></span>
                        <div>
                            <!-- Select Button (Also Pass category_id to the Stocks index page) -->
                            <?= $this->Html->link(__('Select'),
                                ['controller' => 'Stocks', 'action' => 'index', $category->id],
                                ['class' => 'btn btn-danger me-2', 'style' => 'border: 2px solid black; font-weight: bold;']
                            ) ?>
                            <!-- Edit Button -->
                            <?= $this->Html->link(__('Edit'), ['action' => 'edit', $category->id], [
                                'class' => 'btn btn-success',
                                'style' => 'border: 2px solid black; font-weight: bold;'
                            ]) ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <!-- Back Button -->
            <div class="mt-4">
                <?= $this->Html->link('Back to Dashboard', ['controller' => 'Dashboard', 'action' => 'index'], [
                    'class' => 'btn btn-light',
                    'style' => 'border: 2px solid black; font-weight: bold;'
                ]) ?>
            </div>
        </main>
    </div>
</div>







