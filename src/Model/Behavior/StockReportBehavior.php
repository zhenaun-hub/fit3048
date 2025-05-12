<?php
declare(strict_types=1);

namespace App\Model\Behavior;

use ArrayObject;
use Cake\Event\EventInterface;
use Cake\ORM\Behavior;
use Cake\Datasource\EntityInterface;
use Cake\ORM\TableRegistry;          // 👈 add this

class StockReportBehavior extends Behavior
{
    public function afterSave(
        EventInterface $event,
        EntityInterface $entity,
        ArrayObject $options
    ): void {
        /** @var \App\Model\Table\StockReportsTable $Reports */
        $Reports = TableRegistry::getTableLocator()->get('StockReports');   // 👈 replace tableLocator()

        // --- work out what happened --------------------------------------
        $before = $entity->getOriginal('quantity');
        $after  = $entity->quantity;
        $delta  = $after - ($before ?? 0);

        $action = $entity->isNew()
            ? 'add'
            : (($delta === 0) ? 'edit' : ($delta > 0 ? 'add' : 'deplete'));

        $finalAction = $options['action'] ?? $action;


        // --- write the report row ----------------------------------------
        $Reports->save($Reports->newEntity([
            'stock_id'    => $entity->id,
            'action'      => $finalAction,
            'qty_before'  => $before,
            'qty_after'   => $after,
            'qty_change'  => $delta,
            'cost_before' => $entity->getOriginal('cost_per_ml'),
            'cost_after'  => $entity->cost_per_ml,
            'moved_by'    => $options['userId'] ?? null,
            'note'        => $options['note']   ?? null,

        ]));
    }
}
