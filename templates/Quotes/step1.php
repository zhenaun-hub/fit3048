<div class="container mt-5">
    <div class="stepwizard">
        <div class="stepwizard-row setup-panel">
            <div class="stepwizard-step">
                <a href="#" class="btn btn-primary btn-circle">1</a>
                <p>Customer</p>
            </div>
            <div class="stepwizard-step">
                <a href="#" class="btn btn-default btn-circle disabled">2</a>
                <p>Event</p>
            </div>
            <div class="stepwizard-step">
                <a href="#" class="btn btn-default btn-circle disabled">3</a>
                <p>Package</p>
            </div>
            <div class="stepwizard-step">
                <a href="#" class="btn btn-default btn-circle disabled">4</a>
                <p>Details</p>
            </div>
            <div class="stepwizard-step">
                <a href="#" class="btn btn-default btn-circle disabled">5</a>
                <p>Confirm</p>
            </div>
        </div>
    </div>

    <h2 class="mt-4">Step 1: Customer Information</h2>

    <?= $this->Form->create($customer) ?>
    <div class="form-group">
        <?= $this->Form->control('customer_first_name', ['label' => 'First Name', 'class' => 'form-control']) ?>
    </div>
    <div class="form-group">
        <?= $this->Form->control('customer_last_name', ['label' => 'Last Name', 'class' => 'form-control']) ?>
    </div>
    <div class="form-group">
        <?= $this->Form->control('customer_email', ['label' => 'Email (optional)', 'class' => 'form-control']) ?>
    </div>
    <div class="form-group">
        <?= $this->Form->control('customer_contact_number', ['label' => 'Phone (optional)', 'class' => 'form-control']) ?>
    </div>
    <?= $this->Form->button('Next', ['class' => 'btn btn-primary']) ?>
    <?= $this->Form->end() ?>
</div>
