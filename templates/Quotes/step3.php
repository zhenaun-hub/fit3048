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
                            <h3 class="text-center">Enter your Preferences and Event Details</h3>

                            <!--Centered error message-->
                            <?php $flashMessage = $this->Flash->render(); ?>
                            <?php if (!empty($flashMessage)): ?>
                                <div id="flash-message" class="d-flex justify-content-center alert alert-danger text-center flex-column" role="alert">
                                    <?= nl2br(str_replace('.', ".", h(strip_tags($flashMessage)))) ?>
                                </div>
                            <?php endif; ?>

                            <?= $this->Form->create() ?>
                            <div class="row mb-4">
                                <div class="col-md-6 mb-3">
                                    <?= $this->Form->control('date_of_event', [
                                        'label' => ['text' => 'Event Date', 'class' => 'form-label fw-bold'],
                                        'type' => 'date',
                                        'min' => date('Y-m-d', strtotime('+2 day')),
                                        'class' => 'form-control'
                                    ]) ?>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <?= $this->Form->control('event_suburb', [
                                        'label' => ['text' => 'Suburb', 'class' => 'form-label fw-bold'],
                                        'class' => 'form-control',
                                        'list' => 'suburbList',
                                        'autocomplete' => 'off'
                                    ]) ?>
                                    <datalist id="suburbList">
                                        <?php foreach ($suburbs as $suburb): ?>
                                            <option value="<?= h($suburb) ?>"></option>
                                        <?php endforeach; ?>
                                    </datalist>
                                </div>
                            </div>
                            <!-- Number of Guests Range Slider -->
                            <div class="mb-4">
                                <label for="guestRange" class="form-label fw-bold">Number of Guests: <span id="guestValue">50</span></label>
                                <input type="range" min="1" max="200" value="50" class="slider" name="number_of_guest" id="guestRange">
                            </div>

                            <?php
                            $sliderMin = h($minDuration);
                            $sliderValue = isset($this->request->getData()['duration'])
                                ? h($this->request->getData()['duration'])
                                : $sliderMin;
                            ?>
                            <!-- Duration Range Slider -->
                            <div class="mb-4">
                                <label for="durationRange" class="form-label fw-bold">
                                    Duration (Hours): <span id="durationValue"><?= $sliderValue ?></span>
                                </label>
                                <input
                                    type="range"
                                    min="<?= $sliderMin ?>"
                                    max="12"
                                    value="<?= $sliderValue ?>"
                                    step="0.5"
                                    class="slider"
                                    name="duration"
                                    id="durationRange"
                                />
                            </div>

                            <div class="d-flex justify-content-center gap-3 mt-4">
                                <?= $this->Html->link('Back', ['action' => 'step2'], [
                                    'class' => 'btn btn-secondary fw-semibold'
                                ]) ?>
                                <?= $this->Form->button('Continue', ['class' => 'btn btn-black fw-semibold']) ?>
                            </div>

                            <?= $this->Form->end() ?>

                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>
</div>


<script>
    const guestSlider = document.getElementById("guestRange");
    const guestOutput = document.getElementById("guestValue");
    guestOutput.innerText = guestSlider.value;
    guestSlider.oninput = function () {
        guestOutput.innerText = this.value;
    }

    const durationSlider = document.getElementById("durationRange");
    const durationOutput = document.getElementById("durationValue");
    durationOutput.innerText = durationSlider.value;
    durationSlider.oninput = function () {
        durationOutput.innerText = this.value;
    };
</script>
