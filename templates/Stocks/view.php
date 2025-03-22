<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Stock $stock
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Stock'), ['action' => 'edit', $stock->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Stock'), ['action' => 'delete', $stock->id], ['confirm' => __('Are you sure you want to delete # {0}?', $stock->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Stocks'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Stock'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="stocks view content">
            <h3><?= h($stock->name) ?></h3>
            <table>
                <tr>
                    <th><?= __('Category') ?></th>
                    <td><?= $stock->hasValue('category') ? $this->Html->link($stock->category->name, ['controller' => 'Categories', 'action' => 'view', $stock->category->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Name') ?></th>
                    <td><?= h($stock->name) ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($stock->id) ?></td>
                </tr>
                <tr>
                    <th><?= __('Size') ?></th>
                    <td><?= $stock->size === null ? '' : $this->Number->format($stock->size) ?></td>
                </tr>
                <tr>
                    <th><?= __('Cost') ?></th>
                    <td><?= $stock->cost === null ? '' : $this->Number->format($stock->cost) ?></td>
                </tr>
                <tr>
                    <th><?= __('Cost Per Ml') ?></th>
                    <td><?= $stock->cost_per_ml === null ? '' : $this->Number->format($stock->cost_per_ml) ?></td>
                </tr>
                <tr>
                    <th><?= __('Quantity') ?></th>
                    <td><?= $stock->quantity === null ? '' : $this->Number->format($stock->quantity) ?></td>
                </tr>
                <tr>
                    <th><?= __('Parlevel') ?></th>
                    <td><?= $stock->parlevel === null ? '' : $this->Number->format($stock->parlevel) ?></td>
                </tr>
            </table>
            <div class="text">
                <strong><?= __('Selection') ?></strong>
                <blockquote>
                    <?= $this->Text->autoParagraph(h($stock->selection)); ?>
                </blockquote>
            </div>
            <div class="related">
                <h4><?= __('Related Recipes') ?></h4>
                <?php if (!empty($stock->recipes)) : ?>
                <div class="table-responsive">
                    <table>
                        <tr>
                            <th><?= __('Stock Id') ?></th>
                            <th><?= __('Cocktail Id') ?></th>
                            <th><?= __('Selection') ?></th>
                            <th><?= __('Price') ?></th>
                            <th class="actions"><?= __('Actions') ?></th>
                        </tr>
                        <?php foreach ($stock->recipes as $recipe) : ?>
                        <tr>
                            <td><?= h($recipe->stock_id) ?></td>
                            <td><?= h($recipe->cocktail_id) ?></td>
                            <td><?= h($recipe->selection) ?></td>
                            <td><?= h($recipe->price) ?></td>
                            <td class="actions">
                                <?= $this->Html->link(__('View'), ['controller' => 'Recipes', 'action' => 'view', $recipe->stock_id]) ?>
                                <?= $this->Html->link(__('Edit'), ['controller' => 'Recipes', 'action' => 'edit', $recipe->stock_id]) ?>
                                <?= $this->Form->postLink(
                                    __('Delete'),
                                    ['controller' => 'Recipes', 'action' => 'delete', $recipe->stock_id],
                                    [
                                        'method' => 'delete',
                                        'confirm' => __('Are you sure you want to delete # {0}?', $recipe->stock_id),
                                    ]
                                ) ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>