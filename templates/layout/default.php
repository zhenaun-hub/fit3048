<?php
use Cake\ORM\TableRegistry;

// ✅ Try to load categories globally
try {
    $categories = TableRegistry::getTableLocator()->get('Categories')->find()->where(['Categories.archived' => 0])->toArray();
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
        <?= $cakeDescription ?>
    </title>
    <?= $this->Html->meta('icon') ?>

<!--    --><?php //= $this->Html->css(['normalize.min', 'milligram.min', 'fonts', 'cake']) ?>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <?= $this->Html->css('https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css') ?>
    <?= $this->Html->script('https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js') ?>

    <?= $this->Html->css('dashboard') ?>
    <?= $this->Html->script('sidebar') ?>
    <?= $this->Html->script('timeoutMsg') ?>
    <?= $this->Html->script('hideAccordion') ?>


    <!-- Load Categories CSS only on Categories pages -->
    <?php if ($this->request->getParam('controller') === 'Categories'): ?>
        <?= $this->Html->script('autoSubmit') ?>
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                setupAutoSubmit('searchName', 'filterForm');
            });
        </script>
    <?php endif; ?>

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
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <?= $this->Html->link('Stock Management', [
                        'controller' => 'Categories',
                        'action' => 'index'
                    ], [
                        'class' => 'nav-link',
                        'style' => 'font-size: 18px; padding-left: 15px; padding-right: 15px; margin-top: 10px'
                    ]) ?>
                </li>
                <li class="nav-item">
                    <?= $this->Html->link('Cocktail Management', [
                        'controller' => 'Cocktails',
                        'action' => 'index'
                    ], [
                        'class' => 'nav-link',
                        'style' => 'font-size: 18px; padding-left: 15px; padding-right: 15px; margin-top: 10px'
                    ]) ?>
                </li>

                <!-- Quote Dropdown -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="quoteDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false" style="font-size: 18px; padding-left: 15px; padding-right: 15px; margin-top: 10px">
                        Quote Management
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="quoteDropdown">
                        <li>
                            <?= $this->Html->link('Events', ['controller' => 'Events', 'action' => 'index'], ['class' => 'dropdown-item']) ?>
                        </li>
                        <li>
                            <?= $this->Html->link('Packages', ['controller' => 'Packages', 'action' => 'index'], ['class' => 'dropdown-item']) ?>
                        </li>
                    </ul>
                </li>

                <!-- Reports Dropdown -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="reportsDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false" style="font-size: 18px; padding-left: 15px; padding-right: 15px; margin-top: 10px">
                        Reports
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="reportsDropdown">
                        <li>
                            <?= $this->Html->link('Event Reports', ['controller' => 'EventReports', 'action' => 'index'], ['class' => 'dropdown-item']) ?>
                        </li>
                        <li>
                            <?= $this->Html->link('Stock Reports', ['controller' => 'StockReports', 'action' => 'index'], ['class' => 'dropdown-item']) ?>
                        </li><li>
                            <?= $this->Html->link('Cocktail Reports', ['controller' => 'CocktailReports', 'action' => 'index'], ['class' => 'dropdown-item']) ?>
                        </li>
                    </ul>
                </li>

                <?php
                $loggedInUser = $this->request->getAttribute('identity');
                $role = $loggedInUser ? $loggedInUser->role : null;
                ?>

                <?php if ($role === 'super'): ?>
                    <li class="nav-item">
                        <?= $this->Html->link('Users Settings', [
                            'controller' => 'Users',
                            'action' => 'index'
                        ], [
                            'class' => 'nav-link',
                            'style' => 'font-size: 18px; padding-left: 15px; padding-right: 15px; margin-top: 10px'
                        ]) ?>
                    </li>
                <?php endif; ?>

                <!-- Logout Button (Aligned Right) -->
                <li class="nav-item">
                    <?= $this->Html->link('Logout', ['controller' => 'Users', 'action' => 'logout'], [
                        'class' => 'nav-link text-danger', 'style' => 'font-size: 18px; padding-left: 15px; padding-right: 15px; margin-top: 10px;'
                    ]) ?>
                </li>

            </ul>
        </div>
    </div>
