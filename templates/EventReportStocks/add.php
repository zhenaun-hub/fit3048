<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\EventReportStock $eventReportStock
 * @var \Cake\Collection\CollectionInterface|string[] $eventReports
 * @var \Cake\Collection\CollectionInterface|string[] $stocks
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('List Event Report Stocks'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="eventReportStocks form content">
            <?= $this->Form->create($eventReportStock) ?>
            <fieldset>
                <legend><?= __('Add Event Report Stock') ?></legend>
                <?php
                    echo $this->Form->control('event_report_id', ['options' => $eventReports]);
                    echo $this->Form->control('stock_id', ['options' => $stocks]);
                    echo $this->Form->control('quantity');
                    echo $this->Form->control('cost');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
