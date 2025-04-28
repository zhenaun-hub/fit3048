<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * EventpackageFixture
 */
class EventpackageFixture extends TestFixture
{
    /**
     * Table name
     *
     * @var string
     */
    public string $table = 'eventpackage';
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
            ],
        ];
        parent::init();
    }
}
