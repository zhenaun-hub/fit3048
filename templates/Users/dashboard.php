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

                    <div class="col-md-4 mb-4">
                        <div class="card card-thick shadow-sm border-0">
                            <div class="card-body">
                                <p class="dashboard-section-title">
                                    <i class="fa-solid fa-martini-glass fa-2x mb-2 icon-above"></i><br>
                                    Event Management
                                </p>

                                <?= $this->Html->link('<i class="bi bi-cup-straw me-1"></i> Go to Event Management >',
                                    ['controller' => 'Events', 'action' => 'index'],
                                    ['class' => 'dashboard-button', 'escape' => false]) ?>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4 mb-4">
                        <div class="card card-thick shadow-sm border-0">
                            <div class="card-body">
                                <p class="dashboard-section-title">
                                    <i class="fa-solid fa-martini-glass fa-2x mb-2 icon-above"></i><br>
                                    Package Management
                                </p>

                                <?= $this->Html->link('<i class="bi bi-cup-straw me-1"></i> Go to Package Management >',
                                    ['controller' => 'Package', 'action' => 'index'],
                                    ['class' => 'dashboard-button', 'escape' => false]) ?>
                            </div>
                        </div>
                    </div>

                    <?php
                    $loggedInUser = $this->request->getAttribute('identity');
                    $role = $loggedInUser ? $loggedInUser->role : null;
                    ?>

                    <?php if ($role === 'super'): ?>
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
