<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * Categories Controller
 *
 * @property \App\Model\Table\CategoriesTable $Categories
 */
class CategoriesController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        // Get search input from query parameters
        $search = $this->request->getQuery('search');

        $query = $this->Categories->find()
            ->where(['Categories.archived' => 0])
            ->orderAsc('sort_order');

        // ✅ Filter categories by partial match using LIKE
        if ($search) {
            $query->where([
                'LOWER(name) LIKE' => '%' . strtolower($search) . '%'
            ]);
        }

        // ✅ Use pagination
        $categories = $this->paginate($query);

        // ✅ Send data to view
        $this->set(compact('categories'));
    }


    /**
     * View method
     *
     * @param string|null $id Category id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $category = $this->Categories->get($id, contain: ['Stocks']);
        $this->set(compact('category'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $category = $this->Categories->newEmptyEntity();
        if ($this->request->is('post')) {
            $category = $this->Categories->patchEntity($category, $this->request->getData());
            if ($this->Categories->save($category)) {
                $this->Flash->success(__('The category is added'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The category could not be saved.This category name may be already in use.'));
        }
        $this->set(compact('category'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Category id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $category = $this->Categories->get($id);

        if ($this->request->is(['patch', 'post', 'put'])) {
            $category = $this->Categories->patchEntity($category, $this->request->getData());
            if ($this->Categories->save($category)) {
                $this->Flash->success(__('The category name has been updated.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The category could not be updated. Please try again.'));
        }

        $this->set(compact('category'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Category id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);

        $category = $this->Categories->get($id);

        // soft‑delete: mark as archived
        $category->archived = 1;

        if ($this->Categories->save($category)) {
            $this->Flash->success(__('The category has been deleted. '
                . 'It will disappear from lists but can be restored later.'));
        } else {
            $this->Flash->error(__('The category could not be deleted. Please try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }

    public function reorder()
    {
        $this->request->allowMethod(['post']);     // ② only POST

        $order = $this->request->getData('order'); // ['5','2','7', ...]

        if (!is_array($order)) {
            return $this->response->withStatus(400);
        }

        foreach ($order as $pos => $catId) {
            $this->Categories->updateAll(
                ['sort_order' => $pos + 1],
                ['id' => (int)$catId]
            );
        }
        return $this->response->withStatus(204);   // success, no content
    }


    public function archived()
    {
        $query = $this->Categories->find()
            ->where(['archived' => 1])
            ->orderAsc('sort_order');

        $categories = $this->paginate($query);

        $this->set(compact('categories'));
    }

    public function restore($id = null)
    {
        $this->request->allowMethod(['post', 'put']);

        $category = $this->Categories->get($id);
        $category->archived = 0;

        if ($this->Categories->save($category)) {
            $this->Flash->success(__('The category has been restored.'));
        } else {
            $this->Flash->error(__('The category could not be restored. Please try again.'));
        }

        return $this->redirect(['action' => 'archived']);
    }




}
