<div class="quote-background">
    <div class="container d-flex justify-content-center align-items-center">
        <div class="card quote-card p-4 w-100" style="min-height: 800px;">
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
                        <h3 class="text-center custom-step-title">
                            Enter Your Details
                        </h3>
                        <!-- Centered Flash Message -->
                        <?php $flashMessage = $this->Flash->render(); ?>
                        <?php if (!empty($flashMessage)): ?>
                            <div id="flash-message" class="d-flex justify-content-center alert alert-info" role="alert">
                                <?= $flashMessage ?>
                            </div>
                        <?php endif; ?>

                        <br>

                        <?= $this->Form->create($customer) ?>
                        <div class="row justify-content-center">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <?= $this->Form->control('customer_first_name', [
                                        'label' => ['text' => 'First Name', 'class' => 'card-title'],
                                        'class' => 'form-control'
                                    ]) ?>
                                </div>
                                <div class="form-group">
                                    <?= $this->Form->control('customer_last_name', [
                                        'label' => ['text' => 'Last Name', 'class' => 'card-title'],
                                        'class' => 'form-control'
                                    ]) ?>
                                </div>
                                <div class="form-group">
                                    <?= $this->Form->control('customer_email', [
                                        'label' => ['text' => 'Email', 'class' => 'card-title'],
                                        'class' => 'form-control',
                                        'type' => 'email',  // 必须是 email 才会触发 HTML5 自动验证
                                        'required' => true
                                    ]) ?>

                                </div>
                                <div class="form-group">
                                    <?= $this->Form->control('customer_contact_number', [
                                        'label' => ['text' => 'Phone (optional)', 'class' => 'card-title'],
                                        'type' => 'tel',
                                        'pattern' => '\d{10,11}',
                                        'title' => "Please enter a valid 10 or 11 digit phone number.",
                                        'class' => 'form-control'
                                    ]) ?>

                                </div>
                                <div class="text-center mt-4">
                                    <?= $this->Form->button('Continue', ['class' => 'btn btn-black fw-semibold']) ?>
                                </div>
                            </div>
                        </div>
                        <?= $this->Form->end() ?>



                    </div>
                </div>
            </div>
        </section>
    </div>
</div>
</div>
