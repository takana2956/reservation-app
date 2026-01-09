<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: sans-serif; color: #333; }
        .container { padding: 20px; }
        .details { background-color: #f3f4f6; padding: 15px; border-radius: 5px; }
    </style>
</head>
<body>
    <div class="container">
        <h2>{{ $reservation->user->name }} 様</h2>
        
        <p>いつもご利用ありがとうございます。<br>
        以下の内容でご予約を承りました。</p>

        <div class="details">
            <p><strong>■ 施設名:</strong> {{ $reservation->facility->name }}</p>
            <p><strong>■ ご予約日:</strong> {{ $reservation->date }}</p>
            <p><strong>■ 時間:</strong> {{ substr($reservation->start_time, 0, 5) }} 〜 {{ substr($reservation->end_time, 0, 5) }}</p>
        </div>

        <p>当日はお気をつけてお越しください。</p>
        <hr>
        <p><small>※このメールは自動送信されています。</small></p>
    </div>
</body>
</html>