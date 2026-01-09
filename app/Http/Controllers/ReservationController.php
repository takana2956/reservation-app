<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\Reservation;
use App\Http\Requests\StoreReservationRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail; 
use App\Mail\ReservationCompleted;

class ReservationController extends Controller
{
    // 予約一覧を表示
    public function index()
    {
        $reservations = Reservation::with(['facility', 'user'])->get();

        return Inertia::render('Reservations/Index', [
            'reservations' => $reservations
        ]);
    }

    // ▼ 今回必要な「保存処理」
    public function store(StoreReservationRequest $request)
    {
        // バリデーション（重複チェックなど）を通過したデータだけがここに来ます

        $reservation = Reservation::create([
            'user_id' => Auth::id(), // ログイン中のユーザーID
            'facility_id' => $request->facility_id,
            'date' => $request->date,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
        ]);
        $reservation->load(['facility', 'user']);

        // ログインしているユーザーのメアドに送信
        Mail::to(Auth::user()->email)->send(new ReservationCompleted($reservation));

        // 保存したら元の画面に戻る
        return redirect()->back()->with('message', '予約が完了しました！');
    }

    public function destroy(Reservation $reservation)
    {
        // セキュリティチェック: 自分の予約じゃなかったらエラー(403)にする
        if ($reservation->user_id !== Auth::id()) {
            abort(403, '他人の予約は削除できません。');
        }

        $reservation->delete();

        return redirect()->back()->with('message', '予約をキャンセルしました。');
    }
}
