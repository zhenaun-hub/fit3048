<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\CocktailReportsTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\CocktailReportsTable Test Case
 */
class CocktailReportsTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\CocktailReportsTable
     */
    protected $CocktailReports;

    /**
     * Fixtures
     *
     * @var list<string>
     */
    protected array $fixtures = [
        'app.CocktailReports',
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
        $config = $this->getTableLocator()->exists('CocktailReports') ? [] : ['className' => CocktailReportsTable::class];
        $this->CocktailReports = $this->getTableLocator()->get('CocktailReports', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->CocktailReports);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @uses \App\Model\Table\CocktailReportsTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test buildRules method
     *
     * @return void
     * @uses \App\Model\Table\CocktailReportsTable::buildRules()
     */
    public function testBuildRules(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
