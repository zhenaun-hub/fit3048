<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Cocktails Controller
 *
 * @property \App\Model\Table\CocktailsTable $Cocktails
 */
class CocktailsController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->Cocktails->find();
        $cocktails = $this->paginate($query);

        $this->set(compact('cocktails'));
    }

    /**
     * View method
     *
     * @param string|null $id Cocktail id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $cocktail = $this->Cocktails->get($id, contain: ['Recipes']);
        $this->set(compact('cocktail'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $cocktail = $this->Cocktails->newEmptyEntity();

        if ($this->request->is('post')) {

//            debug('Form submitted');
//            debug($this->request->getData());

            $data = $this->request->getData();
            $cocktail = $this->Cocktails->patchEntity($cocktail, [
                'name' => $data['name'],
                'quantity' => 0,
                'notes' => $data['notes'] ?? null,
            ]);

            if ($this->Cocktails->save($cocktail)) {
                // ✅ Show flash message
                $this->Flash->success(__('Cocktail created. Now add ingredients to the recipe.'));
                return $this->redirect([
                    'controller' => 'Recipes',
                    'action' => 'add',
                    $cocktail->id,
                ]);
            }

            $this->Flash->error(__('Failed to create cocktail.'));
        }

        $this->set(compact('cocktail'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Cocktail id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $cocktail = $this->Cocktails->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $cocktail = $this->Cocktails->patchEntity($cocktail, $this->request->getData());
            if ($this->Cocktails->save($cocktail)) {
                $this->Flash->success(__('The cocktail has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The cocktail could not be saved. Please, try again.'));
        }
        $this->set(compact('cocktail'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Cocktail id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);

        try {
            $cocktail = $this->Cocktails->get($id, ['contain' => ['Recipes']]);

            if ($this->Cocktails->delete($cocktail)) {
                $this->Flash->success(__('The cocktail and its ingredients have been deleted.'));
            } else {
                $this->Flash->error(__('The cocktail could not be deleted. Please, try again.'));
            }

        } catch (\Exception $e) {
            $this->Flash->error(__('Error occurred: ' . $e->getMessage()));
        }

        return $this->redirect(['action' => 'index']);
    }


    public function prebatch($id = null)
    {
        $cocktail = $this->Cocktails->get($id, [
            'contain' => ['Recipes' => ['Stocks']],
        ]);

        if ($this->request->is('post')) {
            $quantity = (int)$this->request->getData('quantity');

            if ($quantity <= 0) {
                $this->Flash->error("Please enter a valid number greater than 0.");
                return $this->redirect(['action' => 'prebatch', $cocktail->id]);
            }

            // Calculate the total cost and check stock availability
            $totalCost = 0;
            $insufficientStocks = [];

            foreach ($cocktail->recipes as $recipe) {
                $requiredQuantity = $recipe->quantity * $quantity;
                $stock = $recipe->stock;

                if ($stock->quantity < $requiredQuantity) {
                    $insufficientStocks[] = $stock->name;
                }

                $totalCost += $stock->cost_per_ml * $requiredQuantity;
            }

            if (!empty($insufficientStocks)) {
                $this->Flash->error(__('Error: Not enough stock for the following ingredients: {0}', implode(', ', $insufficientStocks)));
            } else {
                // Deduct the required stock quantities
                foreach ($cocktail->recipes as $recipe) {
                    $requiredQuantity = $recipe->quantity * $quantity;
                    $stock = $recipe->stock;
                    $stock->quantity -= $requiredQuantity;
                    $this->Cocktails->Recipes->Stocks->save($stock);
                }

                // Increase the cocktail's quantity (SOH)
                $cocktail->quantity += $quantity;
                $this->Cocktails->save($cocktail);

                $this->Flash->success(__('Successfully prebatched {0} units of {1}. Total cost: ${2}', $quantity, $cocktail->name, number_format($totalCost, 2)));
                return $this->redirect(['action' => 'index']);
            }
        }

        $this->set(compact('cocktail'));
    }
}


