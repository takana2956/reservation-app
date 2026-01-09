<script setup lang="ts">
import { ref, watch, reactive } from 'vue'; // ← watch, reactive を追加
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm, router } from '@inertiajs/vue3';
import DangerButton from '@/Components/DangerButton.vue';
// Breeze標準のコンポーネントを活用
import Modal from '@/Components/Modal.vue'; 
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import InputError from '@/Components/InputError.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';

// FullCalendar関連
import FullCalendar from '@fullcalendar/vue3';
import dayGridPlugin from '@fullcalendar/daygrid';
import timeGridPlugin from '@fullcalendar/timegrid';
import interactionPlugin from '@fullcalendar/interaction';
import jaLocale from '@fullcalendar/core/locales/ja';

// 型定義
type Facility = {
    id: number;
    name: string;
    location: string;
    capacity: number;
}

type CalendarEvent = {
    id: number;
    title: string;
    start: string;
    end: string;
    color: string;
}

const props = defineProps<{
    facility: Facility;
    events: CalendarEvent[];
}>();

// --- 予約フォームの準備 ---
const form = useForm({
    facility_id: props.facility.id,
    date: '',
    start_time: '',
    end_time: '',
});

// モーダルの開閉フラグ
const showModal = ref(false);
const showDetailModal = ref(false);
const selectedEvent = ref(null);

// --- カレンダーの設定 ---

const calendarOptions = reactive({
    plugins: [dayGridPlugin, timeGridPlugin, interactionPlugin],
    initialView: 'timeGridWeek',
    locale: jaLocale,
    headerToolbar: {
        left: 'prev,next today',
        center: 'title',
        right: 'timeGridWeek,timeGridDay'
    },
    events: props.events,
    allDaySlot: false,
    slotMinTime: '09:00:00',
    slotMaxTime: '21:00:00',
    height: 'auto',
    
    // ★ここが新機能：選択可能にする
    selectable: true, 
    selectMirror: true, // 選択中に影を表示
    
    // 範囲を選択した時の処理
    select: (info: any) => {
        // 選択された日時を取得してフォームに入れる
        // info.startStr は "2025-12-28T10:00:00+09:00" のような形式
        const startDate = new Date(info.start);
        const endDate = new Date(info.end);
        
        // 日付 (YYYY-MM-DD)
        form.date = startDate.toISOString().split('T')[0];
        
        // 開始時間 (HH:MM)
        form.start_time = startDate.toTimeString().slice(0, 5);
        
        // 終了時間 (HH:MM)
        form.end_time = endDate.toTimeString().slice(0, 5);
        
        showModal.value = true;
    },
    eventClick: (info: any) => {
        // クリックされた予約の情報をセット
        selectedEvent.value = {
            id: info.event.id,
            title: info.event.title,
            start: info.event.start, // 日付オブジェクト
            end: info.event.end,
            color: info.event.backgroundColor, // 色情報
            
            description: info.event.extendedProps.description, // コントローラーから送った詳細
            is_mine: info.event.extendedProps.is_mine,
        }
        
        // 詳細モーダルを開く
        showDetailModal.value = true;
    }
});

const deleteEvent = () => {
    if (!confirm('本当にこの予約をキャンセルしますか？')) return;

    // Inertiaのルーターを使って削除リクエストを送信
    router.delete(route('reservations.destroy', selectedEvent.value.id), {
        onSuccess: () => {
            showDetailModal.value = false; // モーダル閉じる
            alert('予約をキャンセルしました');
        },
        onError: () => {
            alert('削除に失敗しました');
        }
    });
}


// 時間を綺麗に表示する関数 (例: 10:00)
const formatTime = (dateObj: Date) => {
    return dateObj.toTimeString().slice(0, 5);
}

watch(() => props.events, (newEvents) => {
// 新しい予約データが届いたら、カレンダーにセットし直す
calendarOptions.events = newEvents;
}, { deep: true });



// 予約送信処理
const submitReservation = () => {
    form.post(route('reservations.store'), {
        onSuccess: () => {
            showModal.value = false;
            form.reset();
            alert('予約が完了しました！');
        },
        // ▼ ここ！！カッコの中に errors を入れてください
        onError: (errors) => {  
            console.error('エラー内容:', errors);
            
            // エラーメッセージを取り出してアラート表示
            // (errorsがない場合に落ちないようガードを入れています)
            if (errors) {
                const message = Object.values(errors).join('\n');
                alert('予約できませんでした。\n\n' + message);
            } else {
                alert('予期せぬエラーが発生しました。');
            }
        }
    });
}

