<div class="container-fluid">
    <div class="row">
        <!-- Main Content Wrapper -->
        <main id="main-content" class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <!-- Page Header -->
            <div class="text-center my-4">
                <h2 class="fw-bold">All Package</h2>
                <hr class="w-100 mx-auto mb-4" />
            </div>

            <!-- Centered Flash Message -->
            <div class="container">
                <?php $flashMessage = $this->Flash->render(); ?>
                <?php if (!empty($flashMessage)): ?>
                    <div id="flash-message" class="d-flex justify-content-center alert alert-primary" role="alert">
                        <?= $flashMessage ?>
                    </div>
                <?php endif; ?>

                <?= $this->fetch('content') ?>
            </div>

            <div class="row mb-4">
                <!-- Create New event Button -->
                <div class="d-flex justify-content-end flex-wrap gap-2 mb-3">
                    <?= $this->Html->link('Create New Package', ['action' => 'add'], [
                        'class' => 'btn btn-warning',
                        'style' => 'border: 2px solid black; font-weight: bold;'
                    ]) ?>
                </div>
            </div>

            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                <tr>
                    <th>Package Name</th>
                    <th>Assigned Events</th>
                    <th>Actions</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($packages as $package): ?>
                    <tr>
                        <td><?= h($package->package_name) ?></td>
                        <td>
                            <?php
                            if (!empty($package->events)) {
                                echo implode(', ', collection($package->events)->extract('event_type')->toArray());
                            } else {
                                echo '<span class="text-muted">No events assigned</span>';
                            }
                            ?>
                        </td>
                        <td class="d-flex flex-wrap gap-2">
                            <?= $this->Html->link(
                                'View',
                                ['action' => 'view', $package->id],
                                [
                                    'class' => 'btn btn-primary btn-sm',
                                    'style' => 'color: white; border: 2px solid black; font-weight: bold;'
                                ]
                            ) ?>

                            <?= $this->Html->link(
                                'Edit',
                                ['action' => 'edit', $package->id],
                                [
                                    'class' => 'btn btn-success btn-sm',
                                    'style' => 'color: white; border: 2px solid black; font-weight: bold;'
                                ]
                            ) ?>

                            <?= $this->Html->link(
                                'Manage Events',
                                ['controller' => 'Eventpackages', 'action' => 'manage', $package->id],
                                [
                                    'class' => 'btn btn-info btn-sm',
                                    'style' => ' color: white;border: 2px solid black; font-weight: bold;'
                                ]
                            ) ?>
                        </td>

                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </main>
    </div>
</div>
