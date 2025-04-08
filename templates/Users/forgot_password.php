<header>
    <link rel="stylesheet" href="<?= $this->Url->assetUrl('/webroot/css/login.css') ?>">
    <title>Cockatoo Cocktail Forget Password</title>
</header>

<!-- Background Image -->
<div class="background" style="background-image: url('<?= $this->Url->assetUrl('img/background-image.jpg') ?>');"></div>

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

        <!-- Back to Login -->
        <div class="text-center mt-3">
            <?= $this->Html->link(
                '<i class="bi bi-arrow-left"></i> Cancel',
                ['controller' => 'Users', 'action' => 'login'],
                ['class' => 'text-decoration-none text-primary fw-bold', 'escape' => false]
            ) ?>
        </div>

    </div>
</div>



