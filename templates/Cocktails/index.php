<?= $this->Html->css('cocktails') ?>

<div class="container mt-4">
    <main id="main-content" class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
        <div class="text-center my-4">
            <h2 class="fw-bold">Cocktail List</h2>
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

        <!-- Add Cocktail Button -->
        <div class="d-flex justify-content-end flex-wrap gap-2 mb-3">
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
                <th>Serving Size</th>
                <th>Serves (Cocktails)</th>
                <th>Pouches (Liters)</th> <!-- NEW COLUMN -->
                <th>Actions</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($cocktails as $cocktail): ?>
                <tr>
                    <td><?= h($cocktail->name) ?></td>
                    <td>
                        <?= $this->Number->format($cocktail->serving_size, ['places' => 2]) ?> ml
                    </td>
                    <td><?= h($cocktail->quantity) ?></td> <!-- SOH shown here -->
                    <td>
                        <?php
                        // sumOfIngredients in ml for 1 cocktail
                        $sumOfIngredients = 0;
                        if (!empty($cocktail->recipes)) {
                            foreach ($cocktail->recipes as $recipe) {
                                $sumOfIngredients += $recipe->quantity; // ml needed for 1 cocktail
                            }
                        }

                        // pouches = (cocktail->quantity * sumOfIngredients) / 1000
                        $pouches = 0;
                        if ($sumOfIngredients > 0) {
                            $pouches = ($cocktail->quantity * $sumOfIngredients) / 1000.0;
                        }

                        echo number_format($pouches, 2); // display with 2 decimals
                        ?>
                    </td>
                    <td class="d-flex gap-2">

                        <?= $this->Html->link(
                            'View Recipe Info',
                            ['controller' => 'Recipes', 'action' => 'view', $cocktail->id],
                            ['class' => 'btn btn-primary btn-sm',
                                'style' => ' border: 2px solid black;font-weight: bold;'

                            ]
                        ) ?>

                        <?= $this->Html->link(
                            'Prebatch',
                            ['controller' => 'Cocktails', 'action' => 'prebatch', $cocktail->id],
                            ['class' => 'btn btn-info btn-sm',
                             'style' => 'color: white; border: 2px solid black; font-weight: bold'
                            ]
                        ) ?>
                        <?= $this->Html->link(
                            'Deplete',
                            ['controller' => 'Cocktails', 'action' => 'depletePouches', $cocktail->id],
                            ['class' => 'btn btn-danger btn-sm',
                                'style' => 'color: white; border: 2px solid black;font-weight: bold'
                                ]
                        ) ?>

                        <?= $this->Html->link(
                            'Edit Recipe',
                            ['controller' => 'Recipes', 'action' => 'edit', $cocktail->id],
                            ['class' => 'btn btn-success btn-sm',
                             'style' => 'color: white; border: 2px solid black;font-weight: bold'
                            ]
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


