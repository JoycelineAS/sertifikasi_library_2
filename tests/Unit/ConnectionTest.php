<?php

namespace Tests\Unit;

use Tests\TestCase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Config;

class ConnectionTest extends TestCase
{
    public function test_remote_mysql_connection()
    {
        Config::set('database.connections.mysql_remote', [
            'driver' => 'mysql',
            'host' => '202.155.94.145',
            'port' => '50101',
            'database' => 'sertifikasi-library',
            'username' => 'sertifikasi-library',
            'password' => 'Password123',
        ]);

        try {
            $pdo = DB::connection('mysql_remote')->getPdo();
            $this->assertNotNull($pdo, "PDO connection should not be null");
        } catch (\Exception $e) {
            $this->fail('Failed to connect to remote MySQL server: ' . $e->getMessage());
        }
    }
}
