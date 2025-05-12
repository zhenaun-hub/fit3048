<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\EventReportItem $eventReportItem
 * @var string[]|\Cake\Collection\CollectionInterface $eventReports
 * @var string[]|\Cake\Collection\CollectionInterface $cocktails
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $eventReportItem->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $eventReportItem->id), 'class' => 'side-nav-item']
            ) ?>
            <?= $this->Html->link(__('List Event Report Items'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="eventReportItems form content">
            <?= $this->Form->create($eventReportItem) ?>
            <fieldset>
                <legend><?= __('Edit Event Report Item') ?></legend>
                <?php
                    echo $this->Form->control('event_report_id', ['options' => $eventReports]);
                    echo $this->Form->control('cocktail_id', ['options' => $cocktails]);
                    echo $this->Form->control('quantity');
                    echo $this->Form->control('cost');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
