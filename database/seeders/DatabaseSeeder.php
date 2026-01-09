<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Company;
use App\Models\Category;
use App\Models\Facility;
use App\Models\Reservation;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;


class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. 企業を作成
    $company = Company::create(['name' => '株式会社テック']);

    // 2. ログイン用ユーザーを作成 (テスト太郎)
    $mainUser = User::create([
        'name' => 'テスト太郎',
        'email' => 'test@example.com',
        'password' => Hash::make('password'),
        'company_id' => $company->id,
    ]);

    // ★ダミーユーザーをあと9人作っておく（賑やかしのため）
    $otherUsers = User::factory(9)->create(['company_id' => $company->id]);
    // 全ユーザーをひとまとめにする
    $allUsers = $otherUsers->push($mainUser);


    // 3. カテゴリー作成
    $cat1 = Category::create(['name' => '会議室']);
    
    // 4. 施設作成（会議室A, 大会議室）
    $facility1 = Facility::create([
        'name' => '会議室A',
        'location' => '1F',
        'capacity' => 10,
        'category_id' => $cat1->id,
    ]);
    
    $facility2 = Facility::create([
        'name' => '大会議室',
        'location' => '2F',
        'capacity' => 50,
        'category_id' => $cat1->id,
    ]);
    
    $facilities = collect([$facility1, $facility2]);

    // ==========================================
    // 5. ランダム予約を100件作成！
    // ==========================================
    
    // recycle()を使うと、上で作ったユーザーと施設の中からランダムに選んでくれます
    Reservation::factory(100)
        ->recycle($allUsers)     // 既存の10人の誰かから選ぶ
        ->recycle($facilities)   // 既存の2つの部屋から選ぶ
        ->create();

    }

    
}
