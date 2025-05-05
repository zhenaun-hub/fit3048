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
                            <h3 class="text-center">Select a Package</h3>

                            <div class="row mt-4">
                                <?php foreach ($packages as $package): ?>
                                    <div class="col-sm-6 col-md-4 col-lg-3 mt-4">
                                        <?= $this->Form->create(null, ['url' => ['action' => 'step4']]) ?>
                                        <?= $this->Form->hidden('package_id', ['value' => $package->id]) ?>

                                        <button type="submit" class="card hoverable h-100 border-0 p-0 text-start w-100" style="background: none; box-shadow: none;">
                                            <?php
                                            $imageFile = $package->image ? 'packages/' . h($package->image) : 'no-image.png';
                                            ?>
                                            <img class="card-img-top" src="<?= $this->Url->image($imageFile) ?>" alt="<?= h($package->package_name) ?>">

                                            <div class="card-body p-3">
                                                <h5 class="card-title fw-bold"><?= h($package->package_name) ?></h5>
                                                <p class="card-text small"><?= h($package->description) ?></p>
                                                <p class="card-text fw-semibold text-primary">From $<?= number_format($package->min_price, 2) ?></p>
                                            </div>
                                        </button>

                                        <?= $this->Form->end() ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>

                            <div class="mt-4 text-end">
                                <?= $this->Html->link('Back', ['action' => 'step3'], ['class' => 'btn btn-secondary fw-semibold']) ?>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>
</div>

