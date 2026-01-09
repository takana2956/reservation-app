<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // もし既存のテーブルがあるなら一旦消して作り直す方が楽です
    Schema::dropIfExists('reservations');

    Schema::create('reservations', function (Blueprint $table) {
        $table->id();
        
        $table->date('date'); // 予約日 (2025-12-31)
        $table->time('start_time');       // 開始時間 (10:00)
        $table->time('end_time');         // 終了時間 (11:00)
        
        // 誰が、どの施設を
        $table->foreignId('user_id')->constrained()->cascadeOnDelete();
        $table->foreignId('facility_id')->constrained()->cascadeOnDelete();
        
        $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
