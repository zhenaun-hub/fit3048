<?php
/**
 * @var \App\View\AppView                 $this
 * @var \Cake\Datasource\ResultSetInterface $categories   // already ordered by sort_order ASC
 */
?>

<?= $this->Html->css('cocktails') ?>
<?= $this->Html->script('autoSubmit') ?>

<!-- SortableJS CDN -->
<?= $this->Html->script('https://cdnjs.cloudflare.com/ajax/libs/Sortable/1.15.0/Sortable.min.js') ?>

<div class="container-fluid">
    <div class="row">
        <main id="main-content" class="col-md-9 ms-sm-auto col-lg-10 px-md-4">

            <!-- Page header -->
            <div class="text-center my-4">
                <h2 class="fw-bold">All Categories</h2>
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

            <!-- search + create -->
            <div class="row mb-4">
                <div class="col-md-8 col-sm-12">
                    <?= $this->Form->create(null, ['type' => 'get', 'id' => 'filterForm']) ?>
                    <div class="input-group">
                        <?= $this->Form->control('search', [
                            'id'          => 'searchName',
                            'value'       => $this->request->getQuery('search'),
                            'class'       => 'form-control',
                            'placeholder' => 'Search categories…',
                            'label'       => false
                        ]) ?>
                    </div>
                    <?= $this->Form->end() ?>
                </div>

                <div class="col-md-4 col-sm-12 text-end mt-3 mt-md-0">
                    <?= $this->Html->link('Create Category', ['action' => 'add'], [
                        'class' => 'btn btn-warning',
                        'style' => 'border:2px solid black; font-weight: bold;'
                    ]) ?>
                </div>
            </div>

            <!--View Archived Categories-->
            <div class="mb-3">
                <?= $this->Html->link('View Archived Categories', ['action' => 'archived'], [
                    'class' => 'btn btn-secondary',
                    'style' => 'border:2px solid black; font-weight: bold;'
                ]) ?>
            </div>

            <!-- draggable list -->
            <ul id="category-list" class="list-group">
                <?php foreach ($categories as $cat): ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center"
                        data-id="<?= $cat->id ?>">
                        <span class="fs-5">
                            <?= $this->Html->link(
                                h($cat->name),
                                ['controller' => 'Stocks', 'action' => 'index', $cat->id],
                                ['class' => 'text-decoration-none text-dark']
                            ) ?>
                        </span>
                        <div>
                            <?= $this->Html->link('Select',
                                ['controller' => 'Stocks', 'action' => 'index', $cat->id],
                                ['class' => 'btn btn-primary', 'style'=>'border:2px solid black;font-weight: bold;']
                            ) ?>
                            <?= $this->Html->link('Edit',
                                ['action' => 'edit', $cat->id],
                                ['class' => 'btn btn-success', 'style'=>'border:2px solid black;  font-weight: bold;']
                            ) ?>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>

            <!-- back -->
            <div class="mt-4">
                <?= $this->Html->link('Back to Dashboard',
                    ['controller' => 'Users', 'action' => 'dashboard'],
                    ['class' => 'btn btn-light', 'style'=>'border:2px solid black;font-weight:bold;']
                ) ?>
            </div>
        </main>
    </div>
</div>

<script>
    // instant search
    setupAutoSubmit('searchName', 'filterForm');

    // drag‑and‑drop ordering
    document.addEventListener('DOMContentLoaded', () => {
        const list  = document.getElementById('category-list');
        const url   = '<?= $this->Url->build("/categories/reorder") ?>';
        const token = '<?= $this->request->getAttribute("csrfToken") ?>';

        new Sortable(list, {
            animation: 150,
            onEnd() {
                const order = [...list.querySelectorAll('li')].map(li => li.dataset.id);
                fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-Token': token
                    },
                    body: JSON.stringify({order})
                }).catch(() => alert('Could not save new order.'));
            }
        });
    });
</script>
