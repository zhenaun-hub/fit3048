<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Stock $stock
 */
?>

<div class="container-fluid">
    <div class="row">
        <!-- Main Content Wrapper -->
        <main id="main-content" class="col-md-9 ms-sm-auto col-lg-10 px-md-4">

            <!-- Center the form -->
            <div class="d-flex justify-content-center mt-5">
                <div class="card p-4 shadow" style="width: 600px; border-radius: 8px;">
                    <h2 class="text-center mb-4 fw-bold">Remove Bottles from <?= h($stock->name) ?></h2>

                    <!-- Centered Flash Message -->
                    <div class="container">
                        <?php $flashMessage = $this->Flash->render(); ?>
                        <?php if (!empty($flashMessage)): ?>
                            <div id="flash-message" class="d-flex justify-content-center alert alert-primary" role="alert">
                                <?= $flashMessage ?>
                            </div>
                        <?php endif; ?>
                    </div>


                    <!-- Form -->
                    <?= $this->Form->create($stock) ?>

                    <!-- Current Quantity and Size (Same Row) -->
                    <div class="row mb-3">
                        <!-- Current Quantity -->
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Current Quantity (ml):</label>
                            <?php
                            $bottles = 0;
                            if (!empty($stock->size) && (float)$stock->size > 0) {
                                $bottles = $stock->quantity / $stock->size;
                            }
                            echo $this->Number->format($bottles, ['places' => 2]);
                            ?>                        </div>

                        <!-- Bottle Size -->
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Size (ml/bottle):</label>
                            <p class="form-control-plaintext"><?= h($stock->size) ?></p>
                        </div>
                    </div>

                    <!-- Number of Bottles to Remove -->
                    <div class="mb-3">
                        <?= $this->Form->control('bottles_to_remove', [
                            'type' => 'number',
                            'step' => '1',
                            'class' => 'form-control',
                            'label' => [
                                'text' => 'How many bottles to remove?',
                                'class' => 'fw-bold'
                            ],
                            'min' => '1',
                            'required' => true,
                            'placeholder' => 'Enter number of bottles...'
                        ]) ?>
                    </div>

                    <!-- Confirm and Cancel Buttons -->
                    <div class="d-flex justify-content-center gap-2">
                        <?= $this->Form->button('Remove Bottles', [
                            'class' => 'btn btn-danger px-4',
                            'onclick' => 'this.disabled=true; this.form.submit();',
                            'style' => 'border: 2px solid black; font-weight: bold;'
                        ]) ?>

                        <?= $this->Html->link('Cancel',
                            ['action' => 'index', $stock->category_id],
                            [
                                'class' => 'btn btn-light px-4',
                                'style' => 'border: 2px solid black; font-weight: bold;'
                            ]
                        ) ?>
                    </div>

                    <?= $this->Form->end() ?>
                </div>
            </div>
        </main>
    </div>
</div>

