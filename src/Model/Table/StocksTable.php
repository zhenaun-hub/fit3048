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
            ->allowEmptyString('selection');

        $validator
            ->numeric('size')
            ->allowEmptyString('size');

        $validator
            ->decimal('cost')
            ->allowEmptyString('cost');

        $validator
            ->decimal('cost_per_ml')
            ->allowEmptyString('cost_per_ml');

        $validator
            ->integer('quantity')
            ->allowEmptyString('quantity');

        $validator
            ->numeric('parlevel')
            ->allowEmptyString('parlevel');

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

    public function beforeSave(\Cake\Event\EventInterface $event, \App\Model\Entity\Stock $entity, \ArrayObject $options)
    {
        // Only calculate if cost and size are set and size > 0
        if ($entity->cost && $entity->size && (float)$entity->size > 0) {
            $entity->cost_per_ml = $entity->cost / $entity->size;
        }
    }
}
