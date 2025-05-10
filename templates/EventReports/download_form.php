<?= $this->Html->css('cocktails') ?>

<div class="container mt-5">
    <main id="main-content" class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h2 class="mb-4 text-center">Download Event Reports</h2>

                        <?= $this->Form->create(null, ['url' => ['action' => 'downloadPdf'], 'type' => 'get']) ?>

                        <div class="mb-3">
                            <?= $this->Form->control('from', [
                                'type' => 'date',
                                'label' => 'From Date',
                                'class' => 'form-control',
                                'required' => true
                            ]) ?>
                        </div>

                        <div class="mb-3">
                            <?= $this->Form->control('to', [
                                'type' => 'date',
                                'label' => 'To Date',
                                'class' => 'form-control',
                                'required' => true
                            ]) ?>
                        </div>

                        <div class="d-flex justify-content-between mt-4">
                            <?= $this->Form->button('Generate PDF', [
                                'class' => 'btn btn-primary',
                                'escape' => false
                            ]) ?>
                            <?= $this->Html->link('Back to Reports', ['action' => 'index'], [
                                'class' => 'btn btn-secondary'
                            ]) ?>
                        </div>

                        <?= $this->Form->end() ?>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>
