<div class="quote-background">
    <div class="container d-flex justify-content-center align-items-center">
        <div class="card quote-card p-4 w-100" style="min-height: 800px;">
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

                            <h3 class="text-center custom-step-title">
                                Select Your Event
                            </h3>
                            <!-- Centered Flash Message -->
                            <?php $flashMessage = $this->Flash->render(); ?>
                            <?php if (!empty($flashMessage)): ?>
                                <div id="flash-message" class="d-flex justify-content-center alert alert-info" role="alert">
                                    <?= $flashMessage ?>
                                </div>
                            <?php endif; ?>

                            <div class="row mt-4">
                                <?php foreach ($events as $event): ?>
                                    <div class="col-sm-6 col-md-4 col-lg-3 mt-4">
                                        <?= $this->Form->create(null, ['url' => ['action' => 'step2'], 'id' => 'form_' . $event->id]) ?>
                                        <?= $this->Form->hidden('event_id', ['value' => $event->id]) ?>
                                        <div class="card hoverable h-100 clickable-card" data-form-id="form_<?= $event->id ?>">
                                            <?php
                                            $imageFile = $event->image ? 'events/' . h($event->image) : 'no-image.png';
                                            ?>
                                            <img class="card-img-top" src="<?= $this->Url->image($imageFile) ?>" alt="<?= h($event->event_type) ?>">
                                            <div class="card-block p-3">
                                                <h5 class="card-title text-center m-0"><?= h($event->event_type) ?></h5>
                                            </div>
                                        </div>
                                        <?= $this->Form->end() ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>

                            <br>
                            <div class="mt-4 text-center">
                                <?= $this->Html->link('Back', ['action' => 'step1'], ['class' => 'btn btn-secondary fw-semibold']) ?>
                            </div>

<!--                            <div class="mt-4 text-center">-->
<!--                                --><?php //= $this->Html->link('Back', ['action' => 'step1'], ['class' => 'btn btn-secondary fw-semibold']) ?>
<!--                                --><?php //= $this->Html->link('Continue', ['action' => 'step3'], ['class' => 'btn btn-black fw-semibold', 'id' => 'next-button']) ?>
<!--                            </div>-->
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>
</div>

<!--<script>-->
<!--    document.querySelectorAll('.clickable-card').forEach(card => {-->
<!--        card.addEventListener('click', () => {-->
<!--            document.querySelectorAll('.clickable-card').forEach(c => c.classList.remove('selected'));-->
<!--            card.classList.add('selected');-->
<!--            document.querySelector('#next-button').style.display = 'inline-block';-->
<!--            window.selectedFormId = card.getAttribute('data-form-id');-->
<!--        });-->
<!--    });-->
<!---->
<!--    document.querySelector('#next-button').addEventListener('click', () => {-->
<!--        if (window.selectedFormId) {-->
<!--            document.getElementById(window.selectedFormId).submit();-->
<!--        }-->
<!--    });-->
<!---->
<!--</script>-->

<script>
    document.querySelectorAll('.clickable-card').forEach(card => {
        card.addEventListener('click', () => {
            const formId = card.getAttribute('data-form-id');
            document.getElementById(formId).submit();
        });
    });
</script>
