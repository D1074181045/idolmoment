<?php

use Carbon\Carbon;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * 管理後台只認這個帳號名稱，因此在開放註冊前就先建立，避免被別人搶先註冊
 *
 * 這裡的密碼不會顯示，以免留在部署紀錄裡；要登入時用 php artisan admin:password 產生
 */
class CreateAdministratorAccount extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // 已經有這個帳號時維持原樣
        DB::table('users')->insertOrIgnore([
            'name' => 'administrator',
            'password' => Hash::make(Str::password(32)),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // 不刪除帳號，否則這個名稱又會開放註冊
    }
}
