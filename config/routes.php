<?php
/**
 * Routes configuration.
 *
 * In this file, you set up routes to your controllers and their actions.
 * Routes are very important mechanism that allows you to freely connect
 * different URLs to chosen controllers and their actions (functions).
 *
 * It's loaded within the context of `Application::routes()` method which
 * receives a `RouteBuilder` instance `$routes` as method argument.
 *
 * CakePHP(tm) : Rapid Development Framework (https://cakephp.org)
 * Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright     Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 * @link          https://cakephp.org CakePHP(tm) Project
 * @license       https://opensource.org/licenses/mit-license.php MIT License
 */

use Cake\Routing\Route\DashedRoute;
use Cake\Routing\RouteBuilder;

/*
 * This file is loaded in the context of the `Application` class.
 * So you can use `$this` to reference the application class instance
 * if required.
 */
return function (RouteBuilder $routes): void {
    /*
     * The default class to use for all routes
     *
     * The following route classes are supplied with CakePHP and are appropriate
     * to set as the default:
     *
     * - Route
     * - InflectedRoute
     * - DashedRoute
     *
     * If no call is made to `Router::defaultRouteClass()`, the class used is
     * `Route` (`Cake\Routing\Route\Route`)
     *
     * Note that `Route` does not do any inflections on URLs which will result in
     * inconsistently cased URLs when used with `{plugin}`, `{controller}` and
     * `{action}` markers.
     */
    $routes->setRouteClass(DashedRoute::class);

    $routes->scope('/', function (RouteBuilder $builder): void {
        /*
         * Here, we are connecting '/' (base path) to a controller called 'Pages',
         * its action called 'display', and we pass a param to select the view file
         * to use (in this case, templates/Pages/home.php)...
         */
//        $builder->connect('/', ['controller' => 'Pages', 'action' => 'display', 'home']);

        /*
         * ...and connect the rest of 'Pages' controller's URLs.
         */
        $builder->connect('/pages/*', 'Pages::display');

        // User authentication routes
        $builder->connect('/login', ['controller' => 'Users', 'action' => 'login']);
        $builder->connect('/dashboard', ['controller' => 'Users', 'action' => 'dashboard']);
        $builder->connect('/logout', ['controller' => 'Users', 'action' => 'logout']);
        $builder->connect('/categories', ['controller' => 'Categories', 'action' => 'index']);
        $builder->connect('/stocks/index/{categoryId}',
            ['controller' => 'Stocks', 'action' => 'index'],
            ['pass' => ['categoryId'], 'categoryId' => '\d+']
        );

        $builder->connect('/stocks/increase/{id}',
            ['controller' => 'Stocks', 'action' => 'increaseQuantity'],
            ['pass' => ['id'], 'id' => '\d+']
        );

        $builder->connect('/stocks/decrease/{id}',
            ['controller' => 'Stocks', 'action' => 'decreaseQuantity'],
            ['pass' => ['id'], 'id' => '\d+']
        );

        $builder->connect('/recipes/add/{cocktailId}',
            ['controller' => 'Recipes', 'action' => 'add'],
            ['pass' => ['cocktailId'], 'cocktailId' => '\d+']
        );
        $builder->connect(
            '/categories/reorder',
            ['controller' => 'Categories', 'action' => 'reorder']
        );

        $builder->connect('/recipes/edit/{cocktailId}',
            ['controller' => 'Recipes', 'action' => 'edit'],
            ['pass' => ['cocktailId'], 'cocktailId' => '\d+']
        );

        $builder->connect('/events',
            ['controller' => 'Events', 'action' => 'index']);

        $builder->connect('/packages',
            ['controller' => 'Packages', 'action' => 'index']);

        $builder->connect(
            '/eventpackages/manage/{packageId}',
            ['controller' => 'Eventpackages', 'action' => 'manage'],
            ['pass' => ['packageId'], 'packageId' => '\d+']
        );





        $builder->connect('/forgot-password', ['controller' => 'Users', 'action' => 'forgotPassword']);
        $builder->connect('/reset-password/*', ['controller' => 'Users', 'action' => 'resetPassword']);


        $builder->connect(
            '/',
            ['controller' => 'Users', 'action' => 'dashboard']
        );
        $builder->connect(
            '/request-quote',
            ['controller' => 'Quotes', 'action' => 'step1']
        );
        $builder->connect(
            '/request-quote/step1',
            ['controller' => 'Quotes', 'action' => 'step1']
        );
        $builder->connect('/request-quote/step2', ['controller' => 'Quotes', 'action' => 'step2']);
        $builder->connect('/request-quote/step3', ['controller' => 'Quotes', 'action' => 'step3']);
        $builder->connect('/request-quote/step4', ['controller' => 'Quotes', 'action' => 'step4']);
        $builder->connect('/request-quote/step5', ['controller' => 'Quotes', 'action' => 'step5']);
        $builder->connect('/request-quote/step6', ['controller' => 'Quotes', 'action' => 'step6']);


        /*
         * Connect catchall routes for all controllers.
         *
         * The `fallbacks` method is a shortcut for
         *
         * ```
         * $builder->connect('/{controller}', ['action' => 'index']);
         * $builder->connect('/{controller}/{action}/*', []);
         * ```
         *
         * It is NOT recommended to use fallback routes after your initial prototyping phase!
         * See https://book.cakephp.org/5/en/development/routing.html#fallbacks-method for more information
         */
        $builder->fallbacks();
    });

    /*
     * If you need a different set of middleware or none at all,
     * open new scope and define routes there.
     *
     * ```
     * $routes->scope('/api', function (RouteBuilder $builder): void {
     *     // No $builder->applyMiddleware() here.
     *
     *     // Parse specified extensions from URLs
     *     // $builder->setExtensions(['json', 'xml']);
     *
     *     // Connect API actions here.
     * });
     * ```
     */
};
