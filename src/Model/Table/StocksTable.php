<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Stocks Model
 *
 * @property \App\Model\Table\CategoriesTable&\Cake\ORM\Association\BelongsTo $Categories
 * @property \App\Model\Table\RecipesTable&\Cake\ORM\Association\HasMany $Recipes
 *
 * @method \App\Model\Entity\Stock newEmptyEntity()
 * @method \App\Model\Entity\Stock newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\Stock> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Stock get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\Stock findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\Stock patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\Stock> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Stock|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\Stock saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\Stock>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Stock>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Stock>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Stock> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Stock>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Stock>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Stock>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Stock> deleteManyOrFail(iterable $entities, array $options = [])
 */
class StocksTable extends Table
{
    /**
     * Initialize method
     *
     * @param array<string, mixed> $config The configuration for the Table.
     * @return void
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('stocks');
        $this->setDisplayField('name');
        $this->setPrimaryKey('id');

        $this->belongsTo('Categories', [
            'foreignKey' => 'category_id',
            'joinType' => 'INNER',
        ]);
        $this->hasMany('Recipes', [
            'foreignKey' => 'stock_id',
        ]);

        $this->addBehavior('StockReport');
        $this->addBehavior('Timestamp');
    }

    /**
     * Default validation rules.
     *
     * @param \Cake\Validation\Validator $validator Validator instance.
     * @return \Cake\Validation\Validator
     */
    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->integer('category_id')
            ->notEmptyString('category_id');

        $validator
            ->scalar('name')
            ->maxLength('name', 100)
            ->requirePresence('name', 'create')
            ->notEmptyString('name');

        $validator
            ->scalar('selection')
            ->notEmptyString('selection');

        $validator
            ->numeric('size')
            ->greaterThan('size', 0, 'Size must be greater than 0')
            ->notEmptyString('size');

        $validator
            ->decimal('cost')
            ->greaterThanOrEqual('cost', 0, 'Cost must be greater than 0')
            ->notEmptyString('cost');

        $validator
            ->decimal('cost_per_ml')
            ->greaterThanOrEqual('cost_per_ml', 0, 'Cost per ml must not be negative')
            ->notEmptyString('cost_per_ml');

        $validator
            ->decimal('quantity_bottles')
            ->greaterThanOrEqual('quantity_bottles', 0, 'Quantity must not be negative')
            ->notEmptyString('quantity_bottles');

        $validator
            ->numeric('parlevel')
            ->greaterThanOrEqual('parlevel', 0, 'Par level must not be negative')
            ->notEmptyString('parlevel');

        $validator
            ->add('bottles_to_add', 'positive', [
                'rule' => ['comparison', '>', 0],
                'message' => 'Number of bottles to add must be greater than 0',
                'on' => fn($context) => isset($context['data']['bottles_to_add']),
            ]);

        $validator
            ->add('bottles_to_remove', 'positive', [
                'rule' => ['comparison', '>', 0],
                'message' => 'Number of bottles to remove must be greater than 0',
                'on' => fn($context) => isset($context['data']['bottles_to_remove']),
            ]);

        return $validator;
    }

    /**
     * Returns a rules checker object that will be used for validating
     * application integrity.
     *
     * @param \Cake\ORM\RulesChecker $rules The rules object to be modified.
     * @return \Cake\ORM\RulesChecker
     */
    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->existsIn(['category_id'], 'Categories'), ['errorField' => 'category_id']);

        return $rules;
    }

}
