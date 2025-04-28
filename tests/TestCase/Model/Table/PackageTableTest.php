<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\PackageTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\PackageTable Test Case
 */
class PackageTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\PackageTable
     */
    protected $Package;

    /**
     * Fixtures
     *
     * @var list<string>
     */
    protected array $fixtures = [
        'app.Package',
        'app.Eventpackage',
        'app.Quote',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('Package') ? [] : ['className' => PackageTable::class];
        $this->Package = $this->getTableLocator()->get('Package', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->Package);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @uses \App\Model\Table\PackageTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
