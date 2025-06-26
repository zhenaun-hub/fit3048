<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\EventReportStock> $eventReportStocks
 */
?>
<div class="eventReportStocks index content">
    <?= $this->Html->link(__('New Event Report Stock'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Event Report Stocks') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('id') ?></th>
                    <th><?= $this->Paginator->sort('event_report_id') ?></th>
                    <th><?= $this->Paginator->sort('stock_id') ?></th>
                    <th><?= $this->Paginator->sort('quantity') ?></th>
                    <th><?= $this->Paginator->sort('cost') ?></th>
                    <th><?= $this->Paginator->sort('created') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($eventReportStocks as $eventReportStock): ?>
                <tr>
                    <td><?= $this->Number->format($eventReportStock->id) ?></td>
                    <td><?= $eventReportStock->hasValue('event_report') ? $this->Html->link($eventReportStock->event_report->id, ['controller' => 'EventReports', 'action' => 'view', $eventReportStock->event_report->id]) : '' ?></td>
                    <td><?= $eventReportStock->hasValue('stock') ? $this->Html->link($eventReportStock->stock->name, ['controller' => 'Stocks', 'action' => 'view', $eventReportStock->stock->id]) : '' ?></td>
                    <td><?= $this->Number->format($eventReportStock->quantity) ?></td>
                    <td><?= $this->Number->format($eventReportStock->cost) ?></td>
                    <td><?= h($eventReportStock->created) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $eventReportStock->id]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $eventReportStock->id]) ?>
                        <?= $this->Form->postLink(
                            __('Delete'),
                            ['action' => 'delete', $eventReportStock->id],
                            [
                                'method' => 'delete',
                                'confirm' => __('Are you sure you want to delete # {0}?', $eventReportStock->id),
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