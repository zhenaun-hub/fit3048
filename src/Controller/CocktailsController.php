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
        $query = $this->Cocktails->find()
            ->contain(['Recipes']);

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
            'contain' => ['Recipes' => ['Stocks']]
        ]);

        if ($this->request->is(['patch','post','put'])) {
            $pouches = (float)$this->request->getData('pouches');
            if ($pouches <= 0) {
                $this->Flash->error('Please enter a valid number of pouches (>0).');
                return $this->redirect(['action' => 'prebatch', $id]);
            }

            // sumOfIngredients in ml for 1 cocktail
            $sumOfIngredients = 0;
            foreach ($cocktail->recipes as $recipe) {
                $sumOfIngredients += $recipe->quantity;
            }
            if ($sumOfIngredients <= 0) {
                $this->Flash->error('No valid recipe amounts found.');
                return $this->redirect(['action' => 'prebatch', $id]);
            }

            // Convert pouches => cocktails
            $numCocktails = ($pouches * 1000) / $sumOfIngredients;

            // Check stock availability, deduct, etc.
            $insufficient = [];
            foreach ($cocktail->recipes as $recipe) {
                $needed = $recipe->quantity * $numCocktails;
                if ($recipe->stock->quantity < $needed) {
                    $insufficient[] = $recipe->stock->name;
                }
            }

            if (!empty($insufficient)) {
                $this->Flash->error(__('Not enough stock for: {0}', implode(', ', $insufficient)));
                return $this->redirect(['action' => 'prebatch', $id]);
            }

            // Deduct from stock
            foreach ($cocktail->recipes as $recipe) {
                $needed = $recipe->quantity * $numCocktails;
                $recipe->stock->quantity -= $needed;
                $this->Cocktails->Recipes->Stocks->save(    $recipe->stock,
                    [
                        'userId' => $this->Authentication->getIdentity()?->id,
                        'action' => 'prebatch',
                        'note'   => 'Pre‑batch ' . $cocktail->name
                    ]);
            }



            // Increase the cocktail->quantity
            $cocktail->quantity += (int)round($numCocktails);
            $this->Cocktails->save($cocktail);

            $this->Flash->success(__(
                'Successfully prebatched {0} pouches (~{1} cocktails).',
                $pouches,
                (int)round($numCocktails)
            ));

            return $this->redirect(['action' => 'index']);
        }

        $this->set(compact('cocktail'));
    }

    public function depletePouches($id = null)
    {
        // 1) Load the cocktail and its recipes
        $cocktail = $this->Cocktails->get($id, [
            'contain' => ['Recipes' => ['Stocks']]
        ]);

        if ($this->request->is(['post','put','patch'])) {
            // The user typed how many pouches to remove
            $pouches = (float)$this->request->getData('pouches');
            if ($pouches <= 0) {
                $this->Flash->error(__('Please enter a valid number of pouches > 0.'));
                return $this->redirect(['action' => 'depletePouches', $id]);
            }

            // 2) Sum the recipe ingredients for 1 cocktail
            $sumOfIngredients = 0;
            foreach ($cocktail->recipes as $recipe) {
                $sumOfIngredients += $recipe->quantity; // ml needed for 1 cocktail
            }
            if ($sumOfIngredients <= 0) {
                $this->Flash->error(__('No valid recipe quantities found for this cocktail.'));
                return $this->redirect(['action' => 'depletePouches', $id]);
            }

            // 3) Convert pouches => numberOfCocktails
            $numCocktails = ($pouches * 1000) / $sumOfIngredients;

            // 4) Subtract from the current cocktail->quantity
            if ($cocktail->quantity < $numCocktails) {
                $this->Flash->error(__(
                    'Cannot remove {0} cocktails because only {1} are available.',
                    (int)round($numCocktails),
                    $cocktail->quantity
                ));
                return $this->redirect(['action' => 'depletePouches', $id]);
            }

            $cocktail->quantity -= (int)round($numCocktails);
            if ($cocktail->quantity < 0) {
                $cocktail->quantity = 0; // safety check
            }

            // 5) Save
            if ($this->Cocktails->save($cocktail)) {
                $this->Flash->success(__(
                    'Successfully removed approx. {0} cocktails (~{1} pouches). New total: {2}',
                    (int)round($numCocktails),
                    $pouches,
                    $cocktail->quantity
                ));
                return $this->redirect(['action' => 'index']);
            } else {
                $this->Flash->error(__('Could not deplete cocktails.'));
            }
        }

        $this->set(compact('cocktail'));
    }

}
