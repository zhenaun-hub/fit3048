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
                <hr class="w-100 mx-auto mb-4" />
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
            <div class="row mb-4">
                <div class="col-md-8 col-sm-12">
                    <?= $this->Form->create(null, ['type' => 'get', 'id' => 'filterForm']) ?>
                    <div class="input-group">
                        <?= $this->Form->control('search', [
                            'type' => 'text',
                            'id' => 'searchName',
                            'value' => $this->request->getQuery('search'),
                            'class' => 'form-control',
                            'placeholder' => 'Search Categories ...',
                            'label' => false
                        ]) ?>
                    </div>
                    <?= $this->Form->end() ?>
                </div>

                <!-- Create Category Button -->
                <div class="col-md-4 col-sm-12 text-md-end text-end mt-3 mt-md-0">
                    <?= $this->Html->link('Create Category', ['action' => 'add'], [
                        'class' => 'btn btn-warning',
                        'style' => 'border: 2px solid black; font-weight: bold;'
                    ]) ?>
                </div>
            </div>

            <!-- Category List -->
            <div class="list-group" id="category-list">
                <?php foreach ($categories as $category): ?>
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <span class="fs-5">
                            <?= $this->Html->link(
                                h($category->name),
                                ['controller' => 'Stocks', 'action' => 'index', $category->id],
                                ['class' => 'text-decoration-none text-dark']
                            ) ?>
                        </span>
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







