<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\EventpackageTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\EventpackageTable Test Case
 */
class EventpackageTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\EventpackageTable
     */
    protected $Eventpackage;

    /**
     * Fixtures
     *
     * @var list<string>
     */
    protected array $fixtures = [
        'app.Eventpackage',
        'app.Events',
        'app.Packages',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('Eventpackage') ? [] : ['className' => EventpackageTable::class];
        $this->Eventpackage = $this->getTableLocator()->get('Eventpackage', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->Eventpackage);

        parent::tearDown();
    }

    /**
     * Test buildRules method
     *
     * @return void
     * @uses \App\Model\Table\EventpackageTable::buildRules()
     */
    public function testBuildRules(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
