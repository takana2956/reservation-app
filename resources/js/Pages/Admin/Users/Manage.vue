<script setup lang="ts">
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { reactive, watch } from 'vue';
import debounce from 'lodash/debounce';

const props = defineProps<{
    users: { data: any[], links: any[] },
    filters: { search: string, role: string }
}>();

const form = reactive({
    search: props.filters.search || '',
    role: props.filters.role || '',
});

const search = debounce(() => {
    router.get(route('admin.users.manage'), form, {
        preserveState: true, preserveScroll: true, replace: true,
    });
}, 300);

watch(() => [form.search, form.role], () => search());

const deleteUser = (id: number) => {
    if (confirm('本当に削除しますか？')) {
        router.delete(route('admin.users.destroy', id));
    }
};
</script>

<template>
    <Head title="ユーザー管理" />
    <AuthenticatedLayout>
        <template #header><h2 class="font-semibold text-xl text-gray-800">ユーザー管理</h2></template>
        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                
                <!-- 検索バー -->
                <div class="bg-white p-4 shadow sm:rounded-lg mb-6 flex gap-4 items-end">
                    <div class="flex-1">
                        <label class="block text-sm font-bold mb-1">キーワード (名前・Email)</label>
                        <input type="text" v-model="form.search" class="w-full border-gray-300 rounded shadow-sm" placeholder="検索...">
                    </div>
                    <div class="w-48">
                        <label class="block text-sm font-bold mb-1">権限</label>
                        <select v-model="form.role" class="w-full border-gray-300 rounded shadow-sm">
                            <option value="">すべて</option>
                            <option value="admin">管理者</option>
                            <option value="user">一般ユーザー</option>
                        </select>
                    </div>
                </div>

                <!-- テーブル -->
                <div class="bg-white shadow sm:rounded-lg overflow-hidden">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">名前</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">企業</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">権限</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">操作</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <tr v-for="user in users.data" :key="user.id">
                                <td class="px-6 py-4">{{ user.id }}</td>
                                <td class="px-6 py-4 font-bold">{{ user.name }}</td>
                                <td class="px-6 py-4">{{ user.email }}</td>
                                <td class="px-6 py-4">{{ user.company?.name ?? '未所属' }}</td>
                                <td class="px-6 py-4">
                                    <span v-if="user.role === 'admin'" class="bg-red-100 text-red-800 px-2 rounded-full text-xs">管理者</span>
                                    <span v-else class="bg-gray-100 text-gray-800 px-2 rounded-full text-xs">一般</span>
                                </td>
                                <td class="px-6 py-4 text-right space-x-2 text-sm">
                                    <Link :href="route('admin.users.edit', user.id)" class="text-indigo-600 hover:text-indigo-900">編集</Link>
                                    <button @click="deleteUser(user.id)" class="text-red-600 hover:text-red-900">削除</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- ページネーション -->
                <div class="mt-4 flex justify-center space-x-2">
                    <Link v-for="(link, key) in users.links" :key="key" :href="link.url || '#'" v-html="link.label"
                        class="px-3 py-1 border rounded bg-white"
                        :class="{ 'bg-blue-500 text-white': link.active, 'opacity-50 pointer-events-none': !link.url }" />
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>