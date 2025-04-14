<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Stock> $stocks
 * @var \App\Model\Entity\Category $category
 */

$groupedStocks = [];
foreach ($stocks as $stock) {
    $groupedStocks[$stock->selection][] = $stock;
}
?>

<div class="container-fluid">
    <div class="row">
        <!-- Main Content Wrapper -->
        <main id="main-content" class="col-md-9 ms-sm-auto col-lg-10 px-md-4">

            <!-- Title based on selected Category -->
            <div class="text-center my-4">
                <h2 class="fw-bold">List of <?= h($category->name) ?></h2>
            </div>

            <!-- Add Button -->
            <div class="d-flex justify-content-end mb-4">
                <?= $this->Html->link(
                    'Add New ' . h($category->name),
                    ['action' => 'add', $category->id],
                    ['class' => 'btn btn-warning', 'style' => 'border: 2px solid black; font-weight: bold;'],
                ) ?>
            </div>

            <!-- Flash Message -->
            <div class="container">
                <?php $flashMessage = $this->Flash->render(); ?>
                <?php if (!empty($flashMessage)) : ?>
                    <div id="flash-message" class="d-flex justify-content-center alert alert-primary" role="alert">
                        <?= $flashMessage ?>
                    </div>
                <?php endif; ?>
            </div>


            <!-- Search/ Filter/ Sort results Table -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <!-- 🔍 Search + Filter + Sort -->
                <?= $this->Form->create(null, [
                    'type' => 'get',
                    'class' => 'd-flex flex-wrap gap-2',
                    'id' => 'stockFilterForm'
                ]) ?>
                <?= $this->Form->control('search', [
                    'label' => false,
                    'value' => $search ?? '',
                    'placeholder' => 'Search name or selection...',
                    'class' => 'form-control',
                    'name' => 'search',
                    'id' => 'searchStockInput'
                ]) ?>

                <?= $this->Form->control('selection', [ // <-- change from 'filter' to 'selection'
                    'label' => false,
                    'options' => ['All' => 'All'] + array_combine($allSelections, $allSelections),
                    'value' => $filterSelection ?? 'All',
                    'empty' => false,
                    'class' => 'form-select',
                    'onchange' => 'this.form.submit()'
                ]) ?>

                <?= $this->Form->control('sort', [
                    'label' => false,
                    'options' => [
                        'name_asc' => 'Name (A-Z)',
                        'name_desc' => 'Name (Z-A)',
                        'cost_desc' => 'Sort Cost (Largest first)',
                        'cost_asc' => 'Sort Cost (Smallest first)',
                        'size_desc' => 'Sort Size (Largest first)',
                        'size_asc' => 'Sort Size (Smallest first)',
                        'quantity_desc' => 'Sort Quantity (Largest first)',
                        'quantity_asc' => 'Sort Quantity (Smallest first)',
                    ],
                    'value' => $sort ?? '',
                    'empty' => 'Sort By',
                    'class' => 'form-select',
                    'name' => 'sort',
                    'onchange' => 'this.form.submit()'
                ]) ?>
                <?= $this->Form->end() ?>
            </div>

            <?php if (!empty($search) || (!empty($filterSelection) && $filterSelection !== 'All') || !empty($sort)) : ?>
                <div id="general-stock-table">
                    <div class="table-responsive">
                        <table class="table table-dark table-striped">
                            <thead class="table-primary">
                            <tr>
                                <th>Name</th>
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
                            <?php foreach ($stocks as $stock): ?>
                                <tr>
                                    <td><?= h($stock->name) ?></td>
                                    <td><?= h($stock->selection) ?></td>
                                    <td><?= h($stock->size) ?> ml</td>
                                    <td>
                                        $ <?= $this->Number->format($stock->cost, ['places' => 2]) ?> <br>
                                        $ <?= $this->Number->format($stock->cost/ 1.1, ['places' => 2]) ?> (Excl. GST)
                                    </td>
                                    <td>$<?= $this->Number->format($stock->cost_per_ml * 30, ['places' => 2]) ?></td>
                                    <td>
                                        <?= $this->Number->format($stock->quantity, ['places' => 2]) ?> ml<br>
                                        <?= $this->Number->format($stock->quantity / $stock->size, ['places' => 2]) ?> bottle(s)
                                    </td>
                                    <td><?= h($stock->parlevel) ?></td>
                                    <td>
                                        <?= $this->Html->link('Add', ['action' => 'addBottles', $stock->id], ['class' => 'btn btn-danger me-1']) ?>
                                        <?= $this->Html->link('Deplete', ['action' => 'depleteBottles', $stock->id], ['class' => 'btn btn-primary', 'disabled' => $stock->quantity <= 0]) ?>
                                        <?= $this->Html->link('Edit', ['action' => 'edit', $stock->id], ['class' => 'btn btn-success']) ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php else: ?>
                <!-- Accordion Table -->
                <div class="accordion" id="stockAccordion">
                    <?php $accordionIndex = 0; ?>
                    <?php foreach ($groupedStocks as $selection => $stocks) : ?>
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="heading<?= $accordionIndex ?>">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapse<?= $accordionIndex ?>" aria-expanded="true"
                                        aria-controls="collapse<?= $accordionIndex ?>">
                                    <?= h($selection) ?>
                                </button>
                            </h2>
                            <div id="collapse<?= $accordionIndex ?>"
                                 class="accordion-collapse collapse <?= $accordionIndex === 0 ? 'show' : '' ?>"
                                 aria-labelledby="heading<?= $accordionIndex ?>"
                                 data-bs-parent="#stockAccordion">
                                <div class="accordion-body">
                                    <!-- Table Inside Accordion -->
                                    <div class="table-responsive">
                                        <table class="table table-dark table-striped">
                                            <thead class="table-primary">
                                            <tr>
                                                <th>Name</th>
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
                                                    <td><?= h($stock->size) ?> ml</td>
                                                    <td>
                                                        $ <?= $this->Number->format($stock->cost, ['places' => 2]) ?> <br>
                                                        $ <?= $this->Number->format($stock->cost/ 1.1, ['places' => 2]) ?> (Excl. GST)
                                                    </td>
                                                    <td>$
                                                        <?php
                                                        $c30 = 0;
                                                        if (!empty($stock->cost_per_ml)) {
                                                            $c30 = $stock->cost_per_ml * 30;
                                                        }
                                                        echo $this->Number->format($c30, ['places' => 2]);
                                                        ?>
                                                    </td>
                                                    <td>
                                                        <?php
                                                        $bottles = 0;
                                                        if (!empty($stock->size) && (float)$stock->size > 0) {
                                                            $bottles = $stock->quantity / $stock->size;
                                                        }
                                                        echo $this->Number->format($bottles, ['places' => 2]);
                                                        ?> bottle(s)
                                                    </td>
                                                    <td><?= h($stock->parlevel) ?></td>
                                                    <td>
                                                        <!-- Add Button -->
                                                        <?= $this->Html->link(
                                                            'Add',
                                                            ['action' => 'addBottles', $stock->id],
                                                            ['class' => 'btn btn-danger me-1']
                                                        ) ?>
                                                        <!-- Deplete Button -->
                                                        <?= $this->Html->link(
                                                            'Deplete',
                                                            ['action' => 'depleteBottles', $stock->id],
                                                            [
                                                                'class' => 'btn btn-primary',
                                                                'disabled' => $stock->quantity <= 0,
                                                            ]
                                                        ) ?>
                                                        <!-- Edit Button -->
                                                        <?= $this->Html->link(
                                                            'Edit',
                                                            ['action' => 'edit', $stock->id],
                                                            ['class' => 'btn btn-success']
                                                        ) ?>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php $accordionIndex++; ?>
                    <?php endforeach; ?>
                </div>

            <?php endif; ?>





            <!-- Back Button -->
            <div class="mt-4">
                <?= $this->Html->link(
                    'Back',
                    ['controller' => 'Categories', 'action' => 'index'],
                    ['class' => 'btn btn-light', 'style' => 'border: 2px solid black; font-weight: bold;']
                ) ?>
            </div>
        </main>
    </div>
</div>

<?= $this->Html->scriptStart(['block' => true]) ?>
    document.addEventListener('DOMContentLoaded', () => {
    setupAutoSubmit('searchField', 'stockFilterForm');
    });
<?= $this->Html->scriptEnd() ?>

<?php $this->Html->scriptStart(['block' => true]); ?>
<script>
    let typingTimer;
    const delay = 500; // ms delay

    function setupAutoSubmit(inputId, formId) {
        const input = document.getElementById(inputId);
        const form = document.getElementById(formId);

        if (input && form) {
            input.addEventListener('keyup', () => {
                clearTimeout(typingTimer);
                typingTimer = setTimeout(() => {
                    form.submit();
                }, delay);
            });

            input.addEventListener('keydown', () => {
                clearTimeout(typingTimer);
            });
        }
    }

    setupAutoSubmit('searchStockInput', 'stockFilterForm');
</script>
<?php $this->Html->scriptEnd(); ?>




