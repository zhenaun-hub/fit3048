<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Eventpackage> $eventpackages
 */
?>
<div class="eventpackages index content">
    <?= $this->Html->link(__('New Eventpackage'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Eventpackages') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('event_id') ?></th>
                    <th><?= $this->Paginator->sort('package_id') ?></th>
                    <th><?= $this->Paginator->sort('price') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($eventpackages as $eventpackage): ?>
                <tr>
                    <td><?= $eventpackage->hasValue('event') ? $this->Html->link($eventpackage->event->event_type, ['controller' => 'Events', 'action' => 'view', $eventpackage->event->id]) : '' ?></td>
                    <td><?= $eventpackage->hasValue('package') ? $this->Html->link($eventpackage->package->package_name, ['controller' => 'Packages', 'action' => 'view', $eventpackage->package->id]) : '' ?></td>
                    <td><?= $this->Number->format($eventpackage->price) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $eventpackage->event_id]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $eventpackage->event_id]) ?>
                        <?= $this->Form->postLink(
                            __('Delete'),
                            ['action' => 'delete', $eventpackage->event_id],
                            [
                                'method' => 'delete',
                                'confirm' => __('Are you sure you want to delete # {0}?', $eventpackage->event_id),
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