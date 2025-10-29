<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Account;

class AccountSeeder extends Seeder
{
    public function run(): void
    {
        Account::create(['name' => 'Cash', 'balance' => 0]);
        Account::create(['name' => 'Bank', 'balance' => 0]);
    }
}
