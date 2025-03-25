<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Recipe> $recipes
 */
?>
<div class="recipes index content">
    <?= $this->Html->link(__('New Recipe'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Recipes') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('stock_id') ?></th>
                    <th><?= $this->Paginator->sort('cocktail_id') ?></th>
                    <th><?= $this->Paginator->sort('quantity') ?></th>
                    <th><?= $this->Paginator->sort('price') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($recipes as $recipe): ?>
                <tr>
                    <td><?= $recipe->hasValue('stock') ? $this->Html->link($recipe->stock->name, ['controller' => 'Stocks', 'action' => 'view', $recipe->stock->id]) : '' ?></td>
                    <td><?= $recipe->hasValue('cocktail') ? $this->Html->link($recipe->cocktail->name, ['controller' => 'Cocktails', 'action' => 'view', $recipe->cocktail->id]) : '' ?></td>
                    <td><?= $this->Number->format($recipe->quantity) ?></td>
                    <td><?= $recipe->price === null ? '' : $this->Number->format($recipe->price) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $recipe->stock_id]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $recipe->stock_id]) ?>
                        <?= $this->Form->postLink(
                            __('Delete'),
                            ['action' => 'delete', $recipe->stock_id],
                            [
                                'method' => 'delete',
                                'confirm' => __('Are you sure you want to delete # {0}?', $recipe->stock_id),
                            ]
                        ) ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="paginator">
        <ul class="pagination">
            <?= $this->Paginator->first('<< ' . __('first')) ?>
            <?= $this->Paginator->prev('< ' . __('previous')) ?>
            <?= $this->Paginator->numbers() ?>
            <?= $this->Paginator->next(__('next') . ' >') ?>
            <?= $this->Paginator->last(__('last') . ' >>') ?>
        </ul>
        <p><?= $this->Paginator->counter(__('Page {{page}} of {{pages}}, showing {{current}} record(s) out of {{count}} total')) ?></p>
    </div>
</div>