<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Recipe $recipe
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Recipe'), ['action' => 'edit', $recipe->stock_id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Recipe'), ['action' => 'delete', $recipe->stock_id], ['confirm' => __('Are you sure you want to delete # {0}?', $recipe->stock_id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Recipes'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Recipe'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="recipes view content">
            <h3><?= h($recipe->Array) ?></h3>
            <table>
                <tr>
                    <th><?= __('Stock') ?></th>
                    <td><?= $recipe->hasValue('stock') ? $this->Html->link($recipe->stock->name, ['controller' => 'Stocks', 'action' => 'view', $recipe->stock->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Cocktail') ?></th>
                    <td><?= $recipe->hasValue('cocktail') ? $this->Html->link($recipe->cocktail->name, ['controller' => 'Cocktails', 'action' => 'view', $recipe->cocktail->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Quantity') ?></th>
                    <td><?= $this->Number->format($recipe->quantity) ?></td>
                </tr>
                <tr>
                    <th><?= __('Price') ?></th>
                    <td><?= $recipe->price === null ? '' : $this->Number->format($recipe->price) ?></td>
                </tr>
            </table>
            <div class="text">
                <strong><?= __('Note') ?></strong>
                <blockquote>
                    <?= $this->Text->autoParagraph(h($recipe->note)); ?>
                </blockquote>
            </div>
            <div class="text">
                <strong><?= __('Selection') ?></strong>
                <blockquote>
                    <?= $this->Text->autoParagraph(h($recipe->selection)); ?>
                </blockquote>
            </div>
        </div>
    </div>
</div>