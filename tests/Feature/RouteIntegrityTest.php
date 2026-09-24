<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class RouteIntegrityTest extends TestCase
{
    public function test_registered_routes_have_unique_names_and_existing_controller_methods(): void
    {
        $names = [];
        foreach (Route::getRoutes() as $route) {
            if ($name = $route->getName()) {
                $this->assertNotContains($name, $names, 'Duplicate route name: '.$name);
                $names[] = $name;
            }
            $action = $route->getActionName();
            if (str_starts_with($action, 'App\\Http\\Controllers\\')) {
                [$controller, $method] = explode('@', $action);
                $this->assertTrue(method_exists($controller, $method), 'Missing controller method: '.$action);
            }
        }
    }
}
