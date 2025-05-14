<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * CocktailReport Entity
 *
 * @property int $id
 * @property int $cocktail_id
 * @property string $action
 * @property string $qty_change
 * @property string|null $cost_each
 * @property int|null $moved_by
 * @property string|null $note
 * @property \Cake\I18n\DateTime $created
 *
 * @property \App\Model\Entity\Cocktail $cocktail
 */
class CocktailReport extends Entity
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
        'cocktail_id' => true,
        'action' => true,
        'qty_change' => true,
        'cost_each' => true,
        'moved_by' => true,
        'note' => true,
        'created' => true,
        'cocktail' => true,
    ];
}
