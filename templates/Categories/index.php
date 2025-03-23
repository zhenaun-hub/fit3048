<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Category> $categories
 */
?>

<div class="container-fluid">
    <div class="row">
        <!-- ✅ Main Content Wrapper (Ensures proper alignment with sidebar) -->
        <main id="main-content" class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <!-- ✅ Page Header -->
            <div class="d-flex justify-content-between align-items-center my-4">
                <h2 class="text-primary">Categories</h2>
                <?= $this->Html->link(__('+ New Category'), ['action' => 'add'], ['class' => 'btn btn-success']) ?>
            </div>

            <!-- ✅ Categories Table -->
            <div class="table-responsive">
                <table class="table table-bordered table-hover shadow-sm">
                    <thead class="table-dark">
                    <tr>
                        <th scope="col"><?= $this->Paginator->sort('id', 'ID') ?></th>
                        <th scope="col"><?= $this->Paginator->sort('name', 'Category Name') ?></th>
                        <th scope="col" class="text-center"><?= __('Actions') ?></th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($categories as $category): ?>
                        <tr>
                            <td class="align-middle"><?= $this->Number->format($category->id) ?></td>
                            <td class="align-middle"><?= h($category->name) ?></td>
                            <td class="text-center align-middle">
                                <?= $this->Html->link(__('View'), ['action' => 'view', $category->id], [
                                    'class' => 'btn btn-outline-info btn-sm me-1'
                                ]) ?>
                                <?= $this->Html->link(__('Edit'), ['action' => 'edit', $category->id], [
                                    'class' => 'btn btn-outline-warning btn-sm me-1'
                                ]) ?>
                                <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $category->id], [
                                    'class' => 'btn btn-outline-danger btn-sm',
                                    'confirm' => __('Are you sure you want to delete # {0}?', $category->id)
                                ]) ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- ✅ Paginator -->
            <div class="d-flex justify-content-between align-items-center mt-3">
                <div>
                    <?= $this->Paginator->first('<< ' . __('First')) ?>
                    <?= $this->Paginator->prev('< ' . __('Previous')) ?>
                    <?= $this->Paginator->numbers() ?>
                    <?= $this->Paginator->next(__('Next') . ' >') ?>
                    <?= $this->Paginator->last(__('Last') . ' >>') ?>
                </div>
                <p class="text-muted mb-0">
                    <?= $this->Paginator->counter(__('Page {{page}} of {{pages}}, showing {{current}} record(s) out of {{count}} total')) ?>
                </p>
            </div>
        </main>
    </div>
</div>

