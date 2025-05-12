<div class="quote-background">
    <div class="container d-flex justify-content-center align-items-center">
        <div class="card quote-card p-4 w-100" style="min-height: 800px;">
            <section>
                <div class="wizard">
                    <div class="wizard-inner mb-4">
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
                                <a href="#" title="Event Preferences">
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
                        <div class="tab-pane active" role="tabpanel" id="step4">
                            <h3 class="text-center custom-step-title">Package Selection</h3>
                            <p class="subtitle">Find the Right Package for You 🍻</p>

                            <br>

                            <div class="row row-cols-1 row-cols-md-3 g-4 text-center">
                                <?php foreach ($packageList as $ep): ?>
                                    <?php
                                    $formId = 'form_' . h($ep->id);
                                    $imageFile = $ep->image ? 'eventpackages/' . h($ep->image) : 'no-image.png';
                                    ?>
                                    <div class="col d-flex align-items-stretch">
                                        <?= $this->Form->create(null, [
                                            'url' => ['action' => 'step4'],
                                            'id' => $formId,
                                            'class' => 'w-100'
                                        ]) ?>
                                        <?= $this->Form->hidden('package_id', ['value' => $ep->package_id]) ?>
                                        <div class="card h-100 hoverable clickable-card" data-form-id="<?= $formId ?>">
                                            <img class="card-img-top" src="<?= $this->Url->image($imageFile) ?>" alt="<?= h($ep->package->package_name) ?>">
                                            <div class="card-body d-flex flex-column">
                                                <h4 class="card-title fs-3 fw-bold"><?= h($ep->package->package_name) ?></h4>
                                                <p class="card-description"><?= nl2br(h($ep->package->description)) ?></p>
                                                <p class="card-price">Starting from $<?= h($ep->price) ?> per person</p>
                                                <div class="mt-auto">
                                                    <button type="submit" class="btn btn-black mt-2 fw-semibold">Select</button>

                                                </div>
                                            </div>
                                        </div>
                                        <?= $this->Form->end() ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>

                            <!-- Notice Section -->
                            <div class="mt-5 p-3 bg-light rounded border text-center">
                                <p class="notice-title">✨ NOTICE</p>
                                <p class="notice-text">
                                    Each package includes RSA-qualified bar staff, glassware hire, ice, bartending tools,
                                    equipment, and ice tubs for chilling drinks.<br>
                                    We can customise our packages to feature your favorite drinks, ensuring a personalised
                                    touch that makes your birthday celebration truly your own.
                                </p>
                            </div>

                            <div class="mt-4 text-center">
                                <?= $this->Html->link('Back', ['action' => 'step3'], ['class' => 'btn btn-secondary']) ?>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>
</div>

<script>
    document.querySelectorAll('.clickable-card').forEach(card => {
        card.addEventListener('click', () => {
            const formId = card.getAttribute('data-form-id');
            document.getElementById(formId).submit();
        });
    });
</script>
