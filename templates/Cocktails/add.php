    <div class="container mt-5">
        <main id="main-content" class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h2 class="mb-4">Add New Cocktail</h2>

                        <?= $this->Form->create($cocktail) ?>
                        <div class="mb-3">
                            <?= $this->Form->control('name', [
                                'label' => 'Cocktail Name',
                                'class' => 'form-control',
                                'required' => true,
                            ]) ?>
                        </div>

                        <div class="d-flex flex-column flex-md-row justify-content-between gap-2 mt-3">
                            <?= $this->Form->button('Create & Add Ingredients', [
                                'class' => 'btn btn-primary',
                                'onclick' => 'this.disabled=true; this.form.submit();',
                                'escape' => false,
                            ]) ?>

                            <?= $this->Html->link(
                                '<i class="bi bi-arrow-left"></i> Back to Cocktail List',
                                ['action' => 'index'],
                                ['class' => 'btn btn-secondary', 'escape' => false],
                            ) ?>
                        </div>
                        <?= $this->Form->end() ?>
                    </div>
                </div>
            </div>
        </div>
        </main>
    </div>



