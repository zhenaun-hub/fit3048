<?php
declare(strict_types=1);

namespace App\Controller;
use Cake\ORM\TableRegistry;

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
            ->contain(['Recipes'])
            ->where(['archived' => 0]);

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
            $cocktail = $this->Cocktails->get($id);   // no need to contain recipes

            // soft‑delete
            $cocktail->archived = 1;

            if ($this->Cocktails->save($cocktail)) {
                $this->Flash->success(__('The cocktail has been archived. '
                    . 'It will disappear from lists but remain in history.'));
            } else {
                $this->Flash->error(__('The cocktail could not be archived. Please, try again.'));
            }

        } catch (\Exception $e) {
            $this->Flash->error(__('Error occurred: {0}', $e->getMessage()));
        }

        return $this->redirect(['action' => 'index']);
    }

    public function prebatch(int $id = null)
    {
        $cocktail = $this->Cocktails->get($id, ['contain' => ['Recipes' => ['Stocks']]]);

        if (!$this->request->is(['post','put','patch'])) {
            $this->set(compact('cocktail'));
            return;            // or `return null;`  — either is fine
        }

        $pouches = (float)$this->request->getData('pouches');
        if ($pouches <= 0) {
            $this->Flash->error('Please enter a valid number of 1 L pouches (> 0).');
            return $this->redirect(['action' => 'prebatch', $id]);
        }

        /* ---------- 1. derived figures ------------------ */
        $sumIngredientsMl = collection($cocktail->recipes)->sumOf('quantity');
        if ($sumIngredientsMl <= 0) {
            $this->Flash->error('No valid recipe amounts found.');
            return $this->redirect(['action' => 'prebatch', $id]);
        }
        $numCocktails = round(($pouches * 1000) / $sumIngredientsMl, 2); // two‑decimals
        $costEach     = $this->calculateCostEach($cocktail);            // helper below

        /* ---------- 2. check stock ---------------------- */
        foreach ($cocktail->recipes as $recipe) {
            $needMl = $recipe->quantity * $numCocktails;
            if ($recipe->stock->quantity < $needMl) {
                $this->Flash->error('Not enough stock for: ' . $recipe->stock->name);
                return $this->redirect(['action' => 'prebatch', $id]);
            }
        }

        /* ---------- 3. transaction ---------------------- */
        $conn   = $this->Cocktails->getConnection();
        $Reports= TableRegistry::getTableLocator()->get('CocktailReports');

        $conn->begin();
        try {
            // 3a deduct each stock item
            foreach ($cocktail->recipes as $recipe) {
                $needMl = $recipe->quantity * $numCocktails;
                $recipe->stock->quantity = max(0, $recipe->stock->quantity - $needMl);
                $this->Cocktails->Recipes->Stocks->save($recipe->stock, [
                    'userId' => $this->Authentication->getIdentity()?->id,
                    'action' => 'prebatch',
                    'note'   => "Pre‑batch {$cocktail->name}"
                ]);
            }

            // 3b bump cocktail quantity
            $cocktail->quantity += $numCocktails;
            $this->Cocktails->saveOrFail($cocktail);

            // 3c log report
            $Reports->saveOrFail($Reports->newEntity([
                'cocktail_id' => $cocktail->id,
                'action'      => 'prebatch',
                'qty_change'  =>  $numCocktails,
                'cost_each'   =>  $costEach,
                'moved_by'    =>  $this->Authentication->getIdentity()?->id,
                'note'        =>  "{$pouches} × 1 L pouches",
            ]));

            $conn->commit();
            $this->Flash->success("Pre‑batched {$pouches} pouch(es) (~{$numCocktails} cocktails).");
        } catch (\Throwable $e) {
            $conn->rollback();
            $this->Flash->error('Transaction failed: ' . $e->getMessage());
        }

        return $this->redirect(['action' => 'index']);
    }

    public function depletePouches(int $id = null)
    {
        $cocktail = $this->Cocktails->get($id, ['contain' => ['Recipes' => ['Stocks']]]);

        if (!$this->request->is(['post','put','patch'])) {
            $this->set(compact('cocktail'));
            return;            // or `return null;`  — either is fine
        }

        $pouches = (float)$this->request->getData('pouches');
        if ($pouches <= 0) {
            $this->Flash->error('Please enter a valid number of pouches (> 0).');
            return $this->redirect(['action' => 'depletePouches', $id]);
        }

        $sumIngredientsMl = collection($cocktail->recipes)->sumOf('quantity');
        if ($sumIngredientsMl <= 0) {
            $this->Flash->error('No valid recipe quantities found.');
            return $this->redirect(['action' => 'depletePouches', $id]);
        }
        $numCocktails = round(($pouches * 1000) / $sumIngredientsMl, 2);

        if ($cocktail->quantity < $numCocktails) {
            $this->Flash->error("Cannot remove {$numCocktails} cocktails; only {$cocktail->quantity} available.");
            return $this->redirect(['action' => 'depletePouches', $id]);
        }

        $conn    = $this->Cocktails->getConnection();
        $Reports = TableRegistry::getTableLocator()->get('CocktailReports');

        $conn->begin();
        try {
            // reduce cocktail quantity
            $cocktail->quantity -= $numCocktails;
            $this->Cocktails->saveOrFail($cocktail);

            // log depletion
            $Reports->saveOrFail($Reports->newEntity([
                'cocktail_id' => $cocktail->id,
                'action'      => 'pouch_deplete',
                'qty_change'  => -$numCocktails,
                'moved_by'    => $this->Authentication->getIdentity()?->id,
                'note'        => "{$pouches} × 1 L pouches removed",
            ]));

            $conn->commit();
            $this->Flash->success("Removed ~{$numCocktails} cocktails (~{$pouches} pouch(es)).");
        } catch (\Throwable $e) {
            $conn->rollback();
            $this->Flash->error('Transaction failed: ' . $e->getMessage());
        }

        return $this->redirect(['action' => 'index']);
    }

    /* ----------------------------------------------------------------- */
    /* shared helper: cost of ONE finished cocktail at current prices    */
    private function calculateCostEach(\App\Model\Entity\Cocktail $cocktail): float
    {
        $total = 0.0;
        foreach ($cocktail->recipes as $r) {
            // guard: if cost_per_ml is null treat as 0
            $cpm = $r->stock->cost_per_ml ?? 0;
            $total += $r->quantity * $cpm;   // ml * $/ml  = $ per cocktail
        }
        // No /1000 unless your quantities are litres
        return $total;                      // keep full precision
    }
}
