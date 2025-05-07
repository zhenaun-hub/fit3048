<div class="quote-background">
    <div class="container d-flex justify-content-center align-items-center">
        <div class="card quote-card p-4 w-100">
        <section>
            <div class="wizard">
                <div class="wizard-inner">
                    <div class="connecting-line"></div>
                    <ul class="nav nav-tabs" role="tablist">
                        <li role="presentation" class="active">
                            <a href="#step1" data-toggle="tab" aria-controls="step1" role="tab" title="Customer Detail">
                                <span class="round-tab">
                                    <i class="glyphicon glyphicon-user"></i>
                                </span>
                            </a>
                        </li>
                        <li role="presentation" class="disabled">
                            <a href="#" data-toggle="tab" title="Select Event">
                                <span class="round-tab">
                                    <i class="glyphicon glyphicon-calendar"></i>
                                </span>
                            </a>
                        </li>
                        <li role="presentation" class="disabled">
                            <a href="#" data-toggle="tab" title="Event preferences">
                                <span class="round-tab">
                                    <i class="glyphicon glyphicon-pencil"></i>
                                </span>
                            </a>
                        </li>
                        <li role="presentation" class="disabled">
                            <a href="#" data-toggle="tab" title="Select Package">
                                <span class="round-tab">
                                    <i class="glyphicon glyphicon-list-alt"></i>
                                </span>
                            </a>
                        </li>
                        <li role="presentation" class="disabled">
                            <a href="#" data-toggle="tab" title="Confirm">
                                <span class="round-tab">
                                    <i class="glyphicon glyphicon-ok"></i>
                                </span>
                            </a>
                        </li>
                    </ul>
                </div>

                <div class="tab-content">
                    <div class="tab-pane active" role="tabpanel" id="step1">
                        <h3 class="text-center">Enter Your Details</h3>
                        <br>

                        <?= $this->Form->create($customer) ?>
                        <div class="form-group">
                            <?= $this->Form->control('customer_first_name', ['label' => 'First Name', 'class' => 'form-control']) ?>
                        </div>
                        <div class="form-group">
                            <?= $this->Form->control('customer_last_name', ['label' => 'Last Name', 'class' => 'form-control']) ?>
                        </div>
                        <div class="form-group">
                            <?= $this->Form->control('customer_email', ['label' => 'Email', 'class' => 'form-control']) ?>
                        </div>
                        <div class="form-group">
                            <?= $this->Form->control('customer_contact_number', ['label' => 'Phone (optional)', 'class' => 'form-control']) ?>
                        </div>
                        <br>
                        <?= $this->Form->button('Continue', ['class' => 'btn btn-primary fw-semibold']) ?>
                        <?= $this->Form->end() ?>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>
</div>
