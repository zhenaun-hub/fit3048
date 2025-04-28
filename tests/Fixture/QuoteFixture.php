<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * QuoteFixture
 */
class QuoteFixture extends TestFixture
{
    /**
     * Table name
     *
     * @var string
     */
    public string $table = 'quote';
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
                'date_of_event' => '2025-04-28',
                'event_suburb' => 'Lorem ipsum dolor sit amet',
                'number_of_guest' => 1,
                'duration' => 1.5,
                'notes' => 'Lorem ipsum dolor sit amet, aliquet feugiat. Convallis morbi fringilla gravida, phasellus feugiat dapibus velit nunc, pulvinar eget sollicitudin venenatis cum nullam, vivamus ut a sed, mollitia lectus. Nulla vestibulum massa neque ut et, id hendrerit sit, feugiat in taciti enim proin nibh, tempor dignissim, rhoncus duis vestibulum nunc mattis convallis.',
                'optional_cost' => 1.5,
                'checked' => 1,
                'event_id' => 1,
                'package_id' => 1,
                'customer_id' => 1,
            ],
        ];
        parent::init();
    }
}
