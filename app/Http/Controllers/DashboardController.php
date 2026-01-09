<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\Facility;
use App\Models\Reservation;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DashboardController extends Controller
{
    public function index()
    {
        // 管理者の場合：全施設の予約状況を集計
        if (Auth::user()->role === 'admin') {
            // withCountを使うと 'reservations_count' という項目が自動で増えます
            $facilities = Facility::withCount(['reservations' => function ($query) {
                $query->where('date', '>=', now()->toDateString()); // 今日以降のみ
            }])->get();

            return Inertia::render('Dashboard', [
                'chartData' => [
                    'labels' => $facilities->pluck('name'), // 施設名のリスト
                    'data' => $facilities->pluck('reservations_count'), // 件数のリスト
                ]
            ]);
        }

        // 一般ユーザーの場合：自分の予約一覧などを出す（今回は空でOK）
        return Inertia::render('Dashboard');
    }

     public function downloadCsv()
    {
        // 管理者以外は弾く
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        // 1. レスポンスを生成
        return new StreamedResponse(function () {
            // 2. 出力バッファを開く
            $stream = fopen('php://output', 'w');

            // 3. 文字化け防止（BOMをつける：Excel対策）
            fwrite($stream, pack('C*', 0xEF, 0xBB, 0xBF));

            // 4. ヘッダー行を書き込む
            fputcsv($stream, [
                '予約ID',
                '施設名',
                '予約者名',
                '日付',
                '開始時間',
                '終了時間',
            ]);

            // 5. データを取得して書き込む（メモリ節約のため chunk を使う）
            // 今日以降の予約データを取得
            Reservation::with(['facility', 'user'])
                ->where('date', '>=', now()->toDateString())
                ->orderBy('date')
                ->chunk(100, function ($reservations) use ($stream) {
                    foreach ($reservations as $reservation) {
                        fputcsv($stream, [
                            $reservation->id,
                            $reservation->facility->name,
                            $reservation->user->name,
                            $reservation->date,
                            $reservation->start_at,
                            $reservation->end_at,
                        ]);
                    }
                });

            fclose($stream);
        }, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="reservations.csv"',
        ]);
    }
}