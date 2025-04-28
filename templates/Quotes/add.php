<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Quote $quote
 * @var \Cake\Collection\CollectionInterface|string[] $events
 * @var \Cake\Collection\CollectionInterface|string[] $packages
 * @var \Cake\Collection\CollectionInterface|string[] $customers
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('List Quotes'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="quotes form content">
            <?= $this->Form->create($quote) ?>
            <fieldset>
                <legend><?= __('Add Quote') ?></legend>
                <?php
                    echo $this->Form->control('date_of_event');
                    echo $this->Form->control('event_suburb');
                    echo $this->Form->control('number_of_guest');
                    echo $this->Form->control('duration');
                    echo $this->Form->control('notes');
                    echo $this->Form->control('optional_cost');
                    echo $this->Form->control('checked');
                    echo $this->Form->control('event_id', ['options' => $events]);
                    echo $this->Form->control('package_id', ['options' => $packages]);
                    echo $this->Form->control('customer_id', ['options' => $customers]);
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
