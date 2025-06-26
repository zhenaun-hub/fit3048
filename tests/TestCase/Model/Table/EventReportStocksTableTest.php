<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\EventReportStocksTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\EventReportStocksTable Test Case
 */
class EventReportStocksTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\EventReportStocksTable
     */
    protected $EventReportStocks;

    /**
     * Fixtures
     *
     * @var list<string>
     */
    protected array $fixtures = [
        'app.EventReportStocks',
        'app.EventReports',
        'app.Stocks',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('EventReportStocks') ? [] : ['className' => EventReportStocksTable::class];
        $this->EventReportStocks = $this->getTableLocator()->get('EventReportStocks', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->EventReportStocks);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @uses \App\Model\Table\EventReportStocksTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test buildRules method
     *
     * @return void
     * @uses \App\Model\Table\EventReportStocksTable::buildRules()
     */
    public function testBuildRules(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
