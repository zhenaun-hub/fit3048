<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Eventpackage Entity
 *
 * @property int $event_id
 * @property int $package_id
 * @property string $price
 *
 * @property \App\Model\Entity\Event $event
 * @property \App\Model\Entity\Package $package
 */
class Eventpackage extends Entity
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
        'price' => true,
        'extra_price' => true,
        'image' => true,
        'event' => true,
        'package' => true,
    ];
}
