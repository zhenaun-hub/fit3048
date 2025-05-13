<?php
declare(strict_types=1);

namespace App\Test\TestCase\Controller;

use App\Controller\StockReportsController;
use Cake\TestSuite\IntegrationTestTrait;
use Cake\TestSuite\TestCase;

/**
 * App\Controller\StockReportsController Test Case
 *
 * @uses \App\Controller\StockReportsController
 */
class StockReportsControllerTest extends TestCase
{
    use IntegrationTestTrait;

    /**
     * Fixtures
     *
     * @var list<string>
     */
    protected array $fixtures = [
        'app.StockReports',
        'app.Stocks',
    ];
}
