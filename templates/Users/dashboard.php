
<h1>Welcome, <?= h($user->first_name) ?>!</h1>
<p>You are logged in as <?= h($user->role) ?>.</p>

<?= $this->Html->link('Logout', ['controller' => 'Users', 'action' => 'logout'], ['class' => 'btn btn-danger']) ?>

