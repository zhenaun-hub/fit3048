<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Quote $quote
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Quote'), ['action' => 'edit', $quote->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Quote'), ['action' => 'delete', $quote->id], ['confirm' => __('Are you sure you want to delete # {0}?', $quote->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Quotes'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Quote'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="quotes view content">
            <h3><?= h($quote->event_suburb) ?></h3>
            <table>
                <tr>
                    <th><?= __('Event Suburb') ?></th>
                    <td><?= h($quote->event_suburb) ?></td>
                </tr>
                <tr>
                    <th><?= __('Event') ?></th>
                    <td><?= $quote->hasValue('event') ? $this->Html->link($quote->event->event_type, ['controller' => 'Events', 'action' => 'view', $quote->event->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Package') ?></th>
                    <td><?= $quote->hasValue('package') ? $this->Html->link($quote->package->package_name, ['controller' => 'Packages', 'action' => 'view', $quote->package->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Customer') ?></th>
                    <td><?= $quote->hasValue('customer') ? $this->Html->link($quote->customer->customer_first_name, ['controller' => 'Customers', 'action' => 'view', $quote->customer->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($quote->id) ?></td>
                </tr>
                <tr>
                    <th><?= __('Number Of Guest') ?></th>
                    <td><?= $this->Number->format($quote->number_of_guest) ?></td>
                </tr>
                <tr>
                    <th><?= __('Duration') ?></th>
                    <td><?= $quote->duration === null ? '' : $this->Number->format($quote->duration) ?></td>
                </tr>
                <tr>
                    <th><?= __('Optional Cost') ?></th>
                    <td><?= $quote->optional_cost === null ? '' : $this->Number->format($quote->optional_cost) ?></td>
                </tr>
                <tr>
                    <th><?= __('Date Of Event') ?></th>
                    <td><?= h($quote->date_of_event) ?></td>
                </tr>
                <tr>
                    <th><?= __('Checked') ?></th>
                    <td><?= $quote->checked ? __('Yes') : __('No'); ?></td>
                </tr>
            </table>
            <div class="text">
                <strong><?= __('Notes') ?></strong>
                <blockquote>
                    <?= $this->Text->autoParagraph(h($quote->notes)); ?>
                </blockquote>
            </div>
        </div>
    </div>
</div>