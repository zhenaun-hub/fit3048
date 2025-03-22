<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Stock Entity
 *
 * @property int $id
 * @property int $category_id
 * @property string $name
 * @property string|null $selection
 * @property float|null $size
 * @property string|null $cost
 * @property string|null $cost_per_ml
 * @property int|null $quantity
 * @property float|null $parlevel
 *
 * @property \App\Model\Entity\Category $category
 * @property \App\Model\Entity\Recipe[] $recipes
 */
class Stock extends Entity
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
        'category_id' => true,
        'name' => true,
        'selection' => true,
        'size' => true,
        'cost' => true,
        'cost_per_ml' => true,
        'quantity' => true,
        'parlevel' => true,
        'category' => true,
        'recipes' => true,
    ];
}
