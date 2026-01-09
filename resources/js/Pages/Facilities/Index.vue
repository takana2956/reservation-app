<script setup lang="ts">
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { Head, Link } from "@inertiajs/vue3";

// 1. 型定義
type Category = {
    id: number;
    name: string;
};

type Facility = {
    id: number;
    name: string;
    location: string;
    capacity: number;
    category: Category;
    image_path: string | null;
};

defineProps<{
    facilities: Facility[];
}>();

</script>

<template>
    <Head title="会議室を探す" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                会議室を選んで予約
            </h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <!-- グリッドレイアウト：スマホで1列、タブレットで2列、PCで3列 -->
                <div
                    class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6"
                >
                    <!-- v-forでカードを繰り返し表示 -->
                    <div
                        v-for="facility in facilities"
                        :key="facility.id"
                        class="bg-white overflow-hidden shadow-sm rounded-lg hover:shadow-md transition-shadow duration-300"
                    >
                        <!-- 画像エリア -->
                        <div class="h-48 w-full bg-gray-200 relative">
                            <img 
                                :src="facility.image_path 
                                    ? '/storage/' + facility.image_path 
                                    : 'storage/facilities/ dummy.png'" 
                                alt="施設画像" 
                                class="w-full h-full object-cover">
                            <!-- カテゴリバッジ -->
                            <span
                                class="absolute top-2 right-2 bg-blue-600 text-white text-xs px-2 py-1 rounded-full"
                            >
                                {{ facility.category.name }}
                            </span>
                        </div>

                        <!-- コンテンツエリア -->
                        <div class="p-5">
                            <h3 class="text-xl font-bold text-gray-800 mb-2">
                                {{ facility.name }}
                            </h3>

                            <div class="text-gray-600 text-sm mb-4 space-y-1">
                                <p>📍 場所: {{ facility.location }}</p>
                                <p>👥 収容人数: {{ facility.capacity }}名</p>
                            </div>

                            <!-- 予約ボタン（リンク） -->
                            <Link
                                :href="`/facilities/${facility.id}`"
                                class="block w-full text-center bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded transition duration-200"
                            >
                                詳細
                            </Link>
                        </div>
                    </div>
                </div>

                <!-- データがない時 -->
                <div
                    v-if="facilities.length === 0"
                    class="text-center py-10 text-gray-500"
                >
                    利用可能な会議室がありません。
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
