<div class="quote-background">
    <div class="container d-flex justify-content-center align-items-center">
        <!-- card size UNCHANGED: w-100 + min-height -->
        <div class="card quote-card p-4 w-100" style="min-height: 800px;">
            <section>
                <div class="wizard">
                    <div class="wizard-inner">
                        <div class="connecting-line"></div>
                        <ul class="nav nav-tabs" role="tablist">
                            <li class="completed"><a href="#"><span class="round-tab"><i class="glyphicon glyphicon-user"></i></span></a></li>
                            <li class="completed"><a href="#"><span class="round-tab"><i class="glyphicon glyphicon-calendar"></i></span></a></li>
                            <li class="active"><a href="#"><span class="round-tab"><i class="glyphicon glyphicon-pencil"></i></span></a></li>
                            <li class="disabled"><a href="#"><span class="round-tab"><i class="glyphicon glyphicon-list-alt"></i></span></a></li>
                            <li class="disabled"><a href="#"><span class="round-tab"><i class="glyphicon glyphicon-ok"></i></span></a></li>
                        </ul>
                    </div>

                    <div class="tab-content">
                        <div class="tab-pane active" id="step3" role="tabpanel">
                            <h3 class="text-center mb-4">Enter your Preferences and Event Details</h3>

                            <?php if ($msg = $this->Flash->render()): ?>
                                <div class="alert alert-danger text-center"><?= $msg ?></div>
                            <?php endif; ?>

                            <!-- ❶ form wrapper: centred, max-width 500 -->
                            <div class="mx-auto" style="max-width:300px;">
                                <?= $this->Form->create() ?>

                                <?= $this->Form->control('date_of_event', [
                                    'label' => ['text' => 'Event Date', 'class' => 'form-label fw-bold'],
                                    'type'  => 'date',
                                    'min'   => date('Y-m-d', strtotime('+2 day')),
                                    'class' => 'form-control mb-3'
                                ]) ?>

                                <?= $this->Form->control('event_suburb', [
                                    'label'       => ['text' => 'Suburb', 'class' => 'form-label fw-bold'],
                                    'class'       => 'form-control mb-3',
                                    'list'        => 'suburbList',
                                    'autocomplete'=> 'off'
                                ]) ?>
                                <datalist id="suburbList">
                                    <?php foreach ($suburbs as $suburb): ?>
                                        <option value="<?= h($suburb) ?>"></option>
                                    <?php endforeach; ?>
                                </datalist>

                                <!-- guests slider -->
                                <label for="guestRange" class="form-label fw-bold">
                                    Number of Guests: <span id="guestValue">50</span>
                                </label>
                                <input type="range" min="1" max="200" value="50"
                                       class="slider w-100 mb-4" name="number_of_guest" id="guestRange">

                                <!-- duration slider -->
                                <?php
                                $sliderMin   = h($minDuration);
                                $sliderValue = $this->request->getData('duration') ?? $sliderMin;
                                ?>
                                <label for="durationRange" class="form-label fw-bold">
                                    Duration (Hours): <span id="durationValue"><?= $sliderValue ?></span>
                                </label>
                                <input type="range" min="<?= $sliderMin ?>" max="6" step="0.5"
                                       value="<?= $sliderValue ?>" class="slider w-100 mb-4"
                                       name="duration" id="durationRange">

                                <!-- buttons -->
                                <div class="d-flex justify-content-center gap-3">
                                    <?= $this->Html->link('Back', ['action' => 'step2'],
                                        ['class' => 'btn btn-secondary fw-semibold']) ?>
                                    <?= $this->Form->button('Continue', ['class' => 'btn btn-black fw-semibold']) ?>
                                </div>

                                <?= $this->Form->end() ?>
                            </div> <!-- /form wrapper -->
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>
</div>

<script>
    const g = document.getElementById('guestRange'),
        gv = document.getElementById('guestValue'),
        d  = document.getElementById('durationRange'),
        dv = document.getElementById('durationValue');
    gv.textContent = g.value; dv.textContent = d.value;
    g.oninput = () => gv.textContent = g.value;
    d.oninput = () => dv.textContent = d.value;
</script>
