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
        $cocktailsTable = $this->fetchTable('Cocktails');
        $recipesTable = $this->fetchTable('Recipes');
        
        // 获取鸡尾酒详情
        $cocktail = $cocktailsTable->get($cocktailId, [
            'contain' => []
        ]);
        
        // 获取该鸡尾酒的所有配方，包含Stock关联数据
        $recipes = $recipesTable->find('all')
            ->where(['cocktail_id' => $cocktailId])
            ->contain(['Stocks'])
            ->all();
        
        // 计算总成本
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
            
            // 处理图片上传
            if (!empty($data['image']['tmp_name'])) {
                $file = $data['image'];
                
                // 确保上传目录存在
                $dir = WWW_ROOT . 'img' . DS . 'cocktails';
                if (!file_exists($dir)) {
                    mkdir($dir, 0775, true);
                }
                
                // 构建新文件名
                $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
                $filename = uniqid('cocktail_') . '.' . $ext;
                $targetPath = $dir . DS . $filename;
                
                if (move_uploaded_file($file['tmp_name'], $targetPath)) {
                    $cocktail->image = $filename;
                    $cocktailsTable->save($cocktail);
                } else {
                    $this->Flash->error('无法上传图片。请重试。');
                }
            }
            
            // 保存鸡尾酒备注
            if (isset($data['cocktail_notes'])) {
                $cocktail->notes = $data['cocktail_notes'];
                $cocktailsTable->save($cocktail);
            }
            
            // 处理配方原料
            $ingredientsSaved = false;
            $selectedCount = 0;
            
            if (!empty($data['ingredients'])) {
                foreach ($data['ingredients'] as $ingredient) {
                    // 修改这里：检查selected字段是否存在且值为1
                    if (empty($ingredient['selected']) || $ingredient['selected'] != '1') {
                        continue;
                    }
                    
                    $selectedCount++;
                    $stock = $stocksTable->get($ingredient['stock_id']);
                    $qty = (float)$ingredient['quantity'];
                    
                    if ($qty <= 0) {
                        continue; // 跳过无效数量
                    }
                    
                    $estimatedCost += $stock->cost_per_ml * $qty;

                    $recipeEntity = $recipesTable->newEmptyEntity();
                    $recipeEntity->stock_id = $ingredient['stock_id'];
                    $recipeEntity->cocktail_id = $cocktail->id;
                    $recipeEntity->quantity = $qty;

                    if ($recipesTable->save($recipeEntity)) {
                        $ingredientsSaved = true;
                    }
                }
            }
            
            // 根据结果显示消息和重定向
            if ($selectedCount === 0) {
                $this->Flash->error('请至少选择一种原料');
            } elseif ($ingredientsSaved) {
                $this->Flash->success('配方保存成功！');
                return $this->redirect(['controller' => 'Cocktails', 'action' => 'index']);
            } else {
                $this->Flash->error('没有为选中的原料提供有效数量，请检查输入。');
            }
        }

        // 传递变量给视图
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
            
            // 修改这里：从image获取上传文件而不是cocktail_image
            if (!empty($data['image']['tmp_name'])) {
                $file = $data['image'];
                
                // 如果存在旧图片，删除它
                if ($cocktail->image && file_exists(WWW_ROOT . 'img' . DS . 'cocktails' . DS . $cocktail->image)) {
                    unlink(WWW_ROOT . 'img' . DS . 'cocktails' . DS . $cocktail->image);
                }
                
                // 创建新文件名
                $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
                $filename = uniqid('cocktail_') . '.' . $ext;
                
                // 确保目录存在
                $dir = WWW_ROOT . 'img' . DS . 'cocktails';
                if (!file_exists($dir)) {
                    mkdir($dir, 0775, true);
                }
                
                // 移动上传文件到目标位置
                $targetPath = WWW_ROOT . 'img' . DS . 'cocktails' . DS . $filename;
                if (move_uploaded_file($file['tmp_name'], $targetPath)) {
                    $cocktail->image = $filename;
                }
            }
            
            $cocktail->notes = $data['cocktail_notes'] ?? '';
            $cocktailsTable->save($cocktail);
            
            // 修复这里：添加检查确保ingredients存在
            $ingredients = $this->request->getData('ingredients');
            if (!empty($ingredients)) {
                foreach ($ingredients as $item) {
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
            }

            $this->Flash->success(__('Ingredients and cocktail details updated.'));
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
        
        // 如果这是鸡尾酒的最后一个配方，同时删除关联的图片
        $recipeCount = $this->Recipes->find()
            ->where(['cocktail_id' => $recipe->cocktail_id])
            ->count();
            
        if ($recipeCount <= 1) {
            $cocktailsTable = $this->fetchTable('Cocktails');
            $cocktail = $cocktailsTable->get($recipe->cocktail_id);
            
            // 删除关联的图片文件
            if ($cocktail->image && file_exists(WWW_ROOT . 'img' . DS . 'cocktails' . DS . $cocktail->image)) {
                unlink(WWW_ROOT . 'img' . DS . 'cocktails' . DS . $cocktail->image);
                $cocktail->image = null;
                $cocktailsTable->save($cocktail);
            }
        }
        
        if ($this->Recipes->delete($recipe)) {
            $this->Flash->success(__('The recipe has been deleted.'));
        } else {
            $this->Flash->error(__('The recipe could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
