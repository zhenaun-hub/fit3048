<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Eventpackage $eventpackage
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Eventpackage'), ['action' => 'edit', $eventpackage->event_id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Eventpackage'), ['action' => 'delete', $eventpackage->event_id], ['confirm' => __('Are you sure you want to delete # {0}?', $eventpackage->event_id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Eventpackages'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Eventpackage'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="eventpackages view content">
            <h3><?= h($eventpackage->Array) ?></h3>
            <table>
                <tr>
                    <th><?= __('Event') ?></th>
                    <td><?= $eventpackage->hasValue('event') ? $this->Html->link($eventpackage->event->event_type, ['controller' => 'Events', 'action' => 'view', $eventpackage->event->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Package') ?></th>
                    <td><?= $eventpackage->hasValue('package') ? $this->Html->link($eventpackage->package->package_name, ['controller' => 'Packages', 'action' => 'view', $eventpackage->package->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Price') ?></th>
                    <td><?= $this->Number->format($eventpackage->price) ?></td>
                </tr>
            </table>
        </div>
    </div>
</div>