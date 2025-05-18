<div class="container mt-5">
    <main id="main-content" class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
        <h2 class="mb-4">Edit Event: <?= h($event->event_type) ?></h2>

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

        <?= $this->Form->create($event, ['type' => 'file']) ?>

        <!-- Event Type -->
        <div class="mb-3">
            <?= $this->Form->label('event_type', 'Event Type', ['class' => 'form-label fw-bold']) ?>
            <?= $this->Form->text('event_type', [
                'class' => 'form-control',
                'required' => true
            ]) ?>
        </div>

        <!-- Description -->
        <div class="mb-3">
            <?= $this->Form->label('description', 'Description', ['class' => 'form-label fw-bold']) ?>
            <?= $this->Form->textarea('description', [
                'class' => 'form-control',
                'rows' => 4,
                'placeholder' => 'Enter a brief description for the event...'
            ]) ?>
        </div>

        <!-- Minimum Duration -->
        <div class="mb-3">
            <?= $this->Form->label('time_duration', 'Minimum Duration (hours)', ['class' => 'form-label fw-bold']) ?>
            <?= $this->Form->control('time_duration', [
                'label' => false,
                'type' => 'number',
                'step' => '0.01',
                'class' => 'form-control',
                'min' => '0'
            ]) ?>
        </div>

        <!-- Image Upload -->
        <div class="mb-3">
            <?= $this->Form->label('image', 'Event Image', ['class' => 'form-label fw-bold']) ?>
            <?= $this->Form->file('image', [
                'class' => 'form-control',
                'accept' => 'image/png, image/jpeg, image/jpg, image/gif'
            ]) ?>

            <?php if (!empty($event->image)): ?>
                <div class="mt-2">
                    <p>Current Image:</p>
                    <?= $this->Html->image('events/' . h($event->image), [
                        'alt' => h($event->event_type),
                        'class' => 'img-thumbnail',
                        'style' => 'max-width: 200px; height: auto;'
                    ]) ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Action Buttons -->
        <div class="d-flex flex-column flex-md-row gap-2 mt-4">
            <?= $this->Form->button('Update Event', [
                'class' => 'btn btn-primary',
                'onclick' => 'this.disabled=true; this.form.submit();'
            ]) ?>


            <?= $this->Html->link(
                '<i class="bi bi-arrow-left"></i> Back to Event List',
                ['controller' => 'Events', 'action' => 'index'],
                ['class' => 'btn btn-secondary', 'escape' => false]
            ) ?>
        </div>
        <?= $this->Form->end() ?>

        <div class="d-flex flex-column flex-md-row gap-2 mt-4">
            <!-- Delete Button -->
            <?= $this->Form->postLink(
                '<i class="bi bi-trash"></i> Delete Event',
                ['action' => 'delete', $event->id],
                [
                    'confirm' => 'Are you sure you want to delete this event?',
                    'class' => 'btn btn-danger',
                    'escape' => false
                ]
            ) ?>
        </div>

    </main>
</div>
