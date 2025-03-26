<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Cocktail $cocktail
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Cocktail'), ['action' => 'edit', $cocktail->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Cocktail'), ['action' => 'delete', $cocktail->id], ['confirm' => __('Are you sure you want to delete # {0}?', $cocktail->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Cocktails'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Cocktail'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="cocktails view content">
            <h3><?= h($cocktail->name) ?></h3>
            <table>
                <tr>
                    <th><?= __('Name') ?></th>
                    <td><?= h($cocktail->name) ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($cocktail->id) ?></td>
                </tr>
                <tr>
                    <th><?= __('Price') ?></th>
                    <td><?= $this->Number->format($cocktail->price) ?></td>
                </tr>
                <tr>
                    <th><?= __('Quantity') ?></th>
                    <td><?= $this->Number->format($cocktail->quantity) ?></td>
                </tr>
            </table>
            <div class="related">
                <h4><?= __('Related Recipes') ?></h4>
                <?php if (!empty($cocktail->recipes)) : ?>
                <div class="table-responsive">
                    <table>
                        <tr>
                            <th><?= __('Stock Id') ?></th>
                            <th><?= __('Cocktail Id') ?></th>
                            <th><?= __('Quantity') ?></th>
                            <th><?= __('Note') ?></th>
                            <th><?= __('Selection') ?></th>
                            <th><?= __('Price') ?></th>
                            <th class="actions"><?= __('Actions') ?></th>
                        </tr>
                        <?php foreach ($cocktail->recipes as $recipe) : ?>
                        <tr>
                            <td><?= h($recipe->stock_id) ?></td>
                            <td><?= h($recipe->cocktail_id) ?></td>
                            <td><?= h($recipe->quantity) ?></td>
                            <td><?= h($recipe->note) ?></td>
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