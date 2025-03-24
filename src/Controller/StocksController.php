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
            $data = $this->request->getData();

            // 1) Convert user’s 'quantity_bottles' => total ml
            if (
                isset($data['quantity_bottles']) &&
                isset($data['size']) &&
                (float)$data['size'] > 0
            ) {
                $bottles = (float)$data['quantity_bottles'];
                $size = (float)$data['size']; // ml per bottle
                $data['quantity'] = (int)round($bottles * $size);
            }

            // 2) cost_per_ml = cost / size
            if (
                isset($data['cost']) &&
                isset($data['size']) &&
                (float)$data['size'] > 0
            ) {
                $data['cost_per_ml'] = (float)$data['cost'] / (float)$data['size'];
            }

            // Patch & save
            $stock = $this->Stocks->patchEntity($stock, $data);
            if ($this->Stocks->save($stock)) {
                $this->Flash->success(__('Stock has been saved.'));

                return $this->redirect(['action' => 'index', $stock->category_id]);
            }
            $this->Flash->error(__('The stock could not be saved. Please try again.'));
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
    public function edit($id = null)
    {
        // 1) Fetch the record from DB
        $stock = $this->Stocks->get($id);

        // 2) If form is submitted...
        if ($this->request->is(['patch', 'post', 'put'])) {
            $data = $this->request->getData();

            // Convert 'quantity_bottles' -> total ml
            if (
                isset($data['quantity_bottles']) &&
                isset($data['size']) &&
                (float)$data['size'] > 0
            ) {
                $bottles = (float)$data['quantity_bottles'];
                $size = (float)$data['size'];
                $data['quantity'] = (int)round($bottles * $size);
            }

            // Convert cost -> cost_per_ml
            if (
                isset($data['cost']) &&
                isset($data['size']) &&
                (float)$data['size'] > 0
            ) {
                $data['cost_per_ml'] = (float)$data['cost'] / (float)$data['size'];
            }

            // Patch & save
            $stock = $this->Stocks->patchEntity($stock, $data);
            if ($this->Stocks->save($stock)) {
                $this->Flash->success(__('The stock has been updated.'));

                return $this->redirect(['action' => 'index', $stock->category_id]);
            }
            $this->Flash->error(__('Could not update stock. Please try again.'));
        } else {
            // 3) On GET: pre-fill form fields so user sees the current values
            // quantity_bottles = quantity / size
            if (!empty($stock->size) && (float)$stock->size > 0) {
                $stock->quantity_bottles = $stock->quantity / $stock->size;
            } else {
                $stock->quantity_bottles = 0;
            }

            // cost = cost_per_ml * size
            if (!empty($stock->cost_per_ml) && (float)$stock->size > 0) {
                $stock->cost = $stock->cost_per_ml * $stock->size;
            } else {
                $stock->cost = 0;
            }
        }

        // 4) Provide categories for a dropdown, if needed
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

        return $this->redirect(['action' => 'index', $stock->category_id]);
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
