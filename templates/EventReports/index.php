<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\EventReport> $eventReports
 */
?>
<div class="eventReports index content">
    <?= $this->Html->link(__('New Event Report'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Event Reports') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('id') ?></th>
                    <th><?= $this->Paginator->sort('event_id') ?></th>
                    <th><?= $this->Paginator->sort('event_date') ?></th>
                    <th><?= $this->Paginator->sort('created') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($eventReports as $eventReport): ?>
                <tr>
                    <td><?= $this->Number->format($eventReport->id) ?></td>
                    <td><?= $eventReport->hasValue('event') ? $this->Html->link($eventReport->event->event_type, ['controller' => 'Events', 'action' => 'view', $eventReport->event->id]) : '' ?></td>
                    <td><?= h($eventReport->event_date) ?></td>
                    <td><?= h($eventReport->created) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $eventReport->id]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $eventReport->id]) ?>
                        <?= $this->Form->postLink(
                            __('Delete'),
                            ['action' => 'delete', $eventReport->id],
                            [
                                'method' => 'delete',
                                'confirm' => __('Are you sure you want to delete # {0}?', $eventReport->id),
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