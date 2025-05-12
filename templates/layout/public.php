<?php
use Cake\ORM\TableRegistry;

// ✅ Try to load categories globally
try {
    $categories = TableRegistry::getTableLocator()->get('Categories')->find('all')->toArray();
} catch (\Exception $e) {
    $categories = []; // ✅ If categories table is empty, set to empty array
}
?>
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
        Cockatoo Cocktail Quote Enquiry
    </title>
    <?= $this->Html->meta('icon') ?>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;700&display=swap" rel="stylesheet">


    <?= $this->Html->css('https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css') ?>
    <?= $this->Html->script('https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js') ?>

    <?= $this->Html->css('https://maxcdn.bootstrapcdn.com/bootstrap/3.3.0/css/bootstrap.min.css') ?>
    <?= $this->Html->script('https://code.jquery.com/jquery-1.11.1.min.js') ?>
    <?= $this->Html->script('https://maxcdn.bootstrapcdn.com/bootstrap/3.3.0/js/bootstrap.min.js') ?>


    <?= $this->Html->css('quote') ?>

    <?= $this->fetch('meta') ?>
    <?= $this->fetch('css') ?>
    <?= $this->fetch('script') ?>
</head>
<body style="position: relative; margin: 0; padding: 0; min-height: 100vh; background: url('<?= $this->Url->image("background-image2.jpg") ?>') no-repeat center center fixed; background-size: cover;">
<div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(255,255,255,0.6); z-index: 0;"></div>

<main class="main">
    <div class="container">
        <!-- Centered Flash Message -->
<!--        --><?php //$flashMessage = $this->Flash->render(); ?>
<!--        --><?php //if (!empty($flashMessage)): ?>
<!--            <div id="flash-message" class="d-flex justify-content-center alert alert-info" role="alert">-->
<!--                --><?php //= $flashMessage ?>
<!--            </div>-->
<!--        --><?php //endif; ?>

        <?= $this->fetch('content') ?>
    </div>
</main>

<?= $this->Html->scriptBlock("
    $(document).ready(function () {
        $('.nav-tabs > li a[title]').tooltip();
        $('a[data-toggle=\"tab\"]').on('show.bs.tab', function (e) {
            var \$target = \$(e.target);
            if (\$target.parent().hasClass('disabled')) {
                return false;
            }
        });

        $('.next-step').click(function () {
            var \$active = $('.wizard .nav-tabs li.active');
            \$active.next().removeClass('disabled');
            nextTab(\$active);
        });

        $('.prev-step').click(function () {
            var \$active = $('.wizard .nav-tabs li.active');
            prevTab(\$active);
        });

        function nextTab(elem) {
            \$(elem).next().find('a[data-toggle=\"tab\"]').click();
        }
        function prevTab(elem) {
            \$(elem).prev().find('a[data-toggle=\"tab\"]').click();
        }
    });
") ?>


<footer>
</footer>

<!-- Bootstrap JS (Must be loaded after content) -->
<?= $this->Html->script('https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js') ?>

<?= $this->Html->script('timeoutMsg') ?>

</body>
</html>

