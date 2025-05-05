<div class="container-fluid">
    <div class="row">
        <main id="main-content" class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <div class="text-center my-4">
                <h2 class="fw-bold">Manage Events for Package: <?= h($package->package_name) ?></h2>
            </div>

            <?= $this->Form->create() ?>

            <table class="table table-bordered table-striped mt-3">
                <thead class="table-dark">
                <tr>
                    <th>Event</th>
                    <th class="text-center">Assign</th>
                    <th>Price per person ($)</th>
                    <th>Extra hour price per person ($)</th>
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

