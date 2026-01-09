<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Company;
use Inertia\Inertia;
use App\Http\Requests\StoreUserRequest;
use Illuminate\Validation\Rule;

class AdminUserController extends Controller
{
    public function create()
    {
        $companies = Company::select('id', 'name')->get();

        return Inertia::render('Admin/Users/Create', [
            'companies' => $companies
        ]);
    }

    public function store(StoreUserRequest $request)
    {        
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password,
            'role' => $request->role,
            'company_id' =>  $request->company_id,
        ]);

        return redirect()->route('facilities.index')->with('message', 'ユーザーを作成しました');
    }

    public function manage(Request $request)
    {
        $search = $request->input('search');
        $role = $request->input('role');

        $users = User::with('company') // 企業名も取得
            ->when($search, function ($query, $search) {
                // 名前かメールアドレスで検索
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            })
            ->when($role, function ($query, $role) {
                $query->where('role', $role);
            })
            ->orderBy('id', 'desc')
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('Admin/Users/Manage', [
            'users' => $users,
            'filters' => $request->only(['search', 'role']),
        ]);
    }

    /**
     * ▼ 編集画面
     */
    public function edit(User $user)
    {
        return Inertia::render('Admin/Users/Edit', [
            'user' => $user,
            'companies' => Company::all(), // 企業プルダウン用
        ]);
    }

    /**
     * ▼ 更新処理（重要）
     */
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            // メールアドレス: 他の人のメアドとは被ってはいけないが、自分自身(ignore)はOK
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'role' => 'required|in:admin,user',
            'company_id' => 'required|exists:companies,id',
            // パスワード: nullable（空でもOK）にする
            'password' => 'nullable|string|min:8',
        ]);

        // パスワードの入力がある場合のみ、ハッシュ化して配列に入れる
        if (filled($request->password)) {
            $validated['password'] = Hash::make($request->password);
        } else {
            // 入力がなければ配列から削除（更新しない）
            unset($validated['password']);
        }

        $user->update($validated);

        return redirect()->route('admin.users.manage')
            ->with('message', 'ユーザー情報を更新しました');
    }

    /**
     * ▼ 削除処理
     */
    public function destroy(User $user)
    {
        // 自分自身を消さないようにするガード
        if ($user->id === auth()->id()) {
            return back()->withErrors(['message' => '自分自身は削除できません']);
        }

        $user->delete();

        return redirect()->route('admin.users.manage')
            ->with('message', 'ユーザーを削除しました');
    }

}
