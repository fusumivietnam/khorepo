<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class DatabaseConnectionTest extends TestCase
{
    public function test_testing_environment_uses_mariadb(): void
    {
        $this->assertSame('mariadb', config('database.default'));
        $this->assertSame('khorepo_test', DB::connection()->getDatabaseName());
        $this->assertSame(1, (int) DB::selectOne('SELECT 1 AS result')->result);
    }
}
