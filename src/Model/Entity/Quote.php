<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Quote Entity
 *
 * @property int $id
 * @property \Cake\I18n\Date $date_of_event
 * @property string $event_suburb
 * @property int $number_of_guest
 * @property string|null $duration
 * @property string|null $notes
 * @property string|null $optional_cost
 * @property bool|null $checked
 * @property int $event_id
 * @property int $package_id
 * @property int $customer_id
 *
 * @property \App\Model\Entity\Event $event
 * @property \App\Model\Entity\Package $package
 * @property \App\Model\Entity\Customer $customer
 */
class Quote extends Entity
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
        'date_of_event' => true,
        'event_suburb' => true,
        'number_of_guest' => true,
        'duration' => true,
        'notes' => true,
        'optional_cost' => true,
        'checked' => true,
        'event_id' => true,
        'package_id' => true,
        'customer_id' => true,
        'event' => true,
        'package' => true,
        'customer' => true,
    ];
}
