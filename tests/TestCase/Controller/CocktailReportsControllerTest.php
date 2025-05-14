<?php
declare(strict_types=1);

namespace App\Test\TestCase\Controller;

use App\Controller\CocktailReportsController;
use Cake\TestSuite\IntegrationTestTrait;
use Cake\TestSuite\TestCase;

/**
 * App\Controller\CocktailReportsController Test Case
 *
 * @uses \App\Controller\CocktailReportsController
 */
class CocktailReportsControllerTest extends TestCase
{
    use IntegrationTestTrait;

    /**
     * Fixtures
     *
     * @var list<string>
     */
    protected array $fixtures = [
        'app.CocktailReports',
        'app.Cocktails',
    ];
}
