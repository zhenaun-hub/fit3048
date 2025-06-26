<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * EventReportStock Entity
 *
 * @property int $id
 * @property int $event_report_id
 * @property int $stock_id
 * @property string $quantity
 * @property string $cost
 * @property \Cake\I18n\DateTime|null $created
 *
 * @property \App\Model\Entity\EventReport $event_report
 * @property \App\Model\Entity\Stock $stock
 */
class EventReportStock extends Entity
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
        'event_report_id' => true,
        'stock_id' => true,
        'quantity' => true,
        'cost' => true,
        'created' => true,
        'event_report' => true,
        'stock' => true,
    ];
}
