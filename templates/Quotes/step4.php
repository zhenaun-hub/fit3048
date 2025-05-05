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
                            <li class="completed">
                                <a href="#" title="Event preferences">
                                    <span class="round-tab"><i class="glyphicon glyphicon-pencil"></i></span>
                                </a>
                            </li>
                            <li class="active">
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
                        <div class="tab-pane active" id="step4" role="tabpanel">
                            <h3>Select a Package</h3>
                            <div class="row">
                                <?php foreach ($packages as $p): ?>
                                    <div class="col-md-4 mt-3">
                                        <?= $this->Form->create(null, ['url' => ['action' => 'step4']]) ?>
                                        <?= $this->Form->hidden('package_id', ['value' => $p->id]) ?>
                                        <div class="card p-3">
                                            <h5><?= h($p->package_name) ?></h5>
                                            <p><?= h($p->description) ?></p>
                                            <span>From $<?= $p->min_price ?></span>
                                            <?= $this->Form->button('Choose', ['class' => 'btn btn-primary btn-sm mt-2']) ?>
                                        </div>
                                        <?= $this->Form->end() ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>
</div>
