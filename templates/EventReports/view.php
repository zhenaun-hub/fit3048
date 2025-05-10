<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\EventReport $eventReport
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Event Report'), ['action' => 'edit', $eventReport->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Event Report'), ['action' => 'delete', $eventReport->id], ['confirm' => __('Are you sure you want to delete # {0}?', $eventReport->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Event Reports'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Event Report'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="eventReports view content">
            <h3><?= h($eventReport->id) ?></h3>
            <table>
                <tr>
                    <th><?= __('Event') ?></th>
                    <td><?= $eventReport->hasValue('event') ? $this->Html->link($eventReport->event->event_type, ['controller' => 'Events', 'action' => 'view', $eventReport->event->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($eventReport->id) ?></td>
                </tr>
                <tr>
                    <th><?= __('Event Date') ?></th>
                    <td><?= h($eventReport->event_date) ?></td>
                </tr>
                <tr>
                    <th><?= __('Created') ?></th>
                    <td><?= h($eventReport->created) ?></td>
                </tr>
            </table>
            <div class="text">
                <strong><?= __('Notes') ?></strong>
                <blockquote>
                    <?= $this->Text->autoParagraph(h($eventReport->notes)); ?>
                </blockquote>
            </div>
            <div class="related">
                <h4><?= __('Related Event Report Items') ?></h4>
                <?php if (!empty($eventReport->event_report_items)) : ?>
                <div class="table-responsive">
                    <table>
                        <tr>
                            <th><?= __('Id') ?></th>
                            <th><?= __('Event Report Id') ?></th>
                            <th><?= __('Cocktail Id') ?></th>
                            <th><?= __('Quantity') ?></th>
                            <th><?= __('Cost') ?></th>
                            <th><?= __('Created') ?></th>
                            <th class="actions"><?= __('Actions') ?></th>
                        </tr>
                        <?php foreach ($eventReport->event_report_items as $eventReportItem) : ?>
                        <tr>
                            <td><?= h($eventReportItem->id) ?></td>
                            <td><?= h($eventReportItem->event_report_id) ?></td>
                            <td><?= h($eventReportItem->cocktail_id) ?></td>
                            <td><?= h($eventReportItem->quantity) ?></td>
                            <td><?= h($eventReportItem->cost) ?></td>
                            <td><?= h($eventReportItem->created) ?></td>
                            <td class="actions">
                                <?= $this->Html->link(__('View'), ['controller' => 'EventReportItems', 'action' => 'view', $eventReportItem->id]) ?>
                                <?= $this->Html->link(__('Edit'), ['controller' => 'EventReportItems', 'action' => 'edit', $eventReportItem->id]) ?>
                                <?= $this->Form->postLink(
                                    __('Delete'),
                                    ['controller' => 'EventReportItems', 'action' => 'delete', $eventReportItem->id],
                                    [
                                        'method' => 'delete',
                                        'confirm' => __('Are you sure you want to delete # {0}?', $eventReportItem->id),
                                    ]
                                ) ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>