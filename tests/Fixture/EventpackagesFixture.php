<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * EventpackagesFixture
 */
class EventpackagesFixture extends TestFixture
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
                'event_id' => 1,
                'package_id' => 1,
                'price' => 1.5,
            ],
        ];
        parent::init();
    }
}
