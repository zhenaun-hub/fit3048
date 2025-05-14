<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\User $user
 */
?>

<div class="container-fluid">
    <div class="row">
        <!-- Main Content Wrapper -->
        <main id="main-content" class="col-md-9 ms-sm-auto col-lg-10 px-md-4">

            <div class="d-flex justify-content-center mt-5">
                <div class="card p-4 shadow" style="width: 400px; border-radius: 8px;">
                    <h2 class="text-center mb-4 fw-bold">Edit User</h2>

                    <!-- Centered Flash Message -->
                    <div class="container">
                        <?php $flashMessage = $this->Flash->render(); ?>
                        <?php if (!empty($flashMessage)): ?>
                            <div id="flash-message" class="d-flex justify-content-center alert alert-danger" role="alert">
                                <?= $flashMessage ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Form with Prefilled Data -->
                    <?= $this->Form->create($user) ?>

                    <!-- First Name -->
                    <div class="mb-3">
                        <?= $this->Form->control('first_name', [
                            'type' => 'text',
                            'class' => 'form-control',
                            'label' => [
                                'text' => 'First Name',
                                'class' => 'fw-bold'
                            ],
                            'value' => $user->first_name, // Pre-fill existing data
                            'placeholder' => 'Enter first name...',
                            'required' => true
                        ]) ?>
                    </div>

                    <!-- Last Name -->
                    <div class="mb-3">
                        <?= $this->Form->control('last_name', [
                            'type' => 'text',
                            'class' => 'form-control',
                            'label' => [
                                'text' => 'Last Name',
                                'class' => 'fw-bold'
                            ],
                            'value' => $user->last_name, // Pre-fill existing data
                            'placeholder' => 'Enter last name...',
                            'required' => true
                        ]) ?>
                    </div>

                    <!-- Email/ Username -->
                    <div class="mb-3">
                        <?= $this->Form->control('email', [
                            'type' => 'text',
                            'class' => 'form-control',
                            'label' => [
                                'text' => 'Email',
                                'class' => 'fw-bold'
                            ],
                            'value' => $user->email, // Pre-fill existing data
                            'placeholder' => 'Enter email...',
                            'required' => true
                        ]) ?>
                    </div>

                    <!-- Password (Do Not Prefill) -->
                    <div class="mb-3">
                        <?= $this->Form->label('password', 'Password', ['class' => 'fw-bold']) ?>
                        <div class="p-2 rounded mb-1" style="background-color: #dbeafe;">
                            <small class="text-dark">
                                Password must be at least 8 characters long and include both uppercase and lowercase letters.
                            </small>
                        </div>
                        <?= $this->Form->control('password', [
                            'type' => 'password',
                            'class' => 'form-control',
                            'placeholder' => 'Enter new password (leave blank to keep current password)...',
                            'required' => false,
                            'label' => false
                        ]) ?>
                    </div>

                    <!-- Confirm Password (only required if password is entered) -->
                    <div class="mb-3">
                        <?= $this->Form->control('confirm_password', [
                            'type' => 'password',
                            'class' => 'form-control',
                            'label' => [
                                'text' => 'Confirm Password',
                                'class' => 'fw-bold'
                            ],
                            'placeholder' => 'Re-enter new password...',
                            'required' => false
                        ]) ?>
                    </div>

                    <!-- Role -->
                    <div class="mb-3">
                        <?= $this->Form->control('role', [
                            'type' => 'select',
                            'class' => 'form-select',
                            'label' => [
                                'text' => 'Role',
                                'class' => 'fw-bold'
                            ],
                            'options' => [
                                'admin' => 'Admin',
                                'staff' => 'Staff',
                                'super' => 'Super'
                            ],
                            'value' => $user->role // Pre-fill existing data
                        ]) ?>
                    </div>

                    <!-- Confirm and Cancel Buttons -->
                    <div class="d-flex justify-content-center gap-2">
                        <?= $this->Form->button('Save', [
                            'class' => 'btn btn-primary px-4',
                            'onclick' => 'this.disabled=true; this.form.submit();',
                            'style' => 'border: 2px solid black; font-weight: bold;'
                        ]) ?>
                        <?= $this->Html->link('Cancel', ['action' => 'index'], [
                            'class' => 'btn btn-light px-4',
                            'style' => 'border: 2px solid black; font-weight: bold;'
                        ]) ?>
                    </div>

                    <?= $this->Form->end() ?>

                    <!-- Delete Button -->
                    <div class="text-center mt-4">
                        <?= $this->Form->postLink('Delete',
                            ['action' => 'delete', $user->id],
                            [
                                'confirm' => 'Are you sure you want to delete this user?',
                                'class' => 'btn btn-danger mt-2',
                                'style' => 'border: 2px solid black; font-weight: bold;'
                            ]
                        ) ?>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>

