<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Package $package
 * @var array $allEvents
 * @var array $existingLinks
 */
?>

<div class="container-fluid">
    <div class="row">
        <!-- Main Content Wrapper -->
        <main id="main-content" class="col-md-9 ms-sm-auto col-lg-10 px-md-4">

            <!-- Page Header -->
            <div class="text-center my-4">
                <h2 class="fw-bold">Manage Events for: <?= h($package->package_name) ?></h2>
            </div>

            <!-- Flash Message -->
            <div class="container">
                <?php $flashMessage = $this->Flash->render(); ?>
                <?php if (!empty($flashMessage)): ?>
                    <div id="flash-message" class="d-flex justify-content-center alert alert-info" role="alert">
                        <?= $flashMessage ?>
                    </div>
                <?php endif; ?>

                <?= $this->fetch('content') ?>
            </div>

            <!-- Form -->
            <?= $this->Form->create($package) ?>

            <table class="table table-bordered table-striped mt-3">
                <thead class="table-dark">
                <tr>
                    <th>Event</th>
                    <th class="text-center">Assign</th>
                    <th>Price for this Event ($)</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($allEvents as $eventId => $eventName): ?>
                    <tr>
                        <td><?= h($eventName) ?></td>
                        <td class="text-center">
                            <?= $this->Form->control("events.$eventId.assigned", [
                                'type' => 'checkbox',
                                'label' => false,
                                'checked' => isset($existingLinks[$eventId]),
                                'class' => 'form-check-input'
                            ]) ?>
                        </td>
                        <td>
                            <?= $this->Form->control("events.$eventId.price", [
                                'type' => 'number',
                                'label' => false,
                                'step' => '0.01',
                                'min' => '0',
                                'class' => 'form-control',
                                'value' => $existingLinks[$eventId]->price ?? ''
                            ]) ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>

            <!-- Buttons -->
            <div class="d-flex flex-column flex-md-row gap-2 mt-4">
                <?= $this->Form->button('Save Changes', [
                    'class' => 'btn btn-success',
                    'onclick' => 'this.disabled=true; this.form.submit();'
                ]) ?>

                <?= $this->Html->link(
                    '<i class="bi bi-arrow-left"></i> Back to Package List',
                    ['action' => 'index'],
                    ['class' => 'btn btn-secondary', 'escape' => false]
                ) ?>
            </div>

            <?= $this->Form->end() ?>
        </main>
    </div>
</div>
