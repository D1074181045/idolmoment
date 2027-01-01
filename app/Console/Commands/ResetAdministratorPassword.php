<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Symfony\Component\Console\Output\OutputInterface;

class ResetAdministratorPassword extends Command
{
    protected $signature = 'admin:password';

    protected $description = '產生新的管理員隨機密碼並顯示一次，舊密碼立即失效';

    public function handle()
    {
        // 32 是密碼欄位允許的最大長度，必定包含英文、數字與符號
        $password = Str::password(32);

        User::query()->updateOrCreate(['name' => 'administrator'], [
            'password' => Hash::make($password),
            // 讓先前的「自動登入」失效
            'remember_token' => Str::random(60)
        ]);

        $this->info('管理員帳號：administrator');
        $this->info('新密碼（只顯示這一次，請立即保存）：');
        // 密碼可能包含 < >，不能當成格式標籤處理
        $this->output->writeln($password, OutputInterface::OUTPUT_RAW);

        return self::SUCCESS;
    }
}
