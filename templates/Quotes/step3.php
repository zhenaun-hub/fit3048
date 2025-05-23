<div class="quote-background">
    <div class="container d-flex justify-content-center align-items-center">
        <!-- card size UNCHANGED: w-100 + min-height -->
        <div class="bg-white w-100 py-5 px-4" style="min-height: 100vh;">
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
                                    'type'        => 'select',
                                    'options'     => array_combine($suburbs, $suburbs),
                                    'empty'       => 'Search or select',
                                    'class'       => 'form-control suburb-select mb-3'
                                ]) ?>
                                <datalist id="suburbList">
                                    <?php foreach ($suburbs as $suburb): ?>
                                        <option value="<?= h($suburb) ?>"></option>
                                    <?php endforeach; ?>
                                </datalist>

                                <br>
                                <!-- guests slider -->
                                <label for="guestRange" class="form-label fw-bold">
                                    Number of Guests: <span id="guestValue">50</span>
                                </label>
                                <input type="range" class="slider w-100 mb-4" min="1" max="200" value="50"
                                       class="slider w-100 mb-4" name="number_of_guest" id="guestRange">

                                <!-- duration slider -->
                                <?php
                                $sliderMin   = 1;
                                $sliderValue = $this->request->getData('duration') ?? $sliderMin;
                                ?>
                                <?php if (empty($isMasterclass)): ?>
                                    <label for="durationRange" class="form-label fw-bold">
                                        Duration (Hours): <span id="durationValue"><?= $sliderValue ?></span>
                                    </label>
                                    <input type="range" class="slider w-100 mb-4" min="<?= $sliderMin ?>" max="6" step="0.5"
                                           value="<?= $sliderValue ?>" class="slider w-100 mb-4"
                                           name="duration" id="durationRange">
                                <?php endif; ?>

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
    document.addEventListener('DOMContentLoaded', () => {

        /* ----- guests slider (always present) ------------------------------ */
        const g  = document.getElementById('guestRange');
        const gv = document.getElementById('guestValue');

        gv.textContent = g.value;
        g.addEventListener('input', () => gv.textContent = g.value);

        /* ----- duration slider (only if NOT a master-class) ---------------- */
        const d  = document.getElementById('durationRange');   // may be null
        const dv = document.getElementById('durationValue');   // may be null

        if (d && dv) {                 // run this block only when the slider exists
            dv.textContent = d.value;
            d.addEventListener('input', () => dv.textContent = d.value);
        }


        // Enable Select2 on suburb field
        $('.suburb-select').select2({
            placeholder: 'Select a suburb...',
            allowClear: true
        });

    });
</script>

<style>
    /* --------  universal variables  -------- */
    :root{
        --rg-track: #E5E5E5;   /* light rose-gold for track */
        --rg-thumb: #D8A190;   /* darker metallic thumb     */
    }

    /* --------  Chrome, Edge, Safari  -------- */
    input[type=range].slider {
        -webkit-appearance: none;
        width: 100%;
        height: 6px;
        border-radius: 3px;
        background: var(--rg-track);
        outline: none;
    }
    input[type=range].slider::-webkit-slider-thumb {
        -webkit-appearance: none;
        appearance: none;
        width: 18px;
        height: 18px;
        border-radius: 50%;
        background: var(--rg-thumb);
        cursor: pointer;
        border: 2px solid #fff;          /* small white ring */
        box-shadow: 0 0 3px rgba(0,0,0,.3);
    }

    /* --------  Firefox  -------- */
    input[type=range].slider::-moz-range-track {
        height: 6px;
        border-radius: 3px;
        background: var(--rg-track);
    }
    input[type=range].slider::-moz-range-thumb {
        width: 18px;
        height: 18px;
        border-radius: 50%;
        background: var(--rg-thumb);
        border: 2px solid #fff;
        cursor: pointer;
        box-shadow: 0 0 3px rgba(0,0,0,.3);
    }

    /* optional hover / active highlight */
    input[type=range].slider:hover::-webkit-slider-thumb,
    input[type=range].slider:active::-webkit-slider-thumb,
    input[type=range].slider:hover::-moz-range-thumb,
    input[type=range].slider:active::-moz-range-thumb {
        background: #c58690;   /* slightly lighter when active */
    }
</style>
