<div class="container-fluid g-0">
    <div class="row">
        <!-- Main Content -->
        <main id="main-content" class="col-md-9 ms-sm-auto col-lg-10 px-md-4">

            <div class="dashboard-header">
                <h2>Dashboard</h2>
            </div>

            <!-- Main Menu -->
            <div class="row mt-5">
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Stock Management</h5>
                            <?= $this->Html->link('Go to Stock Management', ['controller' => 'Categories', 'action' => 'index'], ['class' => 'btn btn-primary']) ?>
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



