<div class="container-fluid">
    <div class="row">
        <main id="main-content" class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="text-center my-4">
                <h2 class="fw-bold">Manage Events for Package: <?= h($package->package_name) ?></h2>
            </div>

            <!-- Centered Flash Message -->
            <div class="container">
                <?php $flashMessage = $this->Flash->render(); ?>
                <?php if (!empty($flashMessage)): ?>
                    <div id="flash-message" class="d-flex justify-content-center alert alert-danger" role="alert">
                        <?= $flashMessage ?>
                    </div>
                <?php endif; ?>

                <?= $this->fetch('content') ?>
            </div>

            <?= $this->Form->create(null, ['type' => 'file']) ?>

            <table class="table table-bordered table-striped mt-3">
                <thead class="table-dark">
                <tr>
                    <th>Event</th>
                    <th class="text-center">Assign</th>
                    <th>Price per person ($)</th>
                    <th>Extra hour price per person ($)</th>
                    <th>Upload Image</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($events as $eventId => $eventName): ?>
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
                        <td>
                            <?= $this->Form->control("events.$eventId.extra_price", [
                                'type' => 'number',
                                'label' => false,
                                'step' => '0.01',
                                'min' => '0',
                                'class' => 'form-control',
                                'value' => $existingLinks[$eventId]->extra_price ?? ''
                            ]) ?>
                        </td>
                        <td>
                            <?= $this->Form->control("events.$eventId.image", [
                                'type' => 'file',
                                'label' => false,
                                'class' => 'form-control',
                                'accept' => 'image/png, image/jpeg, image/jpg, image/gif'
                            ]) ?>

                            <?php if (!empty($existingLinks[$eventId]->image)): ?>
                                <div class="mt-2">
                                    <?= $this->Html->image('eventpackages/' . h($existingLinks[$eventId]->image), [
                                        'alt' => 'Image',
                                        'style' => 'max-width: 100px; height: auto;'
                                    ]) ?>
                                </div>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>

            <div class="d-flex gap-2 mt-4">
                <?= $this->Form->button('Save Changes', ['class' => 'btn btn-success']) ?>
                <?= $this->Html->link('Back to Package List', ['controller' => 'Packages', 'action' => 'index'], ['class' => 'btn btn-secondary']) ?>
            </div>

            <?= $this->Form->end() ?>
        </main>
    </div>
</div>

