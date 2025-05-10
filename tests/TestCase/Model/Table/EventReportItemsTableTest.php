<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\EventReportItemsTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\EventReportItemsTable Test Case
 */
class EventReportItemsTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\EventReportItemsTable
     */
    protected $EventReportItems;

    /**
     * Fixtures
     *
     * @var list<string>
     */
    protected array $fixtures = [
        'app.EventReportItems',
        'app.EventReports',
        'app.Cocktails',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('EventReportItems') ? [] : ['className' => EventReportItemsTable::class];
        $this->EventReportItems = $this->getTableLocator()->get('EventReportItems', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->EventReportItems);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @uses \App\Model\Table\EventReportItemsTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test buildRules method
     *
     * @return void
     * @uses \App\Model\Table\EventReportItemsTable::buildRules()
     */
    public function testBuildRules(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
