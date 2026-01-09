<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;
use App\Models\Reservation;

class StoreReservationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'facility_id' => ['required', 'exists:facilities,id'],
            'date' => ['required', 'date', 'after_or_equal:today'], // 過去の日付はNG
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_at'], // 終了は開始より後
        ];
    }
    public function attributes(): array
    {
        return [
            'facility_id' => '施設ID',
            'date' => '予約日',
            'start_time' => '開始時間',
            'end_time' => '終了時間',
        ];
    }

    public function withValidator(Validator $validator)
    {
        $validator->after(function ($validator) {
            // もし基本的なバリデーションですでにエラーなら、重いDBチェックはしない
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            // 入力された値を取得
            $facilityId = $this->facility_id;
            $date = $this->date;
            $start = $this->start_time;
            $end = $this->end_time;

            // データベース検索：重複する予約があるか？
            // 条件: 「同じ部屋」かつ「同じ日」かつ「時間が重なっている」
            $exists = Reservation::where('facility_id', $facilityId)
                ->where('date', $date)
                ->where(function ($query) use ($start, $end) {
                    // 時間重複の判定ロジック
                    // 「既存の開始 < 新規の終了」 かつ 「既存の終了 > 新規の開始」
                    $query->where('start_time', '<', $end)
                        ->where('end_time', '>', $start);
                })
                ->exists(); // 存在するかチェック

            // もし存在したらエラーを出す
            if ($exists) {
                $validator->errors()->add('start_time', 'すでに予約が入っている時間帯です。');
            }
        });
    }
}
