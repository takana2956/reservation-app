<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Facility;
use App\Models\Reservation;
use Inertia\Inertia;
use App\Http\Requests\StoreFacilityRequest;
use App\Http\Requests\UpdateFacilityRequest;
use Illuminate\Support\Facades\Storage; // 画像削除用
use Illuminate\Support\Facades\Auth;
use App\Models\Category;

class FacilityController extends Controller
{
    public function index()
    {
        // 施設一覧を取得（カテゴリ情報も一緒に）
        $facilities = Facility::with('category')->get();
        return Inertia::render('Facilities/Index', [
            'facilities' => $facilities
        ]);
    }

    public function show(Facility $facility)
    {
        $currentUserId = Auth::id();

        $reservations = $facility->reservations()
            ->with('user')
            ->where('date', '>=', now()->toDateString())
            ->get()
            ->map(function ($reservation) use ($currentUserId) {
                $isMyReservation = $reservation->user_id === $currentUserId;

                $description = $isMyReservation
                    ? "あなたの予約です\n時間: " . substr($reservation->start_time, 0, 5) . "〜"
                    : "予約者: " . $reservation->user->name;

                return [
                    'id' => $reservation->id,
                    'title' => $isMyReservation ? '自分の予約' : '予約済',
                    'start' => $reservation->date . 'T' . $reservation->start_time,
                    'end' => $reservation->date . 'T' . $reservation->end_time,
                    // 自分 = 青 , 他人 = グレー 
                    'color' => $isMyReservation ? '#3b82f6' : '#9ca3af',

                    'extendedProps' => [
                        'description' => $description,
                        'is_mine' => $isMyReservation, // ← trueなら自分、falseなら他人
                    ],
                ];
            });
        // dd($reservations);
        return Inertia::render('Facilities/Show', [
            'facility' => $facility,
            'events' => $reservations, // カレンダー用データ
        ]);
    }

    public function store(StoreFacilityRequest $request)
    {
         // 1. バリデーション済みのデータを取得
        $data = $request->validated();

        // 2. 画像がアップロードされていたら保存処理
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('facilities', 'public');
            $data['image_path'] = $path;
        }

        // 3. データベースに保存
        Facility::create($data);

        return redirect()->route('facilities.index')->with('message', '施設を作成しました');
    }

    public function create()
    {
        // カテゴリー選択肢をVueに渡す
        $categories = Category::all();
        
        return Inertia::render('Facilities/Create', [
            'categories' => $categories
        ]);
    }


    public function manage(Request $request)
    {
        // 検索クエリの取得
        $search = $request->input('search');
        $categoryId = $request->input('category_id');

        // データの取得（検索ロジック）
        $facilities = Facility::with('category')
            ->when($search, function ($query, $search) {
                // 名前または場所であいまい検索
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%");
            })
            ->when($categoryId, function ($query, $categoryId) {
                // カテゴリーで絞り込み
                $query->where('category_id', $categoryId);
            })
            ->orderBy('id', 'desc') // 新しい順
            ->paginate(10) // 10件ずつページネーション
            ->withQueryString(); // ページ移動しても検索条件を維持

        // カテゴリー一覧（検索用プルダウン）
        $categories = Category::all();

        return Inertia::render('Admin/Facilities/Manage', [
            'facilities' => $facilities,
            'categories' => $categories,
            // 現在の検索条件を画面に返す（フォームに入れたままにするため）
            'filters' => $request->only(['search', 'category_id']),
        ]);
    }

    /**
     * ▼ 削除機能
     */
    public function destroy(Facility $facility)
    {
        $facility->delete();
        
        // 削除後は管理画面に戻る
        return redirect()->route('admin.facilities.manage')
            ->with('message', '施設を削除しました');
    }

    public function edit(Facility $facility)
    {
        // カテゴリー一覧も渡す（プルダウン用）
        $categories = Category::all();

        return Inertia::render('Admin/Facilities/Edit', [
            'facility' => $facility,
            'categories' => $categories,
        ]);
    }

    /**
     * 更新処理
     */
    public function update(UpdateFacilityRequest $request, Facility $facility)
    {
        $data = $request->validated();

        // 画像がアップロードされた場合のみ処理する
        if ($request->hasFile('image')) {
            
            // 1. 古い画像があれば削除する（ゴミを残さない）
            if ($facility->image_path) {
                Storage::disk('public')->delete($facility->image_path);
            }

            // 2. 新しい画像を保存してパスを上書き
            $path = $request->file('image')->store('facilities', 'public');
            $data['image_path'] = $path;
        } else {
            // 画像がない場合は、image_path を更新しない（DBの値を維持する）
            // validated() には image=null が入っている可能性があるので、それを除外
            unset($data['image']);
        }

        $facility->update($data);

        return redirect()->route('admin.facilities.manage')
            ->with('message', '施設情報を更新しました');
    }
}
