<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * CustomerFixture
 */
class CustomerFixture extends TestFixture
{
    /**
     * Table name
     *
     * @var string
     */
    public string $table = 'customer';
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
                'customer_email' => 'Lorem ipsum dolor sit amet',
                'customer_first_name' => 'Lorem ipsum dolor sit amet',
                'customer_last_name' => 'Lorem ipsum dolor sit amet',
                'customer_contact_number' => 'Lorem ipsum dolor ',
            ],
        ];
        parent::init();
    }
}
