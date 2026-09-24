<?php

namespace Tests\Feature;

use Tests\TestCase;

class DatabaseConfigurationTest extends TestCase
{
    public function test_sqlite_paths_resolve_without_changing_memory_or_absolute_paths(): void
    {
        $originalEnv = $_ENV['DB_DATABASE'] ?? null;
        $originalServer = $_SERVER['DB_DATABASE'] ?? null;

        try {
            foreach ([
                'database/database.sqlite' => base_path('database/database.sqlite'),
                ':memory:' => ':memory:',
                'C:\\data\\app.sqlite' => 'C:\\data\\app.sqlite',
                'C:/data/app.sqlite' => 'C:/data/app.sqlite',
                '/var/data/app.sqlite' => '/var/data/app.sqlite',
            ] as $input => $expected) {
                $_ENV['DB_DATABASE'] = $_SERVER['DB_DATABASE'] = $input;
                $config = require base_path('config/database.php');
                $this->assertSame($expected, $config['connections']['sqlite']['database']);
            }
        } finally {
            unset($_ENV['DB_DATABASE'], $_SERVER['DB_DATABASE']);
            if ($originalEnv !== null) $_ENV['DB_DATABASE'] = $originalEnv;
            if ($originalServer !== null) $_SERVER['DB_DATABASE'] = $originalServer;
        }
    }
}
