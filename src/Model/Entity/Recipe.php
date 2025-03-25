<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Recipe Entity
 *
 * @property int $stock_id
 * @property int $cocktail_id
 * @property float $quantity
 * @property string|null $note
 * @property string|null $selection
 * @property string|null $price
 *
 * @property \App\Model\Entity\Stock $stock
 * @property \App\Model\Entity\Cocktail $cocktail
 */
class Recipe extends Entity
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
        'quantity' => true,
        'note' => true,
        'selection' => true,
        'price' => true,
        'stock' => true,
        'cocktail' => true,
    ];
}
