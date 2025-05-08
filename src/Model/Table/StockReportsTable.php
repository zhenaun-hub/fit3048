<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * StockReports Model
 *
 * @property \App\Model\Table\StocksTable&\Cake\ORM\Association\BelongsTo $Stocks
 *
 * @method \App\Model\Entity\StockReport newEmptyEntity()
 * @method \App\Model\Entity\StockReport newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\StockReport> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\StockReport get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\StockReport findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\StockReport patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\StockReport> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\StockReport|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\StockReport saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\StockReport>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\StockReport>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\StockReport>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\StockReport> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\StockReport>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\StockReport>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\StockReport>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\StockReport> deleteManyOrFail(iterable $entities, array $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class StockReportsTable extends Table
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

        $this->setTable('stock_reports');
        $this->setDisplayField('action');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Stocks', [
            'foreignKey' => 'stock_id',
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
            ->integer('stock_id')
            ->notEmptyString('stock_id');

        $validator
            ->scalar('action')
            ->requirePresence('action', 'create')
            ->notEmptyString('action');

        $validator
            ->decimal('qty_before')
            ->allowEmptyString('qty_before');

        $validator
            ->decimal('qty_after')
            ->allowEmptyString('qty_after');

        $validator
            ->decimal('qty_change')
            ->allowEmptyString('qty_change');

        $validator
            ->decimal('cost_before')
            ->allowEmptyString('cost_before');

        $validator
            ->decimal('cost_after')
            ->allowEmptyString('cost_after');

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
        $rules->add($rules->existsIn(['stock_id'], 'Stocks'), ['errorField' => 'stock_id']);

        return $rules;
    }
}
