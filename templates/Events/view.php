<div class="container mt-5">
    <main id="main-content" class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
        <h2 class="mb-4">Event Details: <?= h($event->event_type) ?></h2>

        <?php if (!empty($event->image)): ?>
            <div class="text-start mb-4">
                <?= $this->Html->image('events/' . $event->image, [
                    'alt' => h($event->event_type),
                    'class' => 'img-fluid rounded shadow-sm',
                    'style' => 'max-width:300px; height:auto;'
                ]) ?>
            </div>
        <?php else: ?>
            <p class="text-muted">No image uploaded for this event type.</p>
        <?php endif; ?>

        <table class="table table-bordered table-striped">
            <tbody>
            <tr>
                <th>Event Type</th>
                <td><?= h($event->event_type) ?></td>
            </tr>
            <tr>
                <th>Description</th>
                <td><?= h($event->description) ?></td>
            </tr>
            <tr>
                <th>Minimum Duration</th>
                <td><?= $event->time_duration !== null ? number_format($event->time_duration, 2) : 'N/A' ?> hours</td>
            </tr>
            </tbody>
        </table>

        <!-- Action Buttons -->
<!--        <div class="d-flex flex-column flex-md-row gap-2 mt-4">-->
<!--            --><?php //= $this->Html->link('Edit Event', ['action' => 'edit', $event->id], ['class' => 'btn btn-primary']) ?>
<!--            --><?php //= $this->Form->postLink('Delete Event', ['action' => 'delete', $event->id], [
//                'confirm' => 'Are you sure you want to delete this event?',
//                'class' => 'btn btn-danger'
//            ]) ?>
<!--        </div>-->
        <div class="d-flex flex-column flex-md-row gap-2 mt-4">
            <?= $this->Html->link('Back to Event List', ['action' => 'index'], ['class' => 'btn btn-secondary']) ?>
        </div>
    </main>
</div>
