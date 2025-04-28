<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Quote> $quotes
 */
?>
<div class="quotes index content">
    <?= $this->Html->link(__('New Quote'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Quotes') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('id') ?></th>
                    <th><?= $this->Paginator->sort('date_of_event') ?></th>
                    <th><?= $this->Paginator->sort('event_suburb') ?></th>
                    <th><?= $this->Paginator->sort('number_of_guest') ?></th>
                    <th><?= $this->Paginator->sort('duration') ?></th>
                    <th><?= $this->Paginator->sort('optional_cost') ?></th>
                    <th><?= $this->Paginator->sort('checked') ?></th>
                    <th><?= $this->Paginator->sort('event_id') ?></th>
                    <th><?= $this->Paginator->sort('package_id') ?></th>
                    <th><?= $this->Paginator->sort('customer_id') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($quotes as $quote): ?>
                <tr>
                    <td><?= $this->Number->format($quote->id) ?></td>
                    <td><?= h($quote->date_of_event) ?></td>
                    <td><?= h($quote->event_suburb) ?></td>
                    <td><?= $this->Number->format($quote->number_of_guest) ?></td>
                    <td><?= $quote->duration === null ? '' : $this->Number->format($quote->duration) ?></td>
                    <td><?= $quote->optional_cost === null ? '' : $this->Number->format($quote->optional_cost) ?></td>
                    <td><?= h($quote->checked) ?></td>
                    <td><?= $quote->hasValue('event') ? $this->Html->link($quote->event->event_type, ['controller' => 'Events', 'action' => 'view', $quote->event->id]) : '' ?></td>
                    <td><?= $quote->hasValue('package') ? $this->Html->link($quote->package->package_name, ['controller' => 'Packages', 'action' => 'view', $quote->package->id]) : '' ?></td>
                    <td><?= $quote->hasValue('customer') ? $this->Html->link($quote->customer->customer_first_name, ['controller' => 'Customers', 'action' => 'view', $quote->customer->id]) : '' ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $quote->id]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $quote->id]) ?>
                        <?= $this->Form->postLink(
                            __('Delete'),
                            ['action' => 'delete', $quote->id],
                            [
                                'method' => 'delete',
                                'confirm' => __('Are you sure you want to delete # {0}?', $quote->id),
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