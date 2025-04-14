<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Cocktail Entity
 *
 * @property int $id
 * @property string $name
 * @property string $price
 * @property int $quantity
 *
 * @property \App\Model\Entity\Recipe[] $recipes
 */

class Cocktail extends Entity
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
        'name' => true,
        'price' => true,
        'quantity' => true,
        'recipes' => true,
        'notes' => true,
        'image' => true,
    ];

    /**
     * Virtual fields to be included when the entity is converted to array or JSON.
     *
     * @var array<string>
     */
    protected array $_virtual = ['serving_size'];

    /**
     * Get the total quantity (ml) of all ingredients in the recipe — the serving size.
     *
     * @return float
     */
    protected function _getServingSize(): float
    {
        if (empty($this->recipes) || !is_iterable($this->recipes)) {
            return 0;
        }

        return array_reduce($this->recipes, function ($total, $recipe) {
            return $total + (float)($recipe->quantity ?? 0);
        }, 0);
    }

}
