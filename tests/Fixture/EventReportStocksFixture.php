<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * EventReportStocksFixture
 */
class EventReportStocksFixture extends TestFixture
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
                'event_report_id' => 1,
                'stock_id' => 1,
                'quantity' => 1.5,
                'cost' => 1.5,
                'created' => '2025-06-26 07:48:00',
            ],
        ];
        parent::init();
    }
}
