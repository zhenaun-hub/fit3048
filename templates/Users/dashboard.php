<div class="container-fluid g-0">
    <div class="row">

        <!-- Sidebar -->
        <nav class="col-md-3 col-lg-2 d-md-block bg-dark sidebar">
            <div class="position-sticky">
                <h4 class="text-white mt-3">Quick Links</h4>
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <?= $this->Html->link('Dashboard', ['controller' => 'Users', 'action' => 'dashboard'], ['class' => 'nav-link text-white']) ?>
                    </li>
                    <li class="nav-item">
                        <?= $this->Html->link('Cocktail Management', ['controller' => 'Cocktails', 'action' => 'index'], ['class' => 'nav-link text-white']) ?>
                    </li>
                    <li class="nav-item">
                        <?= $this->Html->link('Stock Management', ['controller' => 'Stocks', 'action' => 'index'], ['class' => 'nav-link text-white']) ?>
                    </li>
                    <li class="nav-item">
                        <?= $this->Html->link('User Management', ['controller' => 'Users', 'action' => 'index'], ['class' => 'nav-link text-white']) ?>
                    </li>
                    <li class="nav-item">
                        <?= $this->Html->link('Logout', ['controller' => 'Users', 'action' => 'logout'], ['class' => 'nav-link text-danger']) ?>
                    </li>
                </ul>
            </div>
        </nav>

        <!-- Main Content -->
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <!-- Welcome Section -->
            <div class="mt-4">
                <div class="alert alert-primary" role="alert">
                    <h1 class="h3">Welcome, <?= h($user->first_name) ?>!</h1>
                    <p class="lead">You are logged in as <strong><?= h($user->role) ?></strong>.</p>
                    <p>Here are some quick actions to help you get started:</p>
                </div>
            </div>

            <!-- Main Menu -->
            <div class="row mt-4">
                <!-- Cocktail Management -->
                <div class="col-md-4">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title">🍸 Cocktail Management</h5>
                            <p class="card-text">Manage cocktail recipes and ingredients.</p>
                            <?= $this->Html->link('Go to Cocktail Management', ['controller' => 'Cocktails', 'action' => 'index'], ['class' => 'btn btn-primary']) ?>
                        </div>
                    </div>
                </div>

                <!-- Stock Management -->
                <div class="col-md-4">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title">📦 Stock Management</h5>
                            <p class="card-text">Keep track of stock levels and supplies.</p>
                            <?= $this->Html->link('Go to Stock Management', ['controller' => 'Stocks', 'action' => 'index'], ['class' => 'btn btn-success']) ?>
                        </div>
                    </div>
                </div>

                <!-- User Management -->
                <div class="col-md-4">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title">👥 User Management</h5>
                            <p class="card-text">Manage user roles and permissions.</p>
                            <?= $this->Html->link('Go to User Management', ['controller' => 'Users', 'action' => 'index'], ['class' => 'btn btn-warning']) ?>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>



