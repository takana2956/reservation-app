<script setup lang="ts">
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { Head } from "@inertiajs/vue3";
// ▼ Chart.js 関連の読み込み
import {
    Chart as ChartJS,
    Title,
    Tooltip,
    Legend,
    BarElement,
    CategoryScale,
    LinearScale,
} from "chart.js";
import { Bar } from "vue-chartjs";

// Chart.jsのプラグイン登録
ChartJS.register(
    CategoryScale,
    LinearScale,
    BarElement,
    Title,
    Tooltip,
    Legend
);

// コントローラーからデータを受け取る
const props = defineProps<{
    chartData?: {
        labels: string[];
        data: number[];
    };
}>();

// グラフの設定データ
const chartDataConfig = {
    labels: props.chartData?.labels || [],
    datasets: [
        {
            label: "予約件数（今日以降）",
            backgroundColor: "#3b82f6", // 青色
            data: props.chartData?.data || [],
        },
    ],
};

const chartOptions = {
    responsive: true,
    maintainAspectRatio: false,
};
</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Dashboard
            </h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <!-- 管理者のみグラフ表示 -->
                <div
                    v-if="$page.props.auth.user.role === 'admin'"
                    class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6"
                >
                    <h3 class="text-lg font-bold mb-4">施設別 予約状況</h3>
                        <a 
                            :href="route('admin.reservations.csv')"
                            class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 text-sm font-bold flex items-center"
                        >
                            <!-- ダウンロードアイコン（SVG） -->
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                            </svg>
                            CSV出力
                        </a>
                        <div class="h-64">
                            <!-- 高さ指定 -->
                            <Bar :data="chartDataConfig" :options="chartOptions" />
                        </div>
                </div>

                <!-- 一般ユーザー向けメッセージ -->
                <div
                    v-else
                    class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6"
                >
                    <div class="text-gray-900">
                        ようこそ！会議室予約システムへ。
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
