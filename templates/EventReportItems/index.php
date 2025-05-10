<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\EventReportItem> $eventReportItems
 */
?>
<div class="eventReportItems index content">
    <?= $this->Html->link(__('New Event Report Item'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Event Report Items') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('id') ?></th>
                    <th><?= $this->Paginator->sort('event_report_id') ?></th>
                    <th><?= $this->Paginator->sort('cocktail_id') ?></th>
                    <th><?= $this->Paginator->sort('quantity') ?></th>
                    <th><?= $this->Paginator->sort('cost') ?></th>
                    <th><?= $this->Paginator->sort('created') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($eventReportItems as $eventReportItem): ?>
                <tr>
                    <td><?= $this->Number->format($eventReportItem->id) ?></td>
                    <td><?= $eventReportItem->hasValue('event_report') ? $this->Html->link($eventReportItem->event_report->id, ['controller' => 'EventReports', 'action' => 'view', $eventReportItem->event_report->id]) : '' ?></td>
                    <td><?= $eventReportItem->hasValue('cocktail') ? $this->Html->link($eventReportItem->cocktail->name, ['controller' => 'Cocktails', 'action' => 'view', $eventReportItem->cocktail->id]) : '' ?></td>
                    <td><?= $this->Number->format($eventReportItem->quantity) ?></td>
                    <td><?= $this->Number->format($eventReportItem->cost) ?></td>
                    <td><?= h($eventReportItem->created) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $eventReportItem->id]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $eventReportItem->id]) ?>
                        <?= $this->Form->postLink(
                            __('Delete'),
                            ['action' => 'delete', $eventReportItem->id],
                            [
                                'method' => 'delete',
                                'confirm' => __('Are you sure you want to delete # {0}?', $eventReportItem->id),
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