<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * EventReportItemsFixture
 */
class EventReportItemsFixture extends TestFixture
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
                'cocktail_id' => 1,
                'quantity' => 1,
                'cost' => 1.5,
                'created' => '2025-05-10 18:05:53',
            ],
        ];
        parent::init();
    }
}
