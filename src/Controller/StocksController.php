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
            ->where(['category_id' => $categoryId, 'Stocks.archived' => 0])
            ->contain(['Categories']);

        // Search by keyword in name or selection
        $search = $this->request->getQuery('search');
        if (!empty($search)) {
            $query->where([
                'OR' => [
                    'Stocks.name LIKE' => "%$search%",
                    'Stocks.selection LIKE' => "%$search%",
                ]
            ]);
        }

        // Filter by selection dropdown
        $filterSelection = $this->request->getQuery('selection');
        if (!empty($filterSelection) && $filterSelection !== 'All') {
            $query->where(['Stocks.selection' => $filterSelection]);
        }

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

        // Get all selection values for filter dropdown
        $allSelections = $this->Stocks->find()
            ->select(['selection'])
            ->distinct(['selection'])
            ->where(['category_id' => $categoryId])
            ->order(['selection' => 'ASC'])
            ->all()
            ->extract('selection')
            ->toArray();

        $this->set(compact('stocks', 'category', 'search', 'filterSelection', 'sort', 'allSelections'));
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
    public function add($categoryId = null)
    {
        // Validate category_id
        if (!$categoryId || !is_numeric($categoryId)) {
            throw new NotFoundException(__('Invalid Category ID'));
        }

        // Find the category based on category_id
        $category = $this->Stocks->Categories->get($categoryId);

        $stock = $this->Stocks->newEntity(['parlevel' => 0]);
        $stock->category_id = $categoryId; // Pre-fill category_id

        if ($this->request->is('post')) {
            $data = $this->request->getData();

            // Convert user’s 'quantity_bottles' => total ml
            if (
                isset($data['quantity_bottles']) &&
                isset($data['size']) &&
                (float)$data['size'] > 0
            ) {
                $bottles = (float)$data['quantity_bottles'];
                $size = (float)$data['size']; // ml per bottle
                $data['quantity'] = (float)($bottles * $size);
            }

            // cost_per_ml = cost / size
            if (
                isset($data['cost']) &&
                isset($data['size']) &&
                (float)$data['size'] > 0
            ) {
                $data['cost_per_ml'] = (float)$data['cost'] / (float)$data['size'];
            }

            // Normalize selection (case-insensitive, trim, capitalize)
            if (isset($data['selection'])) {
                $normalized = ucfirst(strtolower(trim($data['selection'])));
                $existing = $this->Stocks->find()
                    ->select(['selection'])
                    ->where(['category_id' => $categoryId])
                    ->all()
                    ->extract(function ($row) {
                        return strtolower(trim($row->selection));
                    })
                    ->toArray();

                if (in_array(strtolower($normalized), $existing)) {
                    // Reuse the existing exact casing from the database
                    $match = $this->Stocks->find()
                        ->select(['selection'])
                        ->where([
                            'LOWER(selection) =' => strtolower($normalized),
                            'category_id' => $categoryId
                        ])
                        ->first();
                    $data['selection'] = $match->selection;
                } else {
                    $data['selection'] = $normalized;
                }
            }


            // Pre-fill category_id
            $data['category_id'] = $categoryId;

            $gstMode = $data['gst_mode'] ?? 'incl';
            unset($data['gst_mode']);                // not a DB column

            if ($gstMode === 'excl' && isset($data['cost'])) {
                $data['cost'] = round((float)$data['cost'] * 1.1, 2);   // make it GST‑incl
            }

            // Save Stock
            $stock = $this->Stocks->patchEntity($stock, $data);
            if ($this->Stocks->save($stock)) {
                $this->Flash->success(__('Stock has been saved.'));

                // Redirect to index with category_id
                return $this->redirect(['action' => 'index', $stock->category_id]);
            }
            $this->Flash->error(__('The stock could not be saved. Please try again.'));
        }

        $categories = $this->Stocks->Categories->find('list', limit: 200)->all();

        // Pass distinct selection list to the view
        $allSelections = $this->Stocks->find()
            ->select(['selection'])
            ->where(['category_id' => $categoryId])
            ->distinct()
            ->orderAsc('selection')
            ->all()
            ->extract('selection')
            ->toArray();


        // Pass category_id to view
        $this->set(compact('stock', 'categories', 'categoryId', 'allSelections'));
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

            // Determine which selection input to use
            if ($data['selection_mode'] === 'existing') {
                $data['selection'] = $data['selection_existing'] ?? $stock->selection;
            }

            // Normalize the selection
            if (isset($data['selection'])) {
                $normalized = ucfirst(strtolower(trim($data['selection'])));
                $existing = $this->Stocks->find()
                    ->select(['selection'])
                    ->where(['category_id' => $stock->category_id])
                    ->all()
                    ->extract(function ($row) {
                        return strtolower(trim($row->selection));
                    })
                    ->toArray();

                if (in_array(strtolower($normalized), $existing)) {
                    $match = $this->Stocks->find()
                        ->select(['selection'])
                        ->where([
                            'LOWER(selection) =' => strtolower($normalized),
                            'category_id' => $stock->category_id
                        ])
                        ->first();
                    $data['selection'] = $match->selection;
                } else {
                    $data['selection'] = $normalized;
                }
            }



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

            $gstMode = $data['gst_mode'] ?? 'incl';
            unset($data['gst_mode']);                // not a DB column

            if ($gstMode === 'excl' && isset($data['cost'])) {
                $data['cost'] = round((float)$data['cost'] * 1.1, 2);   // make it GST‑incl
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

        // Fetch allSelections
        $allSelections = $this->Stocks->find()
            ->select(['selection'])
            ->where(['category_id' => $stock->category_id])
            ->distinct()
            ->orderAsc('selection')
            ->all()
            ->extract('selection')
            ->toArray();


        $this->set(compact('stock', 'categories', 'allSelections'));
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

        // Soft‑delete: mark as archived
        $stock->archived = 1;

        if ($this->Stocks->save($stock)) {
            $this->Flash->success(__('The stock has been deleted.'));
        } else {
            $this->Flash->error(__('The stock could not be deleted. Please try again.'));
        }

        return $this->redirect(['action' => 'index', $stock->category_id]);
    }

    public function addBottles($id = null)
    {
        // 1) Fetch the stock item
        $stock = $this->Stocks->get($id);

        if ($this->request->is(['patch', 'post', 'put'])) {
            // 2) Get submitted form data
            $data = $this->request->getData();

            // 3) Trigger validation for 'bottles_to_add'
            $stock = $this->Stocks->patchEntity($stock, $data);

            if (!$stock->getErrors()) {
                // 4) If validation passed, do the conversion
                $bottlesToAdd = (float)($data['bottles_to_add'] ?? 0);
                if (!empty($stock->size) && $stock->size > 0) {
                    $mlToAdd = $bottlesToAdd * $stock->size;
                    $stock->quantity += $mlToAdd;
                }
            }

            // 5) Try saving the stock
            if ($this->Stocks->save($stock)) {
                $this->Flash->success(__('Bottles have been added.'));
                return $this->redirect(['action' => 'index', $stock->category_id]);
            }

            $this->Flash->error(__('Could not add bottles. Please check your input.'));
        }

        // 6) Show the form (initial or after validation failure)
        $this->set(compact('stock'));
    }

    public function depleteBottles($id = null)
    {
        // 1) Fetch the stock record
        $stock = $this->Stocks->get($id);

        if ($this->request->is(['patch', 'post', 'put'])) {
            // 2) Get posted form data
            $data = $this->request->getData();

            // 3) Validate input using patchEntity()
            $stock = $this->Stocks->patchEntity($stock, $data);

            if (!$stock->getErrors()) {
                // 4) Perform bottle-to-mL subtraction if valid
                $bottlesToRemove = (float)($data['bottles_to_remove'] ?? 0);
                if (!empty($stock->size) && $stock->size > 0) {
                    $mlToRemove = $bottlesToRemove * $stock->size;
                    $stock->quantity = max(0, $stock->quantity - $mlToRemove); // prevent negative quantity
                }
            }

            // 5) Save and show result
            if ($this->Stocks->save($stock)) {
                $this->Flash->success(__('Bottles have been removed.'));
                return $this->redirect(['action' => 'index', $stock->category_id]);
            }

            $this->Flash->error(__('Could not remove bottles. Please check your input.'));
        }

        // 6) Render form
        $this->set(compact('stock'));
    }

}
