<script setup lang="ts">
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';

// 1. 型定義（データベースの形に合わせる）
type User = {
    id: number;
    name: string;
}

type Facility = {
    id: number;
    name: string;
    location: string;
}

type Reservation = {
    id: number;
    reservation_date: string;
    start_time: string;
    end_time: string;
    user_id: number;
    facility_id: number;
    // リレーション（コントローラーのwithで取ってきたデータ）
    user: User;
    facility: Facility;
}

// 2. Laravelからデータを受け取る
defineProps<{
    reservations: Reservation[];
}>();
</script>

<template>
    <Head title="予約一覧" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">予約一覧</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        
                        <!-- テーブル表示 -->
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-gray-100 border-b">
                                    <th class="p-3">施設名</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="res in reservations" :key="res.id">
                                    <td class="border">{{ res.facility.name }}</td>
                                </tr>
                            </tbody>
                        </table>

                        <!-- データがない時の表示 -->
                        <div v-if="reservations.length === 0">
                            予約データがありません。
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>