<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\ORM\TableRegistry;

/**
 * Recipes Controller
 *
 * @property \App\Model\Table\RecipesTable $Recipes
 */
class RecipesController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->Recipes->find()
            ->contain(['Stocks', 'Cocktails']);
        $recipes = $this->paginate($query);

        $this->set(compact('recipes'));
    }

    /**
     * View method
     *
     * @param string|null $id Recipe id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($cocktailId)
    {
        $recipesTable = $this->fetchTable('Recipes');
        $cocktailsTable = $this->fetchTable('Cocktails');

//        $cocktail = $cocktailsTable->get($cocktailId);
        $cocktail = $cocktailsTable->get($cocktailId, [
            'contain' => ['Recipes']
        ]);
        $recipes = $recipesTable->find()
            ->where(['cocktail_id' => $cocktailId])
            ->contain(['Stocks'])
            ->all();

        $estimatedCost = 0;
        foreach ($recipes as $recipe) {
            $estimatedCost += $recipe->quantity * $recipe->stock->cost_per_ml;
        }

        $this->set(compact('cocktail', 'recipes', 'estimatedCost'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add($cocktailId)
    {
        $recipesTable = $this->Recipes;
        $stocksTable = TableRegistry::getTableLocator()->get('Stocks');
        $cocktailsTable = TableRegistry::getTableLocator()->get('Cocktails');

        $cocktail = $cocktailsTable->get($cocktailId);
        $stocks = $stocksTable->find()
            ->where(['archived' => 0])
            ->orderAsc('name')
            ->toArray();
        $estimatedCost = 0;

        if ($this->request->is('post')) {
            $data = $this->request->getData();

            // 1) If user uploaded an image
            /** @var \Psr\Http\Message\UploadedFileInterface $uploadedFile */
            $uploadedFile = $data['cocktail_image'] ?? null;
            if ($uploadedFile && $uploadedFile->getError() === UPLOAD_ERR_OK) {
                $originalName = $uploadedFile->getClientFilename();
                $ext = pathinfo($originalName, PATHINFO_EXTENSION);

                $mimeType = $uploadedFile->getClientMediaType();
                $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];
                $allowedMimeTypes = ['image/jpeg', 'image/png', 'image/gif'];

                if (!in_array($ext, $allowedExtensions) || !in_array($mimeType, $allowedMimeTypes)) {
                    $this->Flash->error(__('Invalid image format. Only JPG, PNG, and GIF files are allowed.'));
                    return $this->redirect($this->request->getRequestTarget());
                }

                $filename = uniqid('cocktail_') . '.' . $ext;

                $dir = WWW_ROOT . 'img' . DS . 'cocktails';
                if (!file_exists($dir)) {
                    mkdir($dir, 0775, true);
                }

                $targetPath = $dir . DS . $filename;
                $uploadedFile->moveTo($targetPath);

                $cocktail->image = $filename;
                $cocktailsTable->save($cocktail);
            }
            $cocktail->notes = $data['cocktail_notes'] ?? '';
            // Attempt to save
            $cocktailsTable->save($cocktail);
            foreach ($this->request->getData('ingredients') as $ingredient) {
                if (!isset($ingredient['selected'])) {
                    continue;
                }


                $stock = $stocksTable->get($ingredient['stock_id']);
                $qty = (float)$ingredient['quantity'];
                $estimatedCost += $stock->cost_per_ml * $qty;

                $recipe = $recipesTable->newEmptyEntity();
                $recipe->stock_id = $ingredient['stock_id'];
                $recipe->cocktail_id = $cocktail->id;
                $recipe->quantity = $qty;

                $recipesTable->save($recipe);
            }

            $this->Flash->success('Cocktail Recipe (formula) saved!');

            return $this->redirect(['controller' => 'Cocktails', 'action' => 'index']);
        }

        $this->set(compact('cocktail', 'stocks', 'estimatedCost'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Recipe id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($cocktailId)
    {
        $cocktailsTable = $this->fetchTable('Cocktails');
        $recipesTable = $this->fetchTable('Recipes');
        $stocksTable = $this->fetchTable('Stocks');

        $cocktail = $cocktailsTable->get($cocktailId, ['contain' => ['Recipes']]);
        $existingRecipes = $recipesTable->find()
            ->where(['cocktail_id' => $cocktailId])
            ->contain(['Stocks'])
            ->all();
        $stocks = $stocksTable->find()
            ->where(['archived' => 0])
            ->orderAsc('name')
            ->toArray();

        $estimatedCost = 0;
        foreach ($existingRecipes as $recipe) {
            $estimatedCost += $recipe->quantity * $recipe->stock->cost_per_ml;
        }

        if ($this->request->is(['post', 'put'])) {
            $data = $this->request->getData();

            // Handle uploaded image
            /** @var \Psr\Http\Message\UploadedFileInterface $uploadedFile */
            $uploadedFile = $data['cocktail_image'] ?? null;
            if ($uploadedFile && $uploadedFile->getError() === UPLOAD_ERR_OK) {
                $originalName = $uploadedFile->getClientFilename();
                $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
                $mimeType = $uploadedFile->getClientMediaType();

                $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];
                $allowedMimeTypes = ['image/jpeg', 'image/png', 'image/gif'];

                if (!in_array($ext, $allowedExtensions) || !in_array($mimeType, $allowedMimeTypes)) {
                    $this->Flash->error(__('Invalid image format. Only JPG, PNG, and GIF files are allowed.'));
                    return $this->redirect($this->request->getRequestTarget());
                }

                $filename = uniqid('cocktail_') . '.' . $ext;
                $dir = WWW_ROOT . 'img' . DS . 'cocktails';
                if (!file_exists($dir)) {
                    mkdir($dir, 0775, true);
                }

                $targetPath = $dir . DS . $filename;
                $uploadedFile->moveTo($targetPath);

                $cocktail->image = $filename;
                $cocktailsTable->save($cocktail);
            }

            // Save notes
            $cocktail->notes = $data['cocktail_notes'] ?? '';
            $cocktailsTable->save($cocktail);

            $hasError = false;

            // Map existing recipes by stock_id
            $existingMap = [];
            foreach ($existingRecipes as $r) {
                $existingMap[$r->stock_id] = $r;
            }

            $submittedIngredients = $data['ingredients'] ?? [];

            foreach ($submittedIngredients as $item) {
                $stockId = (int)$item['stock_id'];
                $cocktailId = (int)$item['cocktail_id'];
                $isSelected = isset($item['selected']);
                $qty = isset($item['quantity']) && is_numeric($item['quantity']) ? (float)$item['quantity'] : null;

                if ($isSelected) {
                    if ($qty === null) {
                        continue;
                    }

                    $recipe = $recipesTable->find()
                        ->where(['stock_id' => $stockId, 'cocktail_id' => $cocktailId])
                        ->first();

                    if (!$recipe) {
                        $recipe = $recipesTable->newEmptyEntity();
                        $recipe->stock_id = $stockId;
                        $recipe->cocktail_id = $cocktailId;
                    }

                    $patched = $recipesTable->patchEntity($recipe, ['quantity' => $qty]);

                    if ($patched->getErrors()) {
                        $this->Flash->error("Failed to save/update ingredient: Quantity must be 0 or greater.");
                        $hasError = true;
                    } elseif (!$recipesTable->save($patched)) {
                        $this->Flash->error("Failed to save/update ingredient.");
                        $hasError = true;
                    }
                } else {
                    if (isset($existingMap[$stockId])) {
                        $recipesTable->delete($existingMap[$stockId]);
                    }
                }
            }

            if (!$hasError) {
                $this->Flash->success(__('Ingredients updated.'));
                return $this->redirect(['controller' => 'Recipes', 'action' => 'view', $cocktail->id]);
            }

            // 🔄 Re-fetch to show correct form after error
            $existingRecipes = $recipesTable->find()
                ->where(['cocktail_id' => $cocktailId])
                ->contain(['Stocks'])
                ->all();
            $stocks = $stocksTable->find()->toArray();
            $estimatedCost = 0;
            foreach ($existingRecipes as $recipe) {
                $estimatedCost += $recipe->quantity * $recipe->stock->cost_per_ml;
            }
        }

        $this->set(compact('cocktail', 'existingRecipes', 'estimatedCost', 'stocks'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Recipe id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete(?string $id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $recipe = $this->Recipes->get($id);
        if ($this->Recipes->delete($recipe)) {
            $this->Flash->success(__('The recipe has been deleted.'));
        } else {
            $this->Flash->error(__('The recipe could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }

    public function prebatch($id = null)
    {
        // 1) Load the cocktail + its recipes + stock info
        $cocktail = $this->Cocktails->get($id, [
            'contain' => ['Recipes' => ['Stocks']]
        ]);

        if ($this->request->is('post')) {
            // The user typed how many pouches
            $pouches = (float)$this->request->getData('pouches');

            if ($pouches <= 0) {
                $this->Flash->error(__('Please enter a valid number of pouches (>=1).'));
                return $this->redirect(['action' => 'prebatch', $cocktail->id]);
            }

            // 2) Sum of recipe ingredients in ml (for 1 cocktail)
            $sumOfIngredients = 0;
            foreach ($cocktail->recipes as $recipe) {
                $sumOfIngredients += $recipe->quantity; // ml needed for 1 cocktail from that stock
            }

            // 3) Convert pouches -> number_of_cocktails
            // 1 pouch = 1000 ml, so total ml = pouches * 1000
            // cocktails = total_ml / sumOfIngredients
            $numCocktails = ($pouches * 1000) / $sumOfIngredients;
            // This can be float or integer. Decide if you want to round or floor.

            // 4) Check if there is enough stock for each ingredient
            $insufficientStocks = [];
            foreach ($cocktail->recipes as $recipe) {
                $required = $recipe->quantity * $numCocktails; // ml needed
                $stock = $recipe->stock;

                if ($stock->quantity < $required) {
                    $insufficientStocks[] = $stock->name;
                }
            }

            if (!empty($insufficientStocks)) {
                $this->Flash->error(__('Not enough stock for: {0}', implode(', ', $insufficientStocks)));
                return $this->redirect(['action' => 'prebatch', $cocktail->id]);
            }

            // 5) Deduct from stock
            foreach ($cocktail->recipes as $recipe) {
                $required = $recipe->quantity * $numCocktails;
                $stock = $recipe->stock;
                $stock->quantity -= $required;
                $this->Cocktails->Recipes->Stocks->save($stock);
            }

            // 6) Increase the cocktail->quantity (the total # of cocktails prebatched)
            // If your cocktails table expects an integer, consider rounding
            $cocktail->quantity += (int) round($numCocktails);
            $this->Cocktails->save($cocktail);

            $this->Flash->success(__(
                'Successfully prebatched {0} pouches ({1} liters) => ~{2} cocktails.',
                $pouches,
                $pouches,
                round($numCocktails)
            ));
            return $this->redirect(['action' => 'index']);
        }

        $this->set(compact('cocktail'));
    }
}
