<?php

namespace App\Model\Behavior;

use ArrayObject;
use Cake\Event\EventInterface;
use Cake\ORM\Behavior;
use Cake\ORM\Table;
use Cake\Datasource\EntityInterface;

class StockReportBehavior extends Behavior
{
    protected array $_defaultConfig = [
        // nothing yet
    ];

    /** After every successful save on Stocks */
    public function afterSave(
        EventInterface  $event,
        EntityInterface $entity,
        ArrayObject     $options
    ): void
    {
        /** @var \App\Model\Table\StockReportsTable $Reports */
        $Reports = $this->tableLocator()->get('StockReports');

        // Determine what kind of action just happened
        $isNew = $entity->isNew();
        $beforeQ = $entity->getOriginal('quantity');
        $afterQ = $entity->quantity;
        $delta = $afterQ - ($beforeQ ?? 0);

        if ($isNew) {
            $action = 'add';
        } elseif ($delta < 0) {
            $action = 'deplete';
        } elseif ($delta > 0) {
            $action = 'add';
        } else {
            $action = 'edit';
        }

        $Reports->save($Reports->newEntity([
            'stock_id' => $entity->id,
            'action' => $action,
            'qty_before' => $beforeQ,
            'qty_after' => $afterQ,
            'qty_change' => $delta,
            'cost_before' => $entity->getOriginal('cost_per_ml'),
            'cost_after' => $entity->cost_per_ml,
            'moved_by' => $options['userId'] ?? null,
            'note' => $options['note'] ?? null,
        ]));
    }
}