</nav>
<?php endif; ?>


<?php if ($this->request->getAttribute('identity')): ?>
    <!-- Sidebar -->
    <nav id="sidebar" class="col-md-3 col-lg-2 d-md-block sidebar">
        <div class="position-sticky pt-3"> <!-- Added padding-top -->
            <ul class="nav flex-column">

                <li class="nav-item" style="margin-top: 60px">
                    <?= $this->Html->link('Home', ['controller' => 'Users', 'action' => 'dashboard'], ['class' => 'nav-link text-white sidebar-item']) ?>
                </li>

                <!-- Stock Management (With Dropdown) -->
                <li class="nav-item d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-center">
                        <?= $this->Html->link('Stock Management',
                            ['controller' => 'Categories', 'action' => 'index'],
                            ['class' => 'nav-link text-white sidebar-item mb-0 flex-grow-1']
                        ) ?>
                        <button class="btn btn-sm text-white dropdown-toggle-button"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#stockManagementSubmenu"
                                aria-expanded="false"
                                aria-controls="stockManagementSubmenu"
                                style="border: none; background: none;">
                            <span class="dropdown-icon">&#9660;</span>
                        </button>
                    </div>


                    <ul class="collapse list-unstyled ms-3" id="stockManagementSubmenu">
                        <?php foreach ($categories as $category): ?>
                            <li class="nav-item d-flex flex-column">
                                <!-- Category Name -->
                                <div class="d-flex justify-content-between align-items-center">
                                    <?= $this->Html->link(h($category->name),
                                        ['controller' => 'Stocks', 'action' => 'index', $category->id],
                                        [
                                            'class' => 'nav-link sidebar-subitem mb-0 flex-grow-1',
                                            'escape' => true,
                                            'style' => 'background-color: #A0A0A0; color: #fff;'
                                        ]
                                    ) ?>
                                    <!-- Selection Toggle -->
                                    <button type="button"
                                            data-bs-toggle="collapse"
                                            data-bs-target="#selectionDropdown<?= h($category->id) ?>"
                                            aria-expanded="false"
                                            aria-controls="selectionDropdown<?= h($category->id) ?>"
                                            class="dropdown-toggle-button">
                                        <span class="dropdown-icon">&#9660;</span>
                                    </button>
                                </div>

                                <!-- Selections under each category -->
                                <ul class="collapse list-unstyled ms-3 mt-2" id="selectionDropdown<?= h($category->id) ?>">
                                    <?php
                                    // Fetch unique selections for this category (simplified for inline usage)
                                    $selections = \Cake\ORM\TableRegistry::getTableLocator()->get('Stocks')
                                        ->find()
                                        ->select(['selection'])
                                        ->where(['category_id' => $category->id])
                                        ->distinct()
                                        ->orderAsc('selection')
                                        ->all()
                                        ->extract('selection')
                                        ->toList();
                                    ?>
                                    <?php foreach ($selections as $selection): ?>
                                        <li>
                                            <?= $this->Html->link(h($selection),
                                                ['controller' => 'Stocks', 'action' => 'index', $category->id, '?' => ['selection' => $selection]],
                                                ['class' => 'nav-link sidebar-subitem text-secondary', 'escape' => true]
                                            ) ?>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </li>

                <!-- Cocktail Management -->
                <li class="nav-item">
                    <?= $this->Html->link('Cocktail Management', ['controller' => 'Cocktails', 'action' => 'index'], ['class' => 'nav-link text-white sidebar-item']) ?>
                </li>

                <!-- Quote Management (Dropdown) -->
                <li class="nav-item d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="nav-link text-white sidebar-item mb-0 flex-grow-1">Quote Management</span>
                        <button class="btn btn-sm text-white dropdown-toggle-button"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#quoteManagementSubmenu"
                                aria-expanded="false"
                                aria-controls="quoteManagementSubmenu"
                                style="border: none; background: none;">
                            <span class="dropdown-icon">&#9660;</span>
                        </button>
                    </div>

                    <ul class="collapse list-unstyled ms-3" id="quoteManagementSubmenu">
                        <li>
                            <?= $this->Html->link('Events',
                                ['controller' => 'Events', 'action' => 'index'],
                                ['class' => 'nav-link sidebar-subitem', 'style' => 'background-color: #A0A0A0; color: #fff;
                                 margin-top: 5px; margin-bottom: 5px;']
                            ) ?>
                        </li>
                        <li>
                            <?= $this->Html->link('Packages',
                                ['controller' => 'Packages', 'action' => 'index'],
                                ['class' => 'nav-link sidebar-subitem', 'style' => 'background-color: #A0A0A0; color: #fff;']
                            ) ?>
                        </li>
                    </ul>
                </li>


                <!-- Reports (Dropdown) -->
                <li class="nav-item d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="nav-link text-white sidebar-item mb-0 flex-grow-1">Reports</span>
                        <button class="btn btn-sm text-white dropdown-toggle-button"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#reportsSubmenu"
                                aria-expanded="false"
                                aria-controls="reportsSubmenu"
                                style="border: none; background: none;">
                            <span class="dropdown-icon">&#9660;</span>
                        </button>
                    </div>

                    <ul class="collapse list-unstyled ms-3" id="reportsSubmenu">
                        <li>
                            <?= $this->Html->link('Event Reports',
                                ['controller' => 'EventReports', 'action' => 'index'],
                                ['class' => 'nav-link sidebar-subitem', 'style' => 'background-color: #A0A0A0; color: #fff;
                                margin-top: 5px; margin-bottom: 5px;']
                            ) ?>
                        </li>
                        <li>
                            <?= $this->Html->link('Stock Reports',
                                ['controller' => 'StockReports', 'action' => 'index'],
                                ['class' => 'nav-link sidebar-subitem', 'style' => 'background-color: #A0A0A0; color: #fff;
                                margin-top: 5px; margin-bottom: 5px;']
                            ) ?>
                        </li>
                        <li>
                            <?= $this->Html->link('Cocktail Reports',
                                ['controller' => 'CocktailReports', 'action' => 'index'],
                                ['class' => 'nav-link sidebar-subitem', 'style' => 'background-color: #A0A0A0; color: #fff;
                                margin-top: 5px; margin-bottom: 5px;']
                            ) ?>
                        </li>
                    </ul>
                </li>



                <?php
                $loggedInUser = $this->request->getAttribute('identity');
                $role = $loggedInUser ? $loggedInUser->role : null;
                ?>

                <?php if ($role === 'super'): ?>
                <!-- User Management -->
                    <li class="nav-item">
                        <?= $this->Html->link('Users Settings', ['controller' => 'Users', 'action' => 'index'], ['class' => 'nav-link text-white sidebar-item']) ?>
                    </li>
                <?php endif; ?>

                <!-- Logout -->
                <li class="nav-item">
                    <?= $this->Html->link('Logout', ['controller' => 'Users', 'action' => 'logout'], ['class' => 'nav-link text-danger sidebar-item']) ?>
                </li>
            </ul>
        </div>

        <!-- Sidebar Toggle Button (Bottom Left) -->
        <button class="navbar-toggler" type="button" id="sidebarToggle">
            <span class="navbar-toggler-icon"></span>
        </button>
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

<!-- Bootstrap JS (Must be loaded after content) -->
<?= $this->Html->script('https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js') ?>

<?php //= $this->Html->script('sidebar') ?>

</body>
</html>
