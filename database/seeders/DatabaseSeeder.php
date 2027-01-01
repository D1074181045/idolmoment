<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $this->call(GameCharactersTableSeeder::class);
        $this->call(CharactersUpMagTableSeeder::class);

        // 以下是密碼公開的測試帳號，正式環境不能建立
        if (app()->isProduction()) {
            return;
        }

        $this->call(UsersTableSeeder::class);
        $this->call(OwnCharactersTableSeeder::class);
        $this->call(GameInfoTableSeeder::class);
        $this->call(OperatingCoolDownSeeder::class);
    }
}
