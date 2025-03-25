<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Cocktails Model
 *
 * @property \App\Model\Table\RecipesTable&\Cake\ORM\Association\HasMany $Recipes
 *
 * @method \App\Model\Entity\Cocktail newEmptyEntity()
 * @method \App\Model\Entity\Cocktail newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\Cocktail> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Cocktail get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\Cocktail findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\Cocktail patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\Cocktail> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Cocktail|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\Cocktail saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\Cocktail>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Cocktail>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Cocktail>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Cocktail> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Cocktail>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Cocktail>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Cocktail>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Cocktail> deleteManyOrFail(iterable $entities, array $options = [])
 */
class CocktailsTable extends Table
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

        $this->setTable('cocktails');
        $this->setDisplayField('name');
        $this->setPrimaryKey('id');

        $this->hasMany('Recipes', [
            'foreignKey' => 'cocktail_id',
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
            ->scalar('name')
            ->maxLength('name', 100)
            ->requirePresence('name', 'create')
            ->notEmptyString('name');

        $validator
            ->decimal('price')
            ->requirePresence('price', 'create')
            ->notEmptyString('price');

        $validator
            ->integer('quantity')
            ->requirePresence('quantity', 'create')
            ->notEmptyString('quantity');

        return $validator;
    }
}
