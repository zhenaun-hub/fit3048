<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\EventReport $eventReport
 * @var string[]|\Cake\Collection\CollectionInterface $events
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $eventReport->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $eventReport->id), 'class' => 'side-nav-item']
            ) ?>
            <?= $this->Html->link(__('List Event Reports'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="eventReports form content">
            <?= $this->Form->create($eventReport) ?>
            <fieldset>
                <legend><?= __('Edit Event Report') ?></legend>
                <?php
                    echo $this->Form->control('event_id', ['options' => $events]);
                    echo $this->Form->control('event_date');
                    echo $this->Form->control('notes');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
