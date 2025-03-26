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
        $cocktail = $this->Cocktails->get($id);
        if ($this->Cocktails->delete($cocktail)) {
            $this->Flash->success(__('The cocktail has been deleted.'));
        } else {
            $this->Flash->error(__('The cocktail could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
