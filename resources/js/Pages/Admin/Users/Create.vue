<script setup lang="ts">
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import InputError from '@/Components/InputError.vue';

// ★コントローラーから受け取るデータの型定義
defineProps<{
    companies: { id: number, name: string }[]
}>();

const form = useForm({
    name: '',
    email: '',
    password: '',
    role: 'user', // デフォルトは一般ユーザー
    company_id: '', // ★ここを選択されたIDが入るようにする
});

const submit = () => {
    form.post(route('admin.users.store'));
};
</script>

<template>
    <Head title="ユーザー登録" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                新規ユーザー登録
            </h2>
        </template>

        <div class="py-12">
            <div class="max-w-2xl mx-auto sm:px-6 lg:px-8 bg-white p-6 shadow sm:rounded-lg">
                
                <form @submit.prevent="submit" class="space-y-6">
                    
                    <!-- 名前 -->
                    <div>
                        <InputLabel value="名前" />
                        <TextInput v-model="form.name" type="text" class="mt-1 block w-full" required />
                        <InputError :message="form.errors.name" class="mt-2" />
                    </div>

                    <!-- メールアドレス -->
                    <div>
                        <InputLabel value="メールアドレス" />
                        <TextInput v-model="form.email" type="email" class="mt-1 block w-full" required />
                        <InputError :message="form.errors.email" class="mt-2" />
                    </div>

                    <!-- パスワード -->
                    <div>
                        <InputLabel value="パスワード" />
                        <TextInput v-model="form.password" type="password" class="mt-1 block w-full" required />
                        <InputError :message="form.errors.password" class="mt-2" />
                    </div>

                    <!-- ★ここが追加：所属企業プルダウン -->
                    <div>
                        <InputLabel value="所属企業" />
                        <select 
                            v-model="form.company_id" 
                            class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                            required
                        >
                            <option value="" disabled>企業を選択してください</option>
                            <option v-for="company in companies" :key="company.id" :value="company.id">
                                {{ company.name }}
                            </option>
                        </select>
                        <InputError :message="form.errors.company_id" class="mt-2" />
                    </div>

                    <!-- 権限 -->
                    <div>
                        <InputLabel value="権限" />
                        <select 
                            v-model="form.role" 
                            class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                        >
                            <option value="user">一般ユーザー</option>
                            <option value="admin">管理者</option>
                        </select>
                        <InputError :message="form.errors.role" class="mt-2" />
                    </div>

                    <!-- 登録ボタン -->
                    <div class="flex justify-end">
                        <PrimaryButton :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
                            登録する
                        </PrimaryButton>
                    </div>
                </form>

            </div>
        </div>
    </AuthenticatedLayout>
</template>