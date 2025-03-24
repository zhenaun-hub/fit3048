<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Stock $stock
 * @var string[]|\Cake\Collection\CollectionInterface $categories
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $stock->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $stock->id), 'class' => 'side-nav-item']
            ) ?>
            <?= $this->Html->link(__('List Stocks'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="stocks form content">
            <?= $this->Form->create($stock) ?>
            <fieldset>
                <legend><?= __('Add Stock') ?></legend>
                <?php
                echo $this->Form->control('category_id', ['options' => $categories]);
                echo $this->Form->control('name');
                echo $this->Form->control('selection');

                // ml per bottle
                echo $this->Form->control('size', [
                    'type' => 'number',
                    'step' => '1',
                    'label' => 'Size (ml per bottle)',
                ]);

                // cost per bottle
                echo $this->Form->control('cost', [
                    'type' => 'number',
                    'step' => '0.01',
                    'label' => 'Cost (per bottle)',
                ]);

                // store in DB as total ml
                echo $this->Form->control('quantity_bottles', [
                    'type' => 'number',
                    'step' => '1',
                    'label' => 'Quantity (bottles)',
                ]);
                echo $this->Form->control('parlevel');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
