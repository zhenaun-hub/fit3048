<div class="container mt-4">
    <main id="main-content" class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
    <h2 class="text-center mb-3">Cocktail List</h2>


    <div class="d-flex justify-content-end mb-3">
        <?= $this->Html->link(
            '<i class="bi bi-plus-circle"></i> Add Cocktail',
            ['action' => 'add'],
            ['class' => 'btn btn-warning', 'escape' => false]
        ) ?>
    </div>

<!--        <div class="card shadow p-4" style="width: 400px; border-radius: 12px;">-->
        <table class="table table-striped table-bordered">
            <thead>
            <tr>
                <th>Cocktail Name</th>
                <th>Serves (Cocktails)</th>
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
                            'View Recipe Info',
                            ['controller' => 'Recipes', 'action' => 'view', $cocktail->id],
                            ['class' => 'btn btn-info btn-sm']
                        ) ?>

                        <?= $this->Html->link(
                            'Prebatch',
                            ['controller' => 'Cocktails', 'action' => 'prebatch', $cocktail->id],
                            ['class' => 'btn btn-primary btn-sm']
                        ) ?>

                        <?= $this->Html->link(
                            'Edit Recipe',
                            ['controller' => 'Recipes', 'action' => 'edit', $cocktail->id],
                            ['class' => 'btn btn-success btn-sm']
                        ) ?>


                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
<!--        </div>-->


        <?= $this->Paginator->numbers() ?>

        <!-- Back Button -->
        <div class="mt-4">
            <?= $this->Html->link('Back to Dashboard', ['controller' => 'Dashboard', 'action' => 'index'], [
                'class' => 'btn btn-light',
                'style' => 'border: 2px solid black; font-weight: bold;'
            ]) ?>
        </div>

    </main>
</div>


