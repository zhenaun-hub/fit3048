<div class="container-fluid g-0">
    <div class="row">

        <!-- ✅ Sidebar -->
        <nav id="sidebar" class="col-md-3 col-lg-2 d-md-block sidebar">
            <div class="position-sticky pt-3"> <!-- Added padding-top -->
                <ul class="nav flex-column">

                    <li class="nav-item">
                        <?= $this->Html->link('Home', ['controller' => 'Users', 'action' => 'dashboard'], ['class' => 'nav-link text-white sidebar-item']) ?>
                    </li>

                    <!-- Stock Management (With Dropdown) -->
                    <li class="nav-item">
                        <a href="#stockManagementSubmenu" class="nav-link text-white sidebar-item d-flex justify-content-between align-items-center" data-bs-toggle="collapse">
                            Stock Management
                            <span class="dropdown-icon">&#9660;</span> <!-- Dropdown icon -->
                        </a>
                        <ul class="collapse list-unstyled ms-3" id="stockManagementSubmenu">
                            <li>
                                <?= $this->Html->link('Beverages', ['controller' => 'Stocks', 'action' => 'beverages'], ['class' => 'nav-link text-white']) ?>
                            </li>
                            <li>
                                <?= $this->Html->link('Ingredients', ['controller' => 'Stocks', 'action' => 'ingredients'], ['class' => 'nav-link text-white']) ?>
                            </li>
                            <li>
                                <?= $this->Html->link('Glassware', ['controller' => 'Stocks', 'action' => 'glassware'], ['class' => 'nav-link text-white']) ?>
                            </li>
                        </ul>
                    </li>

                    <!-- Cocktail Management -->
                    <li class="nav-item">
                        <?= $this->Html->link('Cocktail Management', ['controller' => 'Cocktails', 'action' => 'index'], ['class' => 'nav-link text-white sidebar-item']) ?>
                    </li>

                    <!-- User Management -->
                    <li class="nav-item">
                        <?= $this->Html->link('User Management', ['controller' => 'Users', 'action' => 'index'], ['class' => 'nav-link text-white sidebar-item']) ?>
                    </li>

                    <!-- Logout -->
                    <li class="nav-item">
                        <?= $this->Html->link('Logout', ['controller' => 'Users', 'action' => 'logout'], ['class' => 'nav-link text-danger sidebar-item']) ?>
                    </li>
                </ul>
            </div>

            <!-- ✅ Sidebar Toggle Button (Bottom Left) -->
            <button class="navbar-toggler" type="button" id="sidebarToggle">
                <span class="navbar-toggler-icon"></span>
            </button>
        </nav>

        <!-- ✅ Main Content -->
        <main id="main-content" class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
            <!-- ✅ Navbar (Above Sidebar) -->
            <nav class="navbar navbar-dark bg-dark sticky-top">
                <span class="navbar-brand">Dashboard</span>
            </nav>

            <!-- ✅ Welcome Section -->
            <div class="mt-4">
                <div class="alert alert-primary" role="alert">
                    <h1 class="h3">Welcome, <?= h($user->first_name) ?>!</h1>
                    <p class="lead">You are logged in as <strong><?= h($user->role) ?></strong>.</p>
                </div>
            </div>

            <!-- ✅ Main Menu -->
            <div class="row mt-5">
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Stock Management</h5>
                            <?= $this->Html->link('Go to Stock Management', ['controller' => 'Stocks', 'action' => 'index'], ['class' => 'btn btn-primary']) ?>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Cocktail Management</h5>
                            <?= $this->Html->link('Go to Cocktail Management', ['controller' => 'Cocktails', 'action' => 'index'], ['class' => 'btn btn-primary']) ?>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">User Management</h5>
                            <?= $this->Html->link('Go to User Management', ['controller' => 'Users', 'action' => 'index'], ['class' => 'btn btn-primary']) ?>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>