const closeModal = () => {
    showModal.value = false;
    form.clearErrors(); // エラー表示も消す
}
</script>

<template>
    <Head :title="`${facility.name}の予約`" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ facility.name }} の予約
            </h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    
                    <div class="mb-4 p-4 bg-blue-50 text-blue-800 rounded-lg">
                        <p class="font-bold"> 予約方法</p>
                        <p class="text-sm">カレンダーの空いている時間をドラッグして選択してください。</p>
                    </div>

                    <!-- カレンダー本体 -->
                    <FullCalendar :options="calendarOptions" />
                </div>
            </div>
        </div>

        <!-- 予約確認モーダル -->
        <Modal :show="showModal" @close="closeModal">
            <div class="p-6">
                <h2 class="text-lg font-medium text-gray-900 mb-4">
                    以下の内容で予約しますか？
                </h2>

                <form @submit.prevent="submitReservation">
                    <!-- 日付 -->
                    <div class="mb-4">
                        <InputLabel value="予約日" />
                        <TextInput type="text" v-model="form.date" class="mt-1 block w-full bg-gray-100" readonly />
                        <InputError :message="form.errors.date" class="mt-2" />
                    </div>

                    <!-- 時間 -->
                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <InputLabel value="開始時間" />
                            <TextInput type="time" v-model="form.start_time" class="mt-1 block w-full" />
                            <InputError :message="form.errors.start_time" class="mt-2" />
                        </div>
                        <div>
                            <InputLabel value="終了時間" />
                            <TextInput type="time" v-model="form.end_time" class="mt-1 block w-full" />
                            <InputError :message="form.errors.end_time" class="mt-2" />
                        </div>
                    </div>

                    <!-- ボタン類 -->
                    <div class="mt-6 flex justify-end">
                        <SecondaryButton @click="closeModal" class="mr-3">
                            キャンセル
                        </SecondaryButton>
                        
                        <PrimaryButton 
                            :class="{ 'opacity-25': form.processing }" 
                            :disabled="form.processing"
                        >
                            予約を確定する
                        </PrimaryButton>
                    </div>
                </form>
            </div>
        </Modal>

        <Modal :show="showDetailModal" @close="showDetailModal = false">
            <div class="p-6" v-if="selectedEvent">
                <!-- タイトル帯 -->
                <h2 class="text-xl font-bold mb-4 flex items-center">
                    <span 
                        class="w-4 h-4 rounded-full mr-2 inline-block" 
                        :style="{ backgroundColor: selectedEvent.color }"
                    ></span>
                    {{ selectedEvent.title }}
                </h2>

                <div class="space-y-4 text-gray-700">
                    <!-- 詳細情報 -->
                    <div class="bg-gray-50 p-4 rounded-lg whitespace-pre-wrap">
                        {{ selectedEvent.description }}
                    </div>

                    <!-- 時間情報 -->
                    <div class="border-t pt-4">
                        <p class="font-bold">日時</p>
                        <p class="text-lg">
                            {{ selectedEvent.start.toLocaleDateString() }} 
                            <span class="font-mono ml-2">
                                {{ formatTime(selectedEvent.start) }} 〜 {{ formatTime(selectedEvent.end) }}
                            </span>
                        </p>
                    </div>
                </div>

                <!-- 閉じるボタン -->
                <div class="mt-6 flex justify-between"> <!-- justify-betweenで左右に離す -->
                    <!-- 左側：削除ボタン（自分の予約の時だけ表示） -->
                    <div v-if="selectedEvent.is_mine">
                        <DangerButton @click="deleteEvent">
                            予約をキャンセルする
                        </DangerButton>
                    </div>
                    <div v-else>
                        <!-- 他人の予約なら何も表示しない（空div） -->
                    </div>

                    <!-- 右側：閉じるボタン -->
                    <SecondaryButton @click="showDetailModal = false">
                        閉じる
                    </SecondaryButton>
                </div>
            </div>
        </Modal>

    </AuthenticatedLayout>
</template>

<style>
/* 選択時の色を見やすくする */
.fc-highlight {
    background: rgba(59, 130, 246, 0.3) !important;
}
</style>