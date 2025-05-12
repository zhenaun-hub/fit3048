<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * EventReportItem Entity
 *
 * @property int $id
 * @property int $event_report_id
 * @property int $cocktail_id
 * @property int $quantity
 * @property string $cost
 * @property \Cake\I18n\DateTime|null $created
 *
 * @property \App\Model\Entity\EventReport $event_report
 * @property \App\Model\Entity\Cocktail $cocktail
 */
class EventReportItem extends Entity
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
        'cocktail_id' => true,
        'quantity' => true,
        'cost' => true,
        'created' => true,
        'event_report' => true,
        'cocktail' => true,
    ];
}
