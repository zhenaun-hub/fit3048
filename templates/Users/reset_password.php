<div class="container d-flex justify-content-center align-items-center vh-100">
    <div class="card shadow p-4" style="width: 400px; border-radius: 12px;">
        <h3 class="text-center mb-4 fw-bold">Reset Password</h3>
        <?= $this->Form->create() ?>
        <div class="mb-3">
            <?= $this->Form->control('password', [
                'type' => 'password',
                'class' => 'form-control',
                'label' => 'New Password',
                'required' => true
            ]) ?>
        </div>
        <div class="mb-3">
            <?= $this->Form->control('confirm_password', [
                'type' => 'password',
                'class' => 'form-control',
                'label' => 'Confirm Password',
                'required' => true
            ]) ?>
        </div>
        <div class="d-grid">
            <?= $this->Form->button(__('Reset Password'), ['class' => 'btn btn-success']) ?>
        </div>
        <?= $this->Form->end() ?>
    </div>
</div>



