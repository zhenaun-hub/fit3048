<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * StockReportsFixture
 */
class StockReportsFixture extends TestFixture
{
    /**
     * Init method
     *
     * @return void
     */
    public function init(): void
    {
        $this->records = [
            [
                'id' => 1,
                'stock_id' => 1,
                'action' => 'Lorem ipsum dolor sit amet',
                'qty_before' => 1.5,
                'qty_after' => 1.5,
                'qty_change' => 1.5,
                'cost_before' => 1.5,
                'cost_after' => 1.5,
                'moved_by' => 1,
                'note' => 'Lorem ipsum dolor sit amet, aliquet feugiat. Convallis morbi fringilla gravida, phasellus feugiat dapibus velit nunc, pulvinar eget sollicitudin venenatis cum nullam, vivamus ut a sed, mollitia lectus. Nulla vestibulum massa neque ut et, id hendrerit sit, feugiat in taciti enim proin nibh, tempor dignissim, rhoncus duis vestibulum nunc mattis convallis.',
                'created' => '2025-05-08 04:53:26',
            ],
        ];
        parent::init();
    }
}
