<script setup lang="ts">
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
// ▼ watch を追加
import { reactive, watch } from 'vue';
import Pagination from '@/Components/Pagination.vue';
// ▼ lodash から debounce（遅延実行）を読み込み
import debounce from 'lodash/debounce';

// ... (型定義や props は前回のままでOK) ...
type Category = { id: number, name: string };
type Facility = {
    id: number,
    name: string,
    location: string,
    capacity: number,
    category: Category
};

const props = defineProps<{
    facilities: { data: Facility[], links: any[] },
    categories: Category[],
    filters: { search: string, category_id: string }
}>();

const form = reactive({
    search: props.filters.search || '',
    category_id: props.filters.category_id || '',
});

// ▼▼▼ Ajax検索のキモ（ここを書き換え） ▼▼▼

// 検索処理（中身は router.get ですが、InertiaがAjaxで部分更新してくれます）
const performSearch = debounce(() => {
    router.get(route('admin.facilities.manage'), form, {
        preserveState: true,  // 入力中の文字などを消さない
        preserveScroll: true, // スクロール位置を動かさない
        replace: true,        // ブラウザの「戻る」履歴を汚さない
        only: ['facilities'], // 施設データだけを更新して軽くする
    });
}, 300); // 300ミリ秒待ってから実行

// フォームの値（検索ワードやカテゴリ）が変わったら自動で実行
watch(
    () => [form.search, form.category_id], 
    () => {
        performSearch();
    }
);

// 削除機能（前回と同じ）
const deleteFacility = (id: number) => {
    if (confirm('本当に削除しますか？')) {
        router.delete(route('admin.facilities.destroy', id), {
            preserveScroll: true,
        });
    }
};
</script>

<template>
    <Head title="施設管理" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800">施設検索・管理</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                
                <!-- 検索エリア -->
                <div class="bg-white p-4 shadow sm:rounded-lg mb-6 flex flex-wrap gap-4 items-end">
                    
                    <!-- キーワード検索 -->
                    <div class="flex-1 min-w-[200px]">
                        <label class="block text-sm font-bold mb-1">キーワード</label>
                        <input 
                            type="text" 
                            v-model="form.search" 
                            class="w-full border-gray-300 rounded shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                            placeholder="施設名・場所を入力..."
                        >
                    </div>

                    <!-- カテゴリ絞り込み -->
                    <div class="w-48">
                        <label class="block text-sm font-bold mb-1">カテゴリー</label>
                        <select 
                            v-model="form.category_id" 
                            class="w-full border-gray-300 rounded shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                        >
                            <option value="">すべて</option>
                            <option v-for="cat in categories" :key="cat.id" :value="cat.id">
                                {{ cat.name }}
                            </option>
                        </select>
                    </div>
                    
                    <!-- ★検索ボタンは削除しました（自動で反映されるため） -->
                </div>

                <!-- 結果一覧テーブル（前回と同じ） -->
                <div class="bg-white shadow sm:rounded-lg overflow-hidden relative">
                    <!-- 通信中だけ少し薄くするなどの演出も可能 -->
                    <table class="min-w-full divide-y divide-gray-200">
                        <!-- ... thead, tbody は前回のコードそのまま ... -->
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">施設名</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">カテゴリー</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">場所/人数</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">操作</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <tr v-for="facility in facilities.data" :key="facility.id">
                                <td class="px-6 py-4">{{ facility.id }}</td>
                                <td class="px-6 py-4 font-bold">{{ facility.name }}</td>
                                <td class="px-6 py-4">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                        {{ facility.category.name }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-500">
                                    {{ facility.location }} / {{ facility.capacity }}人
                                </td>
                                <td class="px-6 py-4 text-right text-sm space-x-2">
                                    <Link :href="route('admin.facilities.edit', facility.id)" class="text-indigo-600 hover:text-indigo-900">編集</Link>
                                    <button @click="deleteFacility(facility.id)" class="text-red-600 hover:text-red-900">削除</button>
                                </td>
                            </tr>
                            <tr v-if="facilities.data.length === 0">
                                <td colspan="5" class="px-6 py-10 text-center text-gray-500">
                                    見つかりませんでした。
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- ページネーション -->
                <div class="mt-4 flex justify-center space-x-2">
                    <Link 
                        v-for="(link, key) in facilities.links" 
                        :key="key"
                        :href="link.url || '#'"
                        v-html="link.label"
                        class="px-3 py-1 border rounded bg-white"
                        :class="{ 'bg-blue-500 text-white': link.active, 'opacity-50 pointer-events-none': !link.url }"
                    />
                </div>

            </div>
        </div>
    </AuthenticatedLayout>
</template>