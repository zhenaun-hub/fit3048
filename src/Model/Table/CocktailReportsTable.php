<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * CocktailReports Model
 *
 * @property \App\Model\Table\CocktailsTable&\Cake\ORM\Association\BelongsTo $Cocktails
 *
 * @method \App\Model\Entity\CocktailReport newEmptyEntity()
 * @method \App\Model\Entity\CocktailReport newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\CocktailReport> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\CocktailReport get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\CocktailReport findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\CocktailReport patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\CocktailReport> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\CocktailReport|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\CocktailReport saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\CocktailReport>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\CocktailReport>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\CocktailReport>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\CocktailReport> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\CocktailReport>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\CocktailReport>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\CocktailReport>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\CocktailReport> deleteManyOrFail(iterable $entities, array $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class CocktailReportsTable extends Table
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

        $this->setTable('cocktail_reports');
        $this->setDisplayField('action');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Cocktails', [
            'foreignKey' => 'cocktail_id',
            'joinType' => 'INNER',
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
            ->integer('cocktail_id')
            ->notEmptyString('cocktail_id');

        $validator
            ->scalar('action')
            ->requirePresence('action', 'create')
            ->notEmptyString('action');

        $validator
            ->decimal('qty_change')
            ->requirePresence('qty_change', 'create')
            ->notEmptyString('qty_change');

        $validator
            ->decimal('cost_each')
            ->allowEmptyString('cost_each');

        $validator
            ->integer('moved_by')
            ->allowEmptyString('moved_by');

        $validator
            ->scalar('note')
            ->allowEmptyString('note');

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
        $rules->add($rules->existsIn(['cocktail_id'], 'Cocktails'), ['errorField' => 'cocktail_id']);

        return $rules;
    }
}
