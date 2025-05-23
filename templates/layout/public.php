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

    <?= $this->Html->css('https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css') ?>


    <?= $this->Html->css('quote') ?>

    <?= $this->fetch('meta') ?>
    <?= $this->fetch('css') ?>
    <?= $this->fetch('script') ?>
</head>
<body style="position: relative; margin: 0; padding: 0; min-height: 100vh;">
<div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(255,255,255,0.6); z-index: 0;"></div>

<nav id="mainNavbar" class="navbar navbar-expand-lg navbar-dark bg-dark py-3"
     style="border-radius: 0px; height: 100px; background-color: rgba(0, 0, 0, 0.85) !important;
    backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px);">
    <div class="container-fluid">
        <a class="navbar-brand d-flex align-items-center me-auto"
           href="https://www.cockatoococktails.com.au/">
            <?= $this->Html->image('logo.png', [
                'alt' => 'Home',
                'style' => 'height: 80px; width: auto;'
            ]) ?>
        </a>
    </div>
</nav>


<main class="main">
    <div class="container">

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

<div style="position: relative; z-index: 1;">
    <footer style="background-color: black; color: white; padding: 40px 0; font-size: 14px;">
        <div class="container">
            <div class="row text-start">
                <!-- WARNING COLUMN -->
                <div class="col-md-4 mb-4">
                    <p style="font-weight: bold;">WARNING:</p>
                    <p>
                        Under the Liquor Control Reform Act 1998 it is an offence;<br>
                        To supply alcohol to a person under the age of 18 years<br>
                        (Penalty exceeds $17,000). For a person under the age of 18<br>
                        years to purchase or receive liquor (Penalty exceeds $700)
                    </p>
                </div>

                <!-- ACKNOWLEDGEMENT COLUMN -->
                <div class="col-md-4 mb-4">
                    <p style="font-weight: bold;">ACKNOWLEDGEMENT OF TRADITIONAL OWNERS</p>
                    <p>
                        Cockatoo Cocktails acknowledges the<br>
                        Boonwurrung/Bunurong and Wurundjeri Woi Wurrung<br>
                        peoples of the Eastern Kulin Nation as Traditional Owners<br>
                        and Custodians, and pays respect to their Elders past,<br>
                        present and emerging. We acknowledge and uphold<br>
                        Traditional Owner's continuing relationship to the land. We<br>
                        extend our respect to all Aboriginal and Torres Strait<br>
                        Islander peoples.
                    </p>
                </div>

                <!-- LICENCE & CONTACT COLUMN -->
                <div class="col-md-4 mb-4">
                    <p style="font-weight: bold;">RENEWABLE LIMITED LICENCE:</p>
                    <p>No. 36160727 and No. 36162305</p>
                    <p style="font-weight: bold;">CONTACT US:</p>
                    <p>info@cockatoococktails.com.au</p>
                    <p>PO Box 241, Caulfield South 3162</p>
                </div>
            </div>
        </div>
    </footer>

</div>

<!-- Bootstrap JS (Must be loaded after content) -->
<?= $this->Html->script('https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js') ?>
<?= $this->Html->script('https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js') ?>


<?= $this->Html->script('timeoutMsg') ?>

</body>
</html>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const navbar = document.getElementById("mainNavbar");

        window.addEventListener("scroll", function () {
            if (window.scrollY > 50) {
                navbar.classList.add("fixed-top-scroll");
            } else {
                navbar.classList.remove("fixed-top-scroll");
            }
        });
    });
</script>
