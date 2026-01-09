<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\Reservation; // ★追加: 予約モデルを使う

class ReservationCompleted extends Mailable
{
    use Queueable, SerializesModels;

    // メール本文で使うための予約データ変数
    public Reservation $reservation;

    // コンストラクタ（予約データを受け取る）
    public function __construct(Reservation $reservation)
    {
        $this->reservation = $reservation;
    }

    // 件名（Subject）の設定
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '【予約確定】ご予約ありがとうございます',
        );
    }

    // 本文（View）の設定
    public function content(): Content
    {
        return new Content(
            view: 'emails.reservation_completed', // 次のステップで作るファイル名
        );
    }
}