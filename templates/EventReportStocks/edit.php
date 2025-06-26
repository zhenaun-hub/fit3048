<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\EventReportStock $eventReportStock
 * @var string[]|\Cake\Collection\CollectionInterface $eventReports
 * @var string[]|\Cake\Collection\CollectionInterface $stocks
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $eventReportStock->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $eventReportStock->id), 'class' => 'side-nav-item']
            ) ?>
            <?= $this->Html->link(__('List Event Report Stocks'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="eventReportStocks form content">
            <?= $this->Form->create($eventReportStock) ?>
            <fieldset>
                <legend><?= __('Edit Event Report Stock') ?></legend>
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
