<div class="container mt-4">
    <main id="main-content" class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <h2 class="mb-3">Cocktail List</h2>

    <div class="mb-3">
        <?= $this->Html->link(
            '<i class="bi bi-plus-circle"></i> Add Cocktail',
            ['action' => 'add'],
            ['class' => 'btn btn-success', 'escape' => false]
        ) ?>
    </div>

        <table class="table table-striped table-bordered">
            <thead>
            <tr>
                <th>Cocktail Name</th>
                <th>SOH</th>
                <th>Actions</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($cocktails as $cocktail): ?>
                <tr>
                    <td><?= h($cocktail->name) ?></td>
                    <td><?= h($cocktail->quantity) ?></td> <!-- SOH shown here -->
                    <td class="d-flex gap-2">

                        <?= $this->Html->link(
                            'Prebatch',
                            ['controller' => 'Cocktails', 'action' => 'prebatch', $cocktail->id],
                            ['class' => 'btn btn-warning btn-sm']
                        ) ?>

                        <?= $this->Html->link(
                            'Edit Recipe',
                            ['controller' => 'Recipes', 'action' => 'edit', $cocktail->id],
                            ['class' => 'btn btn-primary btn-sm']
                        ) ?>


                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>


        <?= $this->Paginator->numbers() ?>
    </main>
</div>


