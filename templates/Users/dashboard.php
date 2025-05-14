<div class="container-fluid g-0">
    <div class="row">
        <div class="d-flex align-items-start justify-content-center min-vh-100 pt-4">
            <main id="main-content" class="px-md-4 text-center">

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

                <!-- Dashboard Header -->
                <div class="dashboard-header-container">
                    <div class="dashboard-header-card">
                        <h2 class="dashboard-title">
                            <i class="bi bi-speedometer2 me-2"></i> Dashboard
                        </h2>
                    </div>
                </div>

                <!-- Main Menu -->
                <!-- Section 1: Stock and Cocktail Management -->
                <div class="mb-3 mt-5">
                    <h4 class="text-center fw-bold border-bottom pb-2">
                        Stocks and Cocktails
                    </h4>
                </div>


                <div class="row mt-5 text-center justify-content-center">
                    <div class="col-md-4 mb-4">
                        <div class="card card-thick shadow-sm border-0">
                            <div class="card-body">
                                <p class="dashboard-section-title">
                                    <i class="fa-solid fa-boxes-stacked fa-2x mb-2 icon-above"></i><br>
                                    Stock Management
                                </p>

                                <?= $this->Html->link('<i class="bi bi-box-seam me-1"></i> Go to Stock Management >',
                                    ['controller' => 'Categories', 'action' => 'index'],
                                    ['class' => 'dashboard-button', 'escape' => false]) ?>
                            </div>
                        </div>
                    </div>


                    <div class="col-md-4 mb-4">
                        <div class="card card-thick shadow-sm border-0">
                            <div class="card-body">
                                <p class="dashboard-section-title">
                                    <i class="fa-solid fa-martini-glass fa-2x mb-2 icon-above"></i><br>
                                    Cocktail Management
                                </p>

                                <?= $this->Html->link('<i class="bi bi-cup-straw me-1"></i> Go to Cocktail Management >',
                                    ['controller' => 'Cocktails', 'action' => 'index'],
                                    ['class' => 'dashboard-button', 'escape' => false]) ?>
                            </div>
                        </div>
                    </div>

                    <!-- Section 2: Quote and Event Management -->
                    <div class="mb-3 mt-5">
                        <h4 class="text-center fw-bold border-bottom pb-2">Quote Management</h4>
                    </div>

                    <div class="col-md-4 mb-4">
                        <div class="card card-thick shadow-sm border-0">
                            <div class="card-body">
                                <p class="dashboard-section-title">
                                    <i class="fa-solid fa-clipboard-list fa-2x mb-2 icon-above"></i><br>
                                    Events
                                </p>

                                <?= $this->Html->link('<i class="bi bi-cup-straw me-1"></i> Go to Events >',
                                    ['controller' => 'Events', 'action' => 'index'],
                                    ['class' => 'dashboard-button', 'escape' => false]) ?>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4 mb-4">
                        <div class="card card-thick shadow-sm border-0">
                            <div class="card-body">
                                <p class="dashboard-section-title">
                                    <i class="fa-solid fa-gift fa-2x mb-2 icon-above"></i><br>
                                    Packages
                                </p>

                                <?= $this->Html->link('<i class="bi bi-cup-straw me-1"></i> Go to Packages >',
                                    ['controller' => 'Packages', 'action' => 'index'],
                                    ['class' => 'dashboard-button', 'escape' => false]) ?>
                            </div>
                        </div>
                    </div>

                    <!-- Section 3: Reports -->
                    <div class="mb-3 mt-5">
                        <h4 class="text-center fw-bold border-bottom pb-2">Reports</h4>
                    </div>

                    <div class="col-md-4 mb-4">
                        <div class="card card-thick shadow-sm border-0">
                            <div class="card-body">
                                <p class="dashboard-section-title">
                                    <i class="fa-solid fa-file-invoice-dollar fa-2x mb-2 icon-above"></i><br>
                                    Event Reports
                                </p>

                                <?= $this->Html->link('<i class="bi bi-bar-chart me-1"></i> Go to Event Reports >',
                                    ['controller' => 'EventReports', 'action' => 'index'],
                                    ['class' => 'dashboard-button', 'escape' => false]) ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-4">
                        <div class="card card-thick shadow-sm border-0">
                            <div class="card-body">
                                <p class="dashboard-section-title">
                                    <i class="fa-solid fa-file-invoice-dollar fa-2x mb-2 icon-above"></i><br>
                                    Stock Reports
                                </p>

                                <?= $this->Html->link('<i class="bi bi-bar-chart me-1"></i> Go to Stock Reports >',
                                    ['controller' => 'StockReports', 'action' => 'index'],
                                    ['class' => 'dashboard-button', 'escape' => false]) ?>
                            </div>
                        </div>
                    </div><div class="col-md-4 mb-4">
                        <div class="card card-thick shadow-sm border-0">
                            <div class="card-body">
                                <p class="dashboard-section-title">
                                    <i class="fa-solid fa-file-invoice-dollar fa-2x mb-2 icon-above"></i><br>
                                    Cocktail Reports
                                </p>

                                <?= $this->Html->link('<i class="bi bi-bar-chart me-1"></i> Go to Cocktail Reports >',
                                    ['controller' => 'CocktailReports', 'action' => 'index'],
                                    ['class' => 'dashboard-button', 'escape' => false]) ?>
                            </div>
                        </div>
                    </div>


                    <?php
                    $loggedInUser = $this->request->getAttribute('identity');
                    $role = $loggedInUser ? $loggedInUser->role : null;
                    ?>

                    <!-- Section 4: Accounts -->
                    <?php if ($role === 'super'): ?>
                        <div class="mb-3 mt-5">
                            <h4 class="text-center fw-bold border-bottom pb-2">Accounts and Administration</h4>
                        </div>
                        <div class="col-md-4 mb-4">
                            <div class="card card-thick shadow-sm border-0">
                                <div class="card-body">
                                    <p class="dashboard-section-title">
                                        <i class="fa-solid fa-user-cog fa-2x mb-2 icon-above"></i><br>
                                        User Management
                                    </p>

                                    <?= $this->Html->link('<i class="bi bi-people me-1"></i> Go to User Management >',
                                        ['controller' => 'Users', 'action' => 'index'],
                                        ['class' => 'dashboard-button', 'escape' => false]) ?>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                </div>
            </main>
        </div>
    </div>
</div>
