<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Package $package
 */
?>

<div class="container mt-5">
    <main id="main-content" class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
        <h2 class="mb-4">Package Details: <?= h($package->package_name) ?></h2>

        <?php if (!empty($package->image)): ?>
            <div class="text-start mb-4">
                <?= $this->Html->image('packages/' . $package->image, [
                    'alt' => h($package->package_name),
                    'class' => 'img-fluid rounded shadow-sm',
                    'style' => 'max-width:300px; height:auto;'
                ]) ?>
            </div>
        <?php else: ?>
            <p class="text-muted">No image uploaded for this package.</p>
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
                <th>Extra Hour Price</th>
                <td>
                    <?= $package->extra_hour_price !== null ? '$' . number_format($package->extra_hour_price, 2) : '<span class="text-muted">Not specified</span>' ?>
                </td>
            </tr>
            </tbody>
        </table>

        <!-- Action Buttons -->
        <div class="d-flex flex-column flex-md-row gap-2 mt-4">
            <?= $this->Html->link('Back to Package List', ['action' => 'index'], ['class' => 'btn btn-secondary']) ?>
        </div>
    </main>
</div>
