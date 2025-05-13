<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * StockReport Entity
 *
 * @property int $id
 * @property int $stock_id
 * @property string $action
 * @property string|null $qty_before
 * @property string|null $qty_after
 * @property string|null $qty_change
 * @property string|null $cost_before
 * @property string|null $cost_after
 * @property int|null $moved_by
 * @property string|null $note
 * @property \Cake\I18n\DateTime $created
 *
 * @property \App\Model\Entity\Stock $stock
 */
class StockReport extends Entity
{
    /**
     * Fields that can be mass assigned using newEntity() or patchEntity().
     *
     * Note that when '*' is set to true, this allows all unspecified fields to
     * be mass assigned. For security purposes, it is advised to set '*' to false
     * (or remove it), and explicitly make individual fields accessible as needed.
     *
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'stock_id' => true,
        'action' => true,
        'qty_before' => true,
        'qty_after' => true,
        'qty_change' => true,
        'cost_before' => true,
        'cost_after' => true,
        'moved_by' => true,
        'note' => true,
        'created' => true,
        'stock' => true,
    ];
}
