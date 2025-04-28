<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Event $event
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Event'), ['action' => 'edit', $event->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Event'), ['action' => 'delete', $event->id], ['confirm' => __('Are you sure you want to delete # {0}?', $event->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Events'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Event'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="events view content">
            <h3><?= h($event->event_type) ?></h3>
            <table>
                <tr>
                    <th><?= __('Event Type') ?></th>
                    <td><?= h($event->event_type) ?></td>
                </tr>
                <tr>
                    <th><?= __('Image') ?></th>
                    <td><?= h($event->image) ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($event->id) ?></td>
                </tr>
                <tr>
                    <th><?= __('Time Duration') ?></th>
                    <td><?= $event->time_duration === null ? '' : $this->Number->format($event->time_duration) ?></td>
                </tr>
            </table>
            <div class="text">
                <strong><?= __('Description') ?></strong>
                <blockquote>
                    <?= $this->Text->autoParagraph(h($event->description)); ?>
                </blockquote>
            </div>
            <div class="related">
                <h4><?= __('Related Eventpackages') ?></h4>
                <?php if (!empty($event->eventpackages)) : ?>
                <div class="table-responsive">
                    <table>
                        <tr>
                            <th><?= __('Event Id') ?></th>
                            <th><?= __('Package Id') ?></th>
                            <th class="actions"><?= __('Actions') ?></th>
                        </tr>
                        <?php foreach ($event->eventpackages as $eventpackage) : ?>
                        <tr>
                            <td><?= h($eventpackage->event_id) ?></td>
                            <td><?= h($eventpackage->package_id) ?></td>
                            <td class="actions">
                                <?= $this->Html->link(__('View'), ['controller' => 'Eventpackages', 'action' => 'view', $eventpackage->event_id]) ?>
                                <?= $this->Html->link(__('Edit'), ['controller' => 'Eventpackages', 'action' => 'edit', $eventpackage->event_id]) ?>
                                <?= $this->Form->postLink(
                                    __('Delete'),
                                    ['controller' => 'Eventpackages', 'action' => 'delete', $eventpackage->event_id],
                                    [
                                        'method' => 'delete',
                                        'confirm' => __('Are you sure you want to delete # {0}?', $eventpackage->event_id),
                                    ]
                                ) ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
                <?php endif; ?>
            </div>
            <div class="related">
                <h4><?= __('Related Quotes') ?></h4>
                <?php if (!empty($event->quotes)) : ?>
                <div class="table-responsive">
                    <table>
                        <tr>
                            <th><?= __('Id') ?></th>
                            <th><?= __('Date Of Event') ?></th>
                            <th><?= __('Event Suburb') ?></th>
                            <th><?= __('Number Of Guest') ?></th>
                            <th><?= __('Duration') ?></th>
                            <th><?= __('Notes') ?></th>
                            <th><?= __('Optional Cost') ?></th>
                            <th><?= __('Checked') ?></th>
                            <th><?= __('Event Id') ?></th>
                            <th><?= __('Package Id') ?></th>
                            <th><?= __('Customer Id') ?></th>
                            <th class="actions"><?= __('Actions') ?></th>
                        </tr>
                        <?php foreach ($event->quotes as $quote) : ?>
                        <tr>
                            <td><?= h($quote->id) ?></td>
                            <td><?= h($quote->date_of_event) ?></td>
                            <td><?= h($quote->event_suburb) ?></td>
                            <td><?= h($quote->number_of_guest) ?></td>
                            <td><?= h($quote->duration) ?></td>
                            <td><?= h($quote->notes) ?></td>
                            <td><?= h($quote->optional_cost) ?></td>
                            <td><?= h($quote->checked) ?></td>
                            <td><?= h($quote->event_id) ?></td>
                            <td><?= h($quote->package_id) ?></td>
                            <td><?= h($quote->customer_id) ?></td>
                            <td class="actions">
                                <?= $this->Html->link(__('View'), ['controller' => 'Quotes', 'action' => 'view', $quote->id]) ?>
                                <?= $this->Html->link(__('Edit'), ['controller' => 'Quotes', 'action' => 'edit', $quote->id]) ?>
                                <?= $this->Form->postLink(
                                    __('Delete'),
                                    ['controller' => 'Quotes', 'action' => 'delete', $quote->id],
                                    [
                                        'method' => 'delete',
                                        'confirm' => __('Are you sure you want to delete # {0}?', $quote->id),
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