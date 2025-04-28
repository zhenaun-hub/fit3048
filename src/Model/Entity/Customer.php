<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Customer Entity
 *
 * @property int $id
 * @property string|null $customer_email
 * @property string $customer_first_name
 * @property string $customer_last_name
 * @property string|null $customer_contact_number
 *
 * @property \App\Model\Entity\Quote[] $quotes
 */
class Customer extends Entity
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
        'customer_email' => true,
        'customer_first_name' => true,
        'customer_last_name' => true,
        'customer_contact_number' => true,
        'quotes' => true,
    ];
}
