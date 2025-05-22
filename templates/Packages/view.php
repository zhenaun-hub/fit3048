<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Package $package
 */
?>

<div class="container mt-5">
    <main id="main-content" class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
        <h2 class="mb-4">Package Details: <?= h($package->package_name) ?></h2>

        <?php if (!empty($package->eventpackages)): ?>
            <div class="mb-4">
                <h5 class="fw-bold">Event-Specific Images</h5>
                <div class="row">
                    <?php foreach ($package->eventpackages as $eventpackage): ?>
                        <div class="col-md-4 text-center mb-3">
                            <strong><?= h($eventpackage->event->event_type ?? 'Unknown Event') ?></strong><br>
                            <?php if (!empty($eventpackage->image)): ?>
                                <?= $this->Html->image('eventpackages/' . $eventpackage->image, [
                                    'alt' => 'Package for Event',
                                    'class' => 'img-thumbnail mt-2',
                                    'style' => 'max-height: 120px;'
                                ]) ?>
                            <?php else: ?>
                                <div class="text-muted">No image</div>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php else: ?>
            <p class="text-muted">No events or images assigned to this package.</p>
        <?php endif; ?>


        <table class="table table-bordered table-striped">
            <tbody>
            <tr>
                <th>Package Name</th>
                <td><?= h($package->package_name) ?></td>
            </tr>
            <tr>
                <th>Description</th>
                <td><?= h($package->description) ?></td>
            </tr>
            <tr>
                <th>Minimum Price</th>
                <td>$<?= number_format($package->min_price, 2) ?></td>
            </tr>
            <tr>
                <th>Priority</th>
                <td>
                    <?php if ($package->priority !== null): ?>
                        <?= h($package->priority) ?>
                    <?php else: ?>
                        <span class="text-muted">Not set</span>
                    <?php endif; ?>
                </td>
            </tr>
<!--            <tr>-->
<!--                <th>Extra Hour Price</th>-->
<!--                <td>-->
<!--                    --><?php //= $package->extra_hour_price !== null ? '$' . number_format($package->extra_hour_price, 2) : '<span class="text-muted">Not specified</span>' ?>
<!--                </td>-->
<!--            </tr>-->
            </tbody>
        </table>

        <!-- Action Buttons -->
        <div class="d-flex flex-column flex-md-row gap-2 mt-4">
            <?= $this->Html->link('Back to Package List', ['action' => 'index'], ['class' => 'btn btn-secondary']) ?>
        </div>
    </main>
</div>
