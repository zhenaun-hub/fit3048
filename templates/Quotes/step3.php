<div class="quote-background">
    <div class="container d-flex justify-content-center align-items-center">
        <div class="card quote-card p-4 w-100">
            <section>
                <div class="wizard">
                    <div class="wizard-inner">
                        <div class="connecting-line"></div>
                        <ul class="nav nav-tabs" role="tablist">
                            <li class="completed">
                                <a href="#" title="Customer Detail">
                                    <span class="round-tab"><i class="glyphicon glyphicon-user"></i></span>
                                </a>
                            </li>
                            <li class="completed">
                                <a href="#" title="Select Event">
                                    <span class="round-tab"><i class="glyphicon glyphicon-calendar"></i></span>
                                </a>
                            </li>
                            <li class="active">
                                <a href="#" title="Event preferences">
                                    <span class="round-tab"><i class="glyphicon glyphicon-pencil"></i></span>
                                </a>
                            </li>
                            <li class="disabled">
                                <a href="#" title="Select Package">
                                    <span class="round-tab"><i class="glyphicon glyphicon-list-alt"></i></span>
                                </a>
                            </li>
                            <li class="disabled">
                                <a href="#" title="Confirm">
                                    <span class="round-tab"><i class="glyphicon glyphicon-ok"></i></span>
                                </a>
                            </li>
                        </ul>
                    </div>

                    <div class="tab-content">
                        <div class="tab-pane active" id="step3" role="tabpanel">
                            <h3>Select Your Event</h3>
                            <h3>Event Details</h3><br>

                            <?= $this->Form->create() ?>
                            <?= $this->Form->control('date_of_event', [
                                'label' => 'Event Date', 'type' => 'date', 'class' => 'form-control']) ?>
                            <?= $this->Form->control('event_suburb', [
                                'label' => 'Suburb', 'class' => 'form-control']) ?>
                            <?= $this->Form->control('number_of_guest', [
                                'label' => 'Number of Guests', 'type' => 'number',
                                'min' => 1, 'class' => 'form-control']) ?>
                            <?= $this->Form->control('duration', [
                                'label' => 'Duration (hours)', 'type' => 'number',
                                'step' => '0.5', 'min' => 0.5, 'class' => 'form-control']) ?>

                            <div class="mt-3">
                                <?= $this->Form->button('Continue', ['class' => 'btn btn-primary']) ?>
                                <?= $this->Html->link('Back', ['action' => 'step2'], ['class' => 'btn btn-secondary']) ?>
                            </div>
                            <?= $this->Form->end() ?>

                            <div class="mt-4 text-end">
                                <?= $this->Html->link('Back', ['action' => 'step1'], ['class' => 'btn btn-secondary']) ?>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>
</div>
