<?php

namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AdminCompanyController extends Controller
{
    /**
     * 検索・一覧画面 (Ajax対応)
     */
    public function manage(Request $request)
    {
        $search = $request->input('search');

        $companies = Company::query()
            ->when($search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%");
            })
            ->withCount('users') // 所属人数も表示すると便利
            ->orderBy('id', 'desc')
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('Admin/Companies/Manage', [
            'companies' => $companies,
            'filters' => $request->only(['search']),
        ]);
    }

    /**
     * 作成画面
     */
    public function create()
    {
        return Inertia::render('Admin/Companies/Create');
    }

    /**
     * 保存処理
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:companies',
        ]);

        Company::create($validated);

        return redirect()->route('admin.companies.manage')
            ->with('message', '企業を登録しました');
    }

    /**
     * 編集画面
     */
    public function edit(Company $company)
    {
        return Inertia::render('Admin/Companies/Edit', [
            'company' => $company
        ]);
    }

    /**
     * 更新処理
     */
    public function update(Request $request, Company $company)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:companies,name,' . $company->id,
        ]);

        $company->update($validated);

        return redirect()->route('admin.companies.manage')
            ->with('message', '企業情報を更新しました');
    }

    /**
     * 削除処理
     */
    public function destroy(Company $company)
    {
        // 所属ユーザーがいる場合は削除できないようにする等のチェックを入れても良い
        try {
            $company->delete();
        } catch (\Exception $e) {
            return back()->withErrors(['error' => '所属ユーザーがいるため削除できません']);
        }

        return redirect()->route('admin.companies.manage')
            ->with('message', '企業を削除しました');
    }
}