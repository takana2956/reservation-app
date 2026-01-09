<script setup lang="ts">
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { Head, useForm } from "@inertiajs/vue3";
import PrimaryButton from "@/Components/PrimaryButton.vue";
import InputError from '@/Components/InputError.vue';


// カテゴリ一覧を受け取る
defineProps<{ categories: { id: number; name: string }[] }>();

const form = useForm({
    name: "",
    location: "",
    capacity: "",
    category_id: "",
    image: null,
});


const submit = () => {
    form.post(route("admin.facilities.store"));
};
</script>

<template>
    <Head title="施設登録" />
    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800">新施設の登録</h2>
        </template>

        <div class="py-12">
            <div
                class="max-w-2xl mx-auto sm:px-6 lg:px-8 bg-white p-6 shadow sm:rounded-lg">
                <form @submit.prevent="submit" class="space-y-4">
                    <div>
                        <label class="block font-bold mb-1">施設名</label>
                        <InputError :message="form.errors.name" class="mt-2" />
                        <input
                            type="text"
                            v-model="form.name"
                            class="w-full border-gray-300 rounded"
                            
                        />
                    </div>

                    <!-- 場所 -->
                    <div>
                        <label class="block font-bold mb-1">所在地</label>
                        <InputError :message="form.errors.location" class="mt-2" />
                        <input
                            type="text"
                            v-model="form.location"
                            class="w-full border-gray-300 rounded"
                            
                        />
                    </div>

                    <!-- 収容人数 -->
                    <div>
                        <label class="block font-bold mb-1">収容人数</label>
                        <InputError :message="form.errors.capacity" class="mt-2" />
                        <input
                            type="number"
                            v-model="form.capacity"
                            class="w-full border-gray-300 rounded"
                            
                        />
                    </div>

                    <!-- カテゴリ -->
                    <div>
                        <label class="block font-bold mb-1">カテゴリー</label>
                        <InputError :message="form.errors.category_id" class="mt-2" />
                        <select
                            v-model="form.category_id"
                            class="w-full border-gray-300 rounded"
                            
                        >
                            <option value="" disabled>選択してください</option>
                            <option
                                v-for="cat in categories"
                                :key="cat.id"
                                :value="cat.id"
                            >
                                {{ cat.name }}
                            </option>
                        </select>
                    </div>

                    <div>
                        <label class="block font-bold mb-1">施設画像</label>
                        <InputError :message="form.errors.image" class="mt-2" />
                        <input 
                            type="file" 
                            @input="form.image = $event.target.files[0]"
                            class="w-full border p-2 rounded bg-white"
                            accept="image/*"
                        >
                    </div>

                    <div class="flex justify-end mt-4">
                        <PrimaryButton :disabled="form.processing">
                            登録する
                        </PrimaryButton>
                    </div>
                </form>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
