<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\EventReportItem $eventReportItem
 * @var \Cake\Collection\CollectionInterface|string[] $eventReports
 * @var \Cake\Collection\CollectionInterface|string[] $cocktails
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('List Event Report Items'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="eventReportItems form content">
            <?= $this->Form->create($eventReportItem) ?>
            <fieldset>
                <legend><?= __('Add Event Report Item') ?></legend>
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
