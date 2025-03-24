<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Stock> $stocks
 * @var \App\Model\Entity\Category $category
 */
?>

<div class="container-fluid">
    <div class="row">
        <!-- Main Content Wrapper -->
        <main id="main-content" class="col-md-9 ms-sm-auto col-lg-10 px-md-4">

            <!-- Title based on selected Category -->
            <div class="text-center my-4">
                <h2 class="fw-bold">List of <?= h($category->name) ?></h2>
            </div>
            <!-- Sort and Add Button -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <!-- Sort -->
                <?= $this->Form->create(null, ['type' => 'get', 'class' => 'd-flex align-items-center']) ?>

                <!-- ✅ Sort Dropdown -->
                <?= $this->Form->control('sort', [
                    'type' => 'select',
                    'options' => [
                        'name_asc' => 'Sort Name (A-Z)',
                        'name_desc' => 'Sort Name (Z-A)',
                        'cost_desc' => 'Sort Cost (Largest first)',
                        'cost_asc' => 'Sort Cost (Smallest first)',
                        'size_desc' => 'Sort Size (Largest first)',
                        'size_asc' => 'Sort Size (Smallest first)',
                        'quantity_desc' => 'Sort Quantity (Largest first)',
                        'quantity_asc' => 'Sort Quantity (Smallest first)',
                    ],
                    'empty' => 'Select',
                    'class' => 'form-select me-2',
                    'onchange' => 'this.form.submit();',
                ]) ?>

                <?= $this->Form->end() ?>

                <!-- Add New Stock Button -->
                <?= $this->Html->link(
                    'Add New ' . h($category->name),
                    ['action' => 'add', $category->id],
                    ['class' => 'btn btn-warning', 'style' => 'border: 2px solid black; font-weight: bold;'],
                ) ?>
            </div>

            <!-- Centered Flash Message -->
            <div class="container">
                <?php $flashMessage = $this->Flash->render(); ?>
                <?php if (!empty($flashMessage)) : ?>
                    <div class="d-flex justify-content-center alert alert-primary" role="alert">
                        <?= $flashMessage ?>
                    </div>
                <?php endif; ?>

                <?= $this->fetch('content') ?>
            </div>

            <!-- Table -->
            <div class="table-responsive">
                <table class="table table-dark table-striped">
                    <thead class="table-primary">
                    <tr>
                        <th>Name</th>
                        <th>Categories</th>
                        <th>Selection</th>
                        <th>Size</th>
                        <th>Cost</th>
                        <th>Cost per 30ml</th>
                        <th>Quantity</th>
                        <th>Par level</th>
                        <th>Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($stocks as $stock) : ?>
                        <tr>
                            <td><?= h($stock->name) ?></td>
                            <td><?= h($category->name) ?></td>
                            <td><?= h($stock->selection) ?></td>
                            <td><?= h($stock->size) ?></td>
                            <td>$<?= $this->Number->format($stock->cost) ?></td>
                            <td><?php
                                // cost per 30 ml => cost_per_ml * 30
                                $c30 = 0;
                            if (!empty($stock->cost_per_ml)) {
                                $c30 = $stock->cost_per_ml * 30;
                            }
                                echo $this->Number->format($c30, ['places' => 2]);
                            ?></td>
                            <td><?php
                                // quantity is ml, so bottles => quantity / size
                                $bottles = 0;
                            if (!empty($stock->size) && (float)$stock->size > 0) {
                                $bottles = $stock->quantity / $stock->size;
                            }
                                echo $this->Number->format($bottles, ['places' => 2]);
                            ?></td>
                            <td><?= h($stock->parlevel) ?></td>
                            <td>
                                <!-- Add Button -->
                                <?= $this->Html->link(
                                    'Add',
                                    ['controller' => 'Stocks', 'action' => 'increaseQuantity', $stock->id],
                                    [
                                        'class' => 'btn btn-danger me-1',
                                        'confirm' => 'Are you sure you want to decrease the stock quantity by 1?',
                                    ],
                                ) ?>
                                <!-- Deplete Button -->
                                <?= $this->Html->link(
                                    'Deplete',
                                    ['controller' => 'Stocks', 'action' => 'decreaseQuantity', $stock->id],
                                    [
                                        'class' => 'btn btn-primary',
                                        'confirm' => 'Are you sure you want to decrease the stock quantity by 1?',
                                        'disabled' => $stock->quantity <= 0,
                                    ],
                                ) ?>
                                <!-- Edit Button -->
                                <?= $this->Html->link(
                                    'Edit',
                                    ['action' => 'edit', $stock->id],
                                    ['class' => 'btn btn-success'],
                                ) ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- Back Button -->
            <div class="mt-4">
                <?= $this->Html->link(
                    'Back',
                    ['controller' => 'Categories', 'action' => 'index'],
                    ['class' => 'btn btn-light', 'style' => 'border: 2px solid black; font-weight: bold;'],
                ) ?>
            </div>
        </main>
    </div>
</div>

