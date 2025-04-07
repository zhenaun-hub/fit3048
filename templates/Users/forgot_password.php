<div class="container d-flex justify-content-center align-items-center vh-100">
    <div class="card shadow p-4" style="width: 400px; border-radius: 12px;">
        <h3 class="text-center mb-4 fw-bold">Forgot Password</h3>
        <?= $this->Form->create() ?>
        <div class="mb-3">
            <?= $this->Form->control('email', [
                'type' => 'email',
                'class' => 'form-control',
                'label' => 'Email Address',
                'required' => true
            ]) ?>
        </div>
        <div class="d-grid">
            <?= $this->Form->button(__('Send Reset Link'), ['class' => 'btn btn-primary']) ?>
        </div>
        <?= $this->Form->end() ?>
    </div>
</div>



