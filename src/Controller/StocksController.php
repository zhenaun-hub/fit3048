<?php
declare(strict_types=1);

namespace App\Controller;

use Cake\Http\Exception\NotFoundException;

/**
 * Stocks Controller
 *
 * @property \App\Model\Table\StocksTable $Stocks
 */
class StocksController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index($categoryId = null)
    {
        if (!$categoryId || !is_numeric($categoryId)) {
            throw new NotFoundException(__('Invalid Category ID'));
        }

        // Find the category based on the category_id
        $category = $this->Stocks->Categories->get($categoryId);

        // Fix the ambiguous 'name' by specifying table name
        $query = $this->Stocks->find()
            ->where(['category_id' => $categoryId])
            ->contain(['Categories']);

        // ✅ Sorting Options
        $sort = $this->request->getQuery('sort');

        switch ($sort) {
            case 'name_asc':
                $query->order(['Stocks.name' => 'ASC']);
                break;
            case 'name_desc':
                $query->order(['Stocks.name' => 'DESC']);
                break;
            case 'cost_desc':
                $query->order(['Stocks.cost' => 'DESC']);
                break;
            case 'cost_asc':
                $query->order(['Stocks.cost' => 'ASC']);
                break;
            case 'size_desc':
                $query->order(['Stocks.size' => 'DESC']);
                break;
            case 'size_asc':
                $query->order(['Stocks.size' => 'ASC']);
                break;
            case 'quantity_desc':
                $query->order(['Stocks.quantity' => 'DESC']);
                break;
            case 'quantity_asc':
                $query->order(['Stocks.quantity' => 'ASC']);
                break;
            default:
                $query->order(['Stocks.name' => 'ASC']);
                break;
        }


        $stocks = $this->paginate($query);

        $this->set(compact('stocks', 'category'));
    }

    /**
     * View method
     *
     * @param string|null $id Stock id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view(?string $id = null)
    {
        $stock = $this->Stocks->get($id, contain: ['Categories', 'Recipes']);
        $this->set(compact('stock'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $stock = $this->Stocks->newEmptyEntity();
        if ($this->request->is('post')) {
            $stock = $this->Stocks->patchEntity($stock, $this->request->getData());
            if ($this->Stocks->save($stock)) {
                $this->Flash->success(__('The stock has been saved.'));

                return $this->redirect(['action' => 'index', $stock->category_id]);
            }
            $this->Flash->error(__('The stock could not be saved. Please, try again.'));
        }
        $categories = $this->Stocks->Categories->find('list', limit: 200)->all();
        $this->set(compact('stock', 'categories'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Stock id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit(?string $id = null)
    {
        $stock = $this->Stocks->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $stock = $this->Stocks->patchEntity($stock, $this->request->getData());
            if ($this->Stocks->save($stock)) {
                $this->Flash->success(__('The stock has been saved.'));

                return $this->redirect(['action' => 'index', $stock->category_id]);
            }
            $this->Flash->error(__('The stock could not be saved. Please, try again.'));
        }
        $categories = $this->Stocks->Categories->find('list', limit: 200)->all();
        $this->set(compact('stock', 'categories'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Stock id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete(?string $id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $stock = $this->Stocks->get($id);
        if ($this->Stocks->delete($stock)) {
            $this->Flash->success(__('The stock has been deleted.'));
        } else {
            $this->Flash->error(__('The stock could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }

    // ✅ Increase quantity by 1

    public function increaseQuantity($id = null)
    {
        $stock = $this->Stocks->get($id);

        // Increase quantity by 1
        $stock->quantity += 1;

        if ($this->Stocks->save($stock)) {
            $this->Flash->success(__('The stock quantity has been increased.'));
        } else {
            $this->Flash->error(__('Failed to increase the stock quantity. Please try again.'));
        }

        // ✅ Redirect to the referring page (current page)
        return $this->redirect($this->referer());
    }

    // ✅ Decrease quantity by 1 (but cannot go below zero)
    public function decreaseQuantity($id = null)
    {
        $stock = $this->Stocks->get($id);

        if ($stock->quantity > 0) {
            // Decrease quantity by 1
            $stock->quantity -= 1;

            if ($this->Stocks->save($stock)) {
                $this->Flash->success(__('The stock quantity has been decreased.'));
            } else {
                $this->Flash->error(__('Failed to decrease the stock quantity. Please try again.'));
            }
        } else {
            $this->Flash->error(__('Stock quantity cannot be less than 0.'));
        }

        // ✅ Redirect to the referring page (current page)
        return $this->redirect($this->referer());
    }
}
