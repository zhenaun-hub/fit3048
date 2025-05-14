<div class="container-fluid">
    <div class="row">
        <main id="main-content" class="col-md-9 ms-sm-auto col-lg-10 px-md-4">

            <div class="text-center my-4">
                <h2 class="fw-bold">Archived Categories</h2>
                <hr class="w-100 mx-auto mb-4" />
            </div>

            <!-- Centered Flash Message -->
            <div class="container">
                <?php $flashMessage = $this->Flash->render(); ?>
                <?php if (!empty($flashMessage)): ?>
                    <div id="flash-message" class="d-flex justify-content-center alert alert-primary" role="alert">
                        <?= $flashMessage ?>
                    </div>
                <?php endif; ?>
            </div>

            <ul class="list-group">
                <?php foreach ($categories as $cat): ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span class="fs-5"><?= h($cat->name) ?></span>
                        <?= $this->Form->postLink('Restore', ['action' => 'restore', $cat->id], [
                            'confirm' => 'Are you sure you want to restore this category?',
                            'class' => 'btn btn-primary',
                            'style' => 'border:2px solid black;'
                        ]) ?>
                    </li>
                <?php endforeach; ?>
            </ul>

            <div class="mt-4">
                <?= $this->Html->link('Back to All Categories',
                    ['action' => 'index'],
                    ['class' => 'btn btn-light', 'style'=>'border:2px solid black;font-weight:bold;']
                ) ?>
            </div>

        </main>
    </div>
</div>
