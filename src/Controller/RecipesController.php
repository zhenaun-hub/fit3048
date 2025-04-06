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

        $cocktail = $cocktailsTable->get($cocktailId);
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
        $stocks = $stocksTable->find('all')->toArray();
        $estimatedCost = 0;

        if ($this->request->is('post')) {
            $data = $this->request->getData();

            // 1) If user uploaded an image
            /** @var \Psr\Http\Message\UploadedFileInterface $uploadedFile */
            $uploadedFile = $data['cocktail_image'] ?? null;
            if ($uploadedFile && $uploadedFile->getError() === UPLOAD_ERR_OK) {
                $originalName = $uploadedFile->getClientFilename();
                $ext = pathinfo($originalName, PATHINFO_EXTENSION);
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

            $this->Flash->success('Recipe (formula) saved!');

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
        $existingRecipes = $recipesTable->find()->where(['cocktail_id' => $cocktailId])->contain(['Stocks'])->all();

        $estimatedCost = 0;
        foreach ($existingRecipes as $recipe) {
            $estimatedCost += $recipe->quantity * $recipe->stock->cost_per_ml;
        }

        if ($this->request->is(['post', 'put'])) {
            $data = $this->request->getData();
            /** @var \Psr\Http\Message\UploadedFileInterface $uploadedFile */
            $uploadedFile = $data['cocktail_image'] ?? null;
            if ($uploadedFile && $uploadedFile->getError() === UPLOAD_ERR_OK) {
                $originalName = $uploadedFile->getClientFilename();
                $ext = pathinfo($originalName, PATHINFO_EXTENSION);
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
            $cocktailsTable->save($cocktail);
            foreach ($this->request->getData('ingredients') as $item) {
                // Use composite key to fetch recipe
                if (empty($item['stock_id']) || empty($item['cocktail_id'])) {
                    continue;
                }

                $recipe = $recipesTable->get([
                    'stock_id' => $item['stock_id'],
                    'cocktail_id' => $item['cocktail_id'],
                ]);

                // No more stock quantity rollback needed since we're not adjusting inventory in edit
                $recipe->quantity = $item['quantity'];

                if (!$recipesTable->save($recipe)) {
                    $this->Flash->error('Failed to update ingredient: ' . $item['stock_id']);

                    return;
                }
            }

            $this->Flash->success(__('Ingredients updated.'));

            return $this->redirect(['controller' => 'Cocktails', 'action' => 'index']);
        }

        $this->set(compact('cocktail', 'existingRecipes', 'estimatedCost'));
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
}
