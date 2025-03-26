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
    public function view($id = null)
    {
        $recipe = $this->Recipes->get($id, contain: ['Stocks', 'Cocktails']);
        $this->set(compact('recipe'));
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

        if ($this->request->is('post')) {
            $data = $this->request->getData(); // ingredients: [{stock_id, quantity, note}, ...]

            $hasError = false;

            foreach ($data['ingredients'] as $ingredient) {
                $stock = $stocksTable->get($ingredient['stock_id']);
                if ($stock->quantity < $ingredient['quantity']) {
                    $this->Flash->error("Not enough stock for: {$stock->name}");
                    $hasError = true;
                }
            }

            if (!$hasError) {
                foreach ($this->request->getData('ingredients') as $ingredient) {
                    if (!isset($ingredient['selected'])) {
                        continue; // Skip if not checked
                    }

                    $stockId = (int)$ingredient['stock_id'];
                    $requiredQty = (int)$ingredient['quantity'];

                    $stock = $stocksTable->get($stockId);

                    if ($stock->quantity < $requiredQty) {
                        $this->Flash->error("Not enough quantity for {$stock->name}");
                        return;
                    }

                    $recipe = $recipesTable->newEmptyEntity();
                    $recipe->stock_id = $stockId;
                    $recipe->cocktail_id = $cocktail->id;
                    $recipe->quantity = $requiredQty;
                    $recipe->note = $ingredient['note'] ?? null;
                    $recipesTable->save($recipe);

                    // Update stock quantity
                    $stock->quantity -= $requiredQty;
                    $stocksTable->save($stock);
                }

                $this->Flash->success('Ingredients added!');
                return $this->redirect(['controller' => 'Cocktails', 'action' => 'index']);
            }
        }

        $this->set(compact('cocktail', 'stocks'));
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

        if ($this->request->is(['post', 'put'])) {
            foreach ($this->request->getData('ingredients') as $item) {
                $recipe = $recipesTable->get($item['id']);
                $stock = $stocksTable->get($recipe->stock_id);

                // Optional: adjust stock quantity (restock before subtracting new quantity)
                $stock->quantity += $recipe->quantity; // rollback previous
                if ($stock->quantity < $item['quantity']) {
                    $this->Flash->error("Not enough quantity for {$stock->name}");
                    return;
                }

                $recipe->quantity = $item['quantity'];
                $recipe->note = $item['note'];

                if (!$recipesTable->save($recipe)) {
                    $this->Flash->error("Failed to save ingredient for {$stock->name}");
                    return;
                }

                $stock->quantity -= $recipe->quantity;
                $stocksTable->save($stock);
            }

            $this->Flash->success(__('Ingredients updated.'));
            return $this->redirect(['controller' => 'Cocktails', 'action' => 'index']);
        }

        $this->set(compact('cocktail', 'existingRecipes'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Recipe id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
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
