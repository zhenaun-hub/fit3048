<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * EventReport Entity
 *
 * @property int $id
 * @property int $event_id
 * @property \Cake\I18n\Date $event_date
 * @property string|null $notes
 * @property \Cake\I18n\DateTime|null $created
 *
 * @property \App\Model\Entity\Event $event
 * @property \App\Model\Entity\EventReportItem[] $event_report_items
 * @property string $customer_event
 */
class EventReport extends Entity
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
        'customer_event' => true,
        'event_id' => true,
        'event_date' => true,
        'notes' => true,
        'created' => true,
        'event' => true,
        'event_report_items' => true,
        'event_report_stocks' => true,
    ];
}
