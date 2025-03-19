<?php
/**
 * CakePHP(tm) : Rapid Development Framework (https://cakephp.org)
 * Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright     Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 * @link          https://cakephp.org CakePHP(tm) Project
 * @since         0.10.0
 * @license       https://opensource.org/licenses/mit-license.php MIT License
 * @var \App\View\AppView $this
 */

$cakeDescription = 'Cockatoo Cocktail System';
?>
<!DOCTYPE html>
<html>
<head>
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>
        <?= $cakeDescription ?>
    </title>
    <?= $this->Html->meta('icon') ?>

    <?= $this->Html->css(['normalize.min', 'milligram.min', 'fonts', 'cake']) ?>

    <?= $this->Html->css('https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css') ?>
    <?= $this->Html->script('https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js') ?>

    <?= $this->fetch('meta') ?>
    <?= $this->fetch('css') ?>
    <?= $this->fetch('script') ?>
</head>
<body>

<?php if ($this->request->getAttribute('identity')): ?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark" style="margin-bottom: 10px">
    <div class="container-fluid">
        <!-- Logo as Home Link -->
        <a class="navbar-brand" href="<?= $this->Url->build(['controller' => 'Users', 'action' => 'dashboard']); ?>">
            <?= $this->Html->image('logo.png', [
                'alt' => 'Home',
                'style' => 'height: 40px; width: auto;'
            ]) ?>
        </a>
        <!-- Mobile Menu Toggle -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarNav" aria-controls="navbarNav"
                aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <!-- Home Link -->
<!--            <a class="navbar-brand" href="--><?php //= $this->Url->build(['controller' => 'Users', 'action' => 'dashboard']); ?><!--"-->
<!--               style="font-size: 18px; padding-top: 10px; padding-bottom: 10px;">-->
<!--                Home-->
<!--            </a>-->

            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <?= $this->Html->link('Stock Management', '/', [
                        'class' => 'nav-link',
                        'style' => 'font-size: 18px; padding-left: 15px; padding-right: 15px; margin-top: 10px'
                    ]) ?>
                </li>
                <li class="nav-item">
                    <?= $this->Html->link('Something', '/', [
                        'class' => 'nav-link',
                        'style' => 'font-size: 18px; padding-left: 15px; padding-right: 15px;margin-top: 10px'
                    ]) ?>
                </li>
                <li class="nav-item">
                    <?= $this->Html->link('Something', '/', [
                        'class' => 'nav-link',
                        'style' => 'font-size: 18px; padding-left: 15px; padding-right: 15px; margin-top: 10px'
                    ]) ?>
                </li>

                <!-- Logout Button (Aligned Right) -->
                <li class="nav-item">
                    <?= $this->Html->link('Logout', ['controller' => 'Users', 'action' => 'logout'], [
                        'class' => 'nav-link', 'style' => 'font-size: 18px; padding-left: 15px; padding-right: 15px; margin-top: 10px'
                    ]) ?>
                </li>

            </ul>
        </div>
    </div>
</nav>
<?php endif; ?>

<main class="main">
    <div class="container">
        <?= $this->Flash->render() ?>
        <?= $this->fetch('content') ?>
    </div>
</main>

<footer>
</footer>

<!-- ✅ Bootstrap JS (Must be loaded after content) -->
<?= $this->Html->script('https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js') ?>

</body>
</html>
