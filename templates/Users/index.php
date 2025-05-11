<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\User> $users
 */
?>

<div class="container-fluid">
    <div class="row">
        <!-- Main Content Wrapper -->
        <main id="main-content" class="col-md-9 ms-sm-auto col-lg-10 px-md-4">

            <!-- Page Header -->
            <div class="text-center my-4">
                <h2 class="fw-bold">Users Settings</h2>
                <hr class="w-100 mx-auto mb-4" />
            </div>

            <!-- Add New User Button -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <?= $this->Html->link(
                    'Add New User',
                    ['action' => 'add'],
                    ['class' => 'btn btn-warning', 'style' => 'border: 2px solid black; font-weight: bold;']
                ) ?>
            </div>

            <!-- Centered Flash Message -->
            <div class="container">
                <?php $flashMessage = $this->Flash->render(); ?>
                <?php if (!empty($flashMessage)): ?>
                    <div id="flash-message" class="d-flex justify-content-center alert alert-primary" role="alert">
                        <?= $flashMessage ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- User Table -->
            <div class="table-responsive">
                <table class="table table-dark table-striped">
                    <thead class="table-primary">
                    <tr>
                        <th>ID</th>
                        <th>First Name</th>
                        <th>Last Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th class="text-center">Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($users as $user): ?>
                        <tr>
                            <td><?= $this->Number->format($user->id) ?></td>
                            <td><?= h($user->first_name) ?></td>
                            <td><?= h($user->last_name) ?></td>
                            <td><?= h($user->email) ?></td>
                            <td><?= h($user->role) ?></td>
                            <td class="text-center">
                                <!-- Edit Button -->
                                <?= $this->Html->link('Edit',
                                    ['action' => 'edit', $user->id],
                                    ['class' => 'btn btn-success me-1']
                                ) ?>

                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="paginator mt-4">
                <ul class="pagination justify-content-center">
                    <?= $this->Paginator->first('<< First') ?>
                    <?= $this->Paginator->prev('< Previous') ?>
                    <?= $this->Paginator->numbers() ?>
                    <?= $this->Paginator->next('Next >') ?>
                    <?= $this->Paginator->last('Last >>') ?>
                </ul>
                <p class="text-center">
                    <?= $this->Paginator->counter(__('Page {{page}} of {{pages}}, showing {{current}} record(s) out of {{count}} total')) ?>
                </p>
            </div>

            <!-- Back Button -->
            <div class="mt-4">
                <?= $this->Html->link('Back to Dashboard',
                    ['controller' => 'Users', 'action' => 'dashboard'],
                    ['class' => 'btn btn-light', 'style' => 'border: 2px solid black; font-weight: bold;']
                ) ?>
            </div>

        </main>
    </div>
</div>

