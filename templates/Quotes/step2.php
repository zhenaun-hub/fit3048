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
                            <li class="active">
                                <a href="#" title="Select Event">
                                    <span class="round-tab"><i class="glyphicon glyphicon-calendar"></i></span>
                                </a>
                            </li>
                            <li class="disabled">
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
                        <div class="tab-pane active" id="step2" role="tabpanel">
                            <h3>Select Your Event</h3>
                            <div class="row mt-4">
                                <?php foreach ($events as $event): ?>
                                    <div class="col-sm-6 col-md-4 col-lg-3 mt-4">
                                        <div class="card hoverable h-100">
                                            <?php
                                            $imageFile = $event->image ? 'events/' . h($event->image) : 'no-image.png';
                                            ?>
                                            <img class="card-img-top" src="<?= $this->Url->image($imageFile) ?>" alt="<?= h($event->event_type) ?>">
                                            <div class="card-block p-3">
                                                <h5 class="card-title text-center"><?= h($event->event_type) ?></h5>
                                            </div>
                                            <div class="card-footer text-center">
                                                <?= $this->Form->create(null, ['url' => ['action' => 'step2']]) ?>
                                                <?= $this->Form->hidden('event_id', ['value' => $event->id]) ?>
                                                <?= $this->Form->button('Select', ['class' => 'btn btn-primary btn-sm']) ?>
                                                <?= $this->Form->end() ?>                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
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
