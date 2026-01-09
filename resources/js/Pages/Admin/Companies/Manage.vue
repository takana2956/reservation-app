<script setup lang="ts">
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { reactive, watch } from 'vue';
import debounce from 'lodash/debounce';

const props = defineProps<{
    companies: { data: any[], links: any[] },
    filters: { search: string }
}>();

const form = reactive({
    search: props.filters.search || '',
});

const search = debounce(() => {
    router.get(route('admin.companies.manage'), form, {
        preserveState: true, preserveScroll: true, replace: true,
    });
}, 300);

watch(() => form.search, () => search());

const deleteCompany = (id: number) => {
    if (confirm('本当に削除しますか？\n所属ユーザーがいる場合、エラーになることがあります。')) {
        router.delete(route('admin.companies.destroy', id));
    }
};
</script>

<template>
    <Head title="企業管理" />
    <AuthenticatedLayout>
        <template #header><h2 class="font-semibold text-xl text-gray-800">企業管理</h2></template>
        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                
                <!-- 検索＆新規登録ボタン -->
                <div class="bg-white p-4 shadow sm:rounded-lg mb-6 flex justify-between items-end">
                    <div class="w-1/2">
                        <label class="block text-sm font-bold mb-1">企業名検索</label>
                        <input type="text" v-model="form.search" class="w-full border-gray-300 rounded shadow-sm" placeholder="株式会社...">
                    </div>
                    <div>
                        <Link :href="route('admin.companies.create')" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                            + 新規登録
                        </Link>
                    </div>
                </div>

                <!-- テーブル -->
                <div class="bg-white shadow sm:rounded-lg overflow-hidden">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">企業名</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">所属人数</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">操作</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <tr v-for="company in companies.data" :key="company.id">
                                <td class="px-6 py-4">{{ company.id }}</td>
                                <td class="px-6 py-4 font-bold">{{ company.name }}</td>
                                <td class="px-6 py-4">{{ company.users_count }}人</td>
                                <td class="px-6 py-4 text-right space-x-2 text-sm">
                                    <Link :href="route('admin.companies.edit', company.id)" class="text-indigo-600 hover:text-indigo-900">編集</Link>
                                    <button @click="deleteCompany(company.id)" class="text-red-600 hover:text-red-900">削除</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- ページネーション -->
                <div class="mt-4 flex justify-center space-x-2">
                    <Link v-for="(link, key) in companies.links" :key="key" :href="link.url || '#'" v-html="link.label"
                        class="px-3 py-1 border rounded bg-white"
                        :class="{ 'bg-blue-500 text-white': link.active, 'opacity-50 pointer-events-none': !link.url }" />
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>