<header>
    <link rel="stylesheet" href="<?= $this->Url->assetUrl('/webroot/css/login.css') ?>">
    <title>Cockatoo Cocktail Login</title>
</header>

<!-- Background Image -->
<div class="background" style="background-image: url('<?= $this->Url->assetUrl('img/background-image.jpg') ?>');"></div>

<div class="content">
<div class="container d-flex justify-content-center align-items-center vh-100">
    <div class="card shadow p-4" style="width: 500px; border-radius: 12px;">
        <div class="card-body">
            <h3 class="text-center mb-4">Login</h3>

            <!-- Centered Flash Message -->
            <div class="container">
                <?php $flashMessage = $this->Flash->render(); ?>
                <?php if (!empty($flashMessage)): ?>
                    <div id="flash-message" class="d-flex justify-content-center alert alert-info" role="alert">
                        <?= $flashMessage ?>
                    </div>
                <?php endif; ?>

                <?= $this->fetch('content') ?>
            </div>

            <!-- Login Form -->
            <?= $this->Form->create(null, ['class' => 'needs-validation']) ?>

            <!-- Email/Username -->
            <div class="mb-3">
                <?= $this->Form->control('email', [
                    'type' => 'email',
                    'class' => 'form-control',
                    'label' => 'Username:',
                    'placeholder' => 'Enter your username',
                    'required' => true
                ]) ?>
            </div>

            <!-- Password -->
            <div class="mb-3">
                <?= $this->Form->control('password', [
                    'type' => 'password',
                    'class' => 'form-control',
                    'label' => 'Password:',
                    'placeholder' => 'Enter your password',
                    'required' => true
                ]) ?>
            </div>

            <!-- Submit Button -->
            <div class="d-grid">
                <?= $this->Form->button(__('Login'), [
                    'class' => 'btn btn-primary btn-block'
                ]) ?>
            </div>

            <?= $this->Form->end() ?>

            <!-- Forgot Password Link -->
            <div class="text-center mt-3">
                <?= $this->Html->link(
                    'Forgot Password?',
                    ['controller' => 'Users', 'action' => 'forgotPassword'],
                    ['class' => 'text-decoration-none text-primary fw-bold']
                ) ?>
            </div>

        </div>
    </div>
</div>
</div>

