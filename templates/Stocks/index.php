<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Stock> $stocks
 * @var \App\Model\Entity\Category $category
 */
?>

<div class="container mt-5">
    <!-- Title based on selected Category -->
    <h2 class="text-center fw-bold">List of <?= h($category->name) ?></h2>

    <!-- Sort and Add Button -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <!-- Sort Dropdown -->
        <?= $this->Form->create(null, ['type' => 'get', 'class' => 'd-flex']) ?>
        <?= $this->Form->control('sort', [
            'type' => 'select',
            'options' => [
                'name' => 'Name',
                'cost' => 'Cost',
                'stock' => 'Stock on Hand'
            ],
            'empty' => 'Sort by',
            'class' => 'form-select me-2',
            'onchange' => 'this.form.submit();'
        ]) ?>
        <?= $this->Form->end() ?>

        <!-- Add New Stock Button -->
        <?= $this->Html->link('Add New ' . h($category->name),
            ['action' => 'add', $category->id],
            ['class' => 'btn btn-warning', 'style' => 'border: 2px solid black; font-weight: bold;']
        ) ?>
    </div>

    <!-- Stock Table -->
    <div class="table-responsive">
        <table class="table table-bordered">
            <thead class="table-light">
            <tr>
                <th>Brand</th>
                <th>Selections</th>
                <th>Bottle Size (ml)</th>
                <th>Costs (ex GST)</th>
                <th>Price per 30ml (ex GST)</th>
                <th>SOH (bottles)</th>
                <th>Actions</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($stocks as $stock): ?>
                <tr>
                    <td><?= h($stock->name) ?></td>
                    <td><?= h($category->name) ?></td>
                    <td><?= h($stock->size) ?></td>
                    <td>$<?= $this->Number->format($stock->cost) ?></td>
                    <td>$<?= $this->Number->format($stock->cost_per_ml) ?></td>
                    <td><?= h($stock->quantity) ?></td>
                    <td>
                        <!-- Add Button -->
                        <?= $this->Html->link('Add',
                            ['action' => 'add', $stock->id],
                            ['class' => 'btn btn-danger me-1']
                        ) ?>

                        <!-- Delete Button -->
                        <?= $this->Form->postLink('Delete',
                            ['action' => 'delete', $stock->id],
                            [
                                'class' => 'btn btn-primary me-1',
                                'confirm' => 'Are you sure you want to delete this stock?'
                            ]
                        ) ?>

                        <!-- Edit Button -->
                        <?= $this->Html->link('Edit',
                            ['action' => 'edit', $stock->id],
                            ['class' => 'btn btn-success']
                        ) ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- ✅ Back Button -->
    <div class="mt-4">
        <?= $this->Html->link('Back',
            ['controller' => 'Categories', 'action' => 'index'],
            ['class' => 'btn btn-light', 'style' => 'border: 2px solid black; font-weight: bold;']
        ) ?>
    </div>
</div>
