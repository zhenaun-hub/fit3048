<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Customer $customer
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Customer'), ['action' => 'edit', $customer->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Customer'), ['action' => 'delete', $customer->id], ['confirm' => __('Are you sure you want to delete # {0}?', $customer->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Customers'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Customer'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="customers view content">
            <h3><?= h($customer->customer_first_name) ?></h3>
            <table>
                <tr>
                    <th><?= __('Customer Email') ?></th>
                    <td><?= h($customer->customer_email) ?></td>
                </tr>
                <tr>
                    <th><?= __('Customer First Name') ?></th>
                    <td><?= h($customer->customer_first_name) ?></td>
                </tr>
                <tr>
                    <th><?= __('Customer Last Name') ?></th>
                    <td><?= h($customer->customer_last_name) ?></td>
                </tr>
                <tr>
                    <th><?= __('Customer Contact Number') ?></th>
                    <td><?= h($customer->customer_contact_number) ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($customer->id) ?></td>
                </tr>
            </table>
            <div class="related">
                <h4><?= __('Related Quotes') ?></h4>
                <?php if (!empty($customer->quotes)) : ?>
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
                        <?php foreach ($customer->quotes as $quote) : ?>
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