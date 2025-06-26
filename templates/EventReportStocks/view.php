<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\EventReportStock $eventReportStock
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Event Report Stock'), ['action' => 'edit', $eventReportStock->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Event Report Stock'), ['action' => 'delete', $eventReportStock->id], ['confirm' => __('Are you sure you want to delete # {0}?', $eventReportStock->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Event Report Stocks'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Event Report Stock'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="eventReportStocks view content">
            <h3><?= h($eventReportStock->id) ?></h3>
            <table>
                <tr>
                    <th><?= __('Event Report') ?></th>
                    <td><?= $eventReportStock->hasValue('event_report') ? $this->Html->link($eventReportStock->event_report->id, ['controller' => 'EventReports', 'action' => 'view', $eventReportStock->event_report->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Stock') ?></th>
                    <td><?= $eventReportStock->hasValue('stock') ? $this->Html->link($eventReportStock->stock->name, ['controller' => 'Stocks', 'action' => 'view', $eventReportStock->stock->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($eventReportStock->id) ?></td>
                </tr>
                <tr>
                    <th><?= __('Quantity') ?></th>
                    <td><?= $this->Number->format($eventReportStock->quantity) ?></td>
                </tr>
                <tr>
                    <th><?= __('Cost') ?></th>
                    <td><?= $this->Number->format($eventReportStock->cost) ?></td>
                </tr>
                <tr>
                    <th><?= __('Created') ?></th>
                    <td><?= h($eventReportStock->created) ?></td>
                </tr>
            </table>
        </div>
    </div>
</div>