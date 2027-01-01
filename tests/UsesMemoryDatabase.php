<?php

namespace Tests;

/**
 * 固定使用記憶體資料庫，與 RefreshDatabase 一起使用，避免清空 .env 指定的資料庫
 */
trait UsesMemoryDatabase
{
    public function createApplication()
    {
        $app = parent::createApplication();

        // RefreshDatabase 會清空資料庫，因此固定使用獨立的記憶體連線。
        // 不能直接改寫既有連線的設定：連線可能在啟動時就已建立，仍會連到 .env 指定的資料庫
        $app['config']->set('database.connections.testing_memory', [
            'driver' => 'sqlite', 'database' => ':memory:', 'prefix' => '', 'foreign_key_constraints' => true
        ]);
        $app['config']->set('database.default', 'testing_memory');

        if ($app['db']->connection()->getDatabaseName() !== ':memory:') {
            throw new \RuntimeException('測試必須使用記憶體資料庫');
        }

        $app['config']->set('jwt.secret', str_repeat('s', 64));

        return $app;
    }
}
