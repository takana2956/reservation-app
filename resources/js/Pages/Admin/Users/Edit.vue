<script setup lang="ts">
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm, Link } from '@inertiajs/vue3';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import InputError from '@/Components/InputError.vue';

const props = defineProps<{
    user: { id: number, name: string, email: string, role: string, company_id: number },
    companies: { id: number, name: string }[]
}>();

const form = useForm({
    name: props.user.name,
    email: props.user.email,
    password: '', // 初期値は空にする
    role: props.user.role,
    company_id: props.user.company_id,
});

const submit = () => {
    form.put(route('admin.users.update', props.user.id));
};
</script>

<template>
    <Head title="ユーザー編集" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800">ユーザー情報の編集</h2>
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

                    <!-- パスワード（任意） -->
                    <div>
                        <InputLabel value="パスワード（変更する場合のみ入力）" />
                        <TextInput v-model="form.password" type="password" class="mt-1 block w-full" placeholder="変更しない場合は空欄のまま" />
                        <InputError :message="form.errors.password" class="mt-2" />
                    </div>

                    <!-- 所属企業 -->
                    <div>
                        <InputLabel value="所属企業" />
                        <select v-model="form.company_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                            <option v-for="c in companies" :key="c.id" :value="c.id">{{ c.name }}</option>
                        </select>
                        <InputError :message="form.errors.company_id" class="mt-2" />
                    </div>

                    <!-- 権限 -->
                    <div>
                        <InputLabel value="権限" />
                        <select v-model="form.role" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                            <option value="user">一般ユーザー</option>
                            <option value="admin">管理者</option>
                        </select>
                        <InputError :message="form.errors.role" class="mt-2" />
                    </div>

                    <div class="flex items-center justify-between mt-4">
                        <Link :href="route('admin.users.manage')" class="text-gray-600 hover:text-gray-900 underline text-sm">
                            戻る
                        </Link>
                        <PrimaryButton :disabled="form.processing">更新する</PrimaryButton>
                    </div>
                </form>
            </div>
        </div>
    </AuthenticatedLayout>
</template>