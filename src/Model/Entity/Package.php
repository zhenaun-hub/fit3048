<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Package Entity
 *
 * @property int $id
 * @property string $package_name
 * @property string|null $image
 * @property string|null $description
 * @property string $min_price
 * @property string|null $extra_hour_price
 *
 * @property \App\Model\Entity\Eventpackage[] $eventpackages
 * @property \App\Model\Entity\Quote[] $quotes
 */
class Package extends Entity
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
        'package_name' => true,
        'image' => true,
        'description' => true,
        'min_price' => true,
        'extra_hour_price' => true,
        'eventpackages' => true,
        'quotes' => true,
        'priority'          => true,
    ];
}
