<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\EventReportItem $eventReportItem
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Event Report Item'), ['action' => 'edit', $eventReportItem->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Event Report Item'), ['action' => 'delete', $eventReportItem->id], ['confirm' => __('Are you sure you want to delete # {0}?', $eventReportItem->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Event Report Items'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Event Report Item'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="eventReportItems view content">
            <h3><?= h($eventReportItem->id) ?></h3>
            <table>
                <tr>
                    <th><?= __('Event Report') ?></th>
                    <td><?= $eventReportItem->hasValue('event_report') ? $this->Html->link($eventReportItem->event_report->id, ['controller' => 'EventReports', 'action' => 'view', $eventReportItem->event_report->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Cocktail') ?></th>
                    <td><?= $eventReportItem->hasValue('cocktail') ? $this->Html->link($eventReportItem->cocktail->name, ['controller' => 'Cocktails', 'action' => 'view', $eventReportItem->cocktail->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($eventReportItem->id) ?></td>
                </tr>
                <tr>
                    <th><?= __('Quantity') ?></th>
                    <td><?= $this->Number->format($eventReportItem->quantity) ?></td>
                </tr>
                <tr>
                    <th><?= __('Cost') ?></th>
                    <td><?= $this->Number->format($eventReportItem->cost) ?></td>
                </tr>
                <tr>
                    <th><?= __('Created') ?></th>
                    <td><?= h($eventReportItem->created) ?></td>
                </tr>
            </table>
        </div>
    </div>
</div>