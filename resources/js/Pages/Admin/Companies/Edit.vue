<script setup lang="ts">
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm, Link } from '@inertiajs/vue3';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import InputError from '@/Components/InputError.vue';

const props = defineProps<{ company: { id: number, name: string } }>();
const form = useForm({ name: props.company.name });
const submit = () => form.put(route('admin.companies.update', props.company.id));
</script>

<template>
    <Head title="企業編集" />
    <AuthenticatedLayout>
        <template #header><h2 class="font-semibold text-xl text-gray-800">企業編集</h2></template>
        <div class="py-12">
            <div class="max-w-2xl mx-auto sm:px-6 lg:px-8 bg-white p-6 shadow sm:rounded-lg">
                <form @submit.prevent="submit" class="space-y-6">
                    <div>
                        <InputLabel value="企業名" />
                        <TextInput v-model="form.name" type="text" class="mt-1 block w-full" required />
                        <InputError :message="form.errors.name" class="mt-2" />
                    </div>
                    <div class="flex justify-between mt-4">
                        <Link :href="route('admin.companies.manage')" class="text-sm underline text-gray-600">戻る</Link>
                        <PrimaryButton :disabled="form.processing">更新する</PrimaryButton>
                    </div>
                </form>
            </div>
        </div>
    </AuthenticatedLayout>
</template>