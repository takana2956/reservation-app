<script setup lang="ts">
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { Head, useForm, Link } from "@inertiajs/vue3";
import PrimaryButton from "@/Components/PrimaryButton.vue";
import InputLabel from "@/Components/InputLabel.vue";
import TextInput from "@/Components/TextInput.vue";
import InputError from "@/Components/InputError.vue";

// コントローラーから受け取るデータ
const props = defineProps<{
    facility: {
        id: number;
        name: string;
        location: string;
        capacity: number;
        category_id: number;
        image_path: string | null;
    };
    categories: { id: number; name: string }[];
}>();

// 初期値に props.facility のデータを入れる
const form = useForm({
    _method: "put",
    name: props.facility.name,
    location: props.facility.location,
    capacity: props.facility.capacity,
    category_id: props.facility.category_id,
    image: null,
});

const submit = () => {
    form.post(route("admin.facilities.update", props.facility.id));
};
</script>

<template>
    <Head title="施設編集" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800">施設情報の編集</h2>
        </template>

        <div class="py-12">
            <div
                class="max-w-2xl mx-auto sm:px-6 lg:px-8 bg-white p-6 shadow sm:rounded-lg"
            >
                <form @submit.prevent="submit" class="space-y-6">
                    <!-- 施設名 -->
                    <div>
                        <InputLabel value="施設名" />
                        <TextInput
                            v-model="form.name"
                            type="text"
                            class="mt-1 block w-full"
                            required
                        />
                        <InputError :message="form.errors.name" class="mt-2" />
                    </div>

                    <!-- 場所 -->
                    <div>
                        <InputLabel value="場所" />
                        <TextInput
                            v-model="form.location"
                            type="text"
                            class="mt-1 block w-full"
                            required
                        />
                        <InputError
                            :message="form.errors.location"
                            class="mt-2"
                        />
                    </div>

                    <!-- 収容人数 -->
                    <div>
                        <InputLabel value="収容人数" />
                        <TextInput
                            v-model="form.capacity"
                            type="number"
                            class="mt-1 block w-full"
                            required
                        />
                        <InputError
                            :message="form.errors.capacity"
                            class="mt-2"
                        />
                    </div>

                    <!-- カテゴリー -->
                    <div>
                        <InputLabel value="カテゴリー" />
                        <select
                            v-model="form.category_id"
                            class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                            required
                        >
                            <option
                                v-for="cat in categories"
                                :key="cat.id"
                                :value="cat.id"
                            >
                                {{ cat.name }}
                            </option>
                        </select>
                        <InputError
                            :message="form.errors.category_id"
                            class="mt-2"
                        />
                    </div>

                    <div>
                        <label class="block font-bold mb-1"
                            >施設画像（変更する場合のみ）</label
                        >

                        <!-- 現在の画像を表示（あれば） -->
                        <div v-if="props.facility.image_path" class="mb-2">
                            <img
                                :src="`/storage/${props.facility.image_path}`"
                                class="w-32 h-32 object-cover rounded border"
                            />
                            <p class="text-xs text-gray-500">現在の画像</p>
                        </div>

                        <input
                            type="file"
                            @input="form.image = $event.target.files[0]"
                            class="w-full border p-2 rounded bg-white"
                            accept="image/*"
                        />
                        <InputError :message="form.errors.image" class="mt-2" />
                    </div>

                    <!-- ボタンエリア -->
                    <div class="flex items-center justify-between mt-4">
                        <!-- 戻るボタン -->
                        <Link
                            :href="route('admin.facilities.manage')"
                            class="text-gray-600 hover:text-gray-900 underline text-sm"
                        >
                            キャンセルして戻る
                        </Link>

                        <PrimaryButton
                            :class="{ 'opacity-25': form.processing }"
                            :disabled="form.processing"
                        >
                            更新する
                        </PrimaryButton>
                    </div>
                </form>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
