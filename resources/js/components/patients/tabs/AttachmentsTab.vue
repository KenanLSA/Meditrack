<template>
    <div class="space-y-6">
        <header
            class="flex items-center justify-between rounded-2xl border border-slate-200 bg-white p-6 shadow-sm"
        >
            <div>
                <p class="mb-1 text-sm font-medium uppercase tracking-wide text-slate-500">
                    Patient Documents
                </p>
                <h1 class="text-2xl font-bold text-slate-900">
                    Attachments
                </h1>
                <p class="mt-1 text-sm text-slate-500">
                    Upload and manage patient-related files and supporting documents.
                </p>
            </div>

            <Button
                v-if="!create"
                @click="create = true"
                class="rounded-xl"
            >
                <Plus class="mr-2 h-4 w-4" />
                Add Attachment
            </Button>
        </header>

        <!-- LIST VIEW -->
        <div v-if="!create" class="space-y-6">
            <div
                v-if="attachments.length === 0"
                class="rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center shadow-sm"
            >
                <h4 class="text-base font-semibold text-slate-800">
                    No attachments available
                </h4>
                <p class="mt-2 text-sm text-slate-500">
                    This patient does not have any uploaded attachments yet.
                </p>
            </div>

            <div
                v-else
                class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm"
            >
                <div class="border-b border-slate-200 bg-slate-50 px-6 py-5">
                    <h2 class="text-lg font-semibold text-slate-900">
                        Attachment List
                    </h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Uploaded files available for download.
                    </p>
                </div>

                <div class="divide-y divide-slate-200">
                    <div
                        v-for="att in attachments"
                        :key="att.id"
                        class="flex flex-col gap-3 px-6 py-4 md:flex-row md:items-center md:justify-between"
                    >
                        <div class="min-w-0">
                            <p class="truncate font-medium text-slate-900">
                                {{ att.title || '-' }}
                            </p>
                            <p class="mt-1 truncate text-sm text-slate-500">
                                {{ getFilename(att.path) }}
                            </p>
                        </div>

                        <a
                            :href="`/api/v1/patients/${props.patientId}/attachments/${att.id}/download`"
                            download
                            class="inline-flex shrink-0 items-center rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm font-medium text-deep-sea transition hover:bg-slate-50"
                        >
                            Download
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- CREATE VIEW -->
        <form
            v-else
            @submit.prevent="handleSubmit"
            method="post"
            class="max-w-2xl rounded-2xl border border-slate-200 bg-white p-6 shadow-sm"
        >
            <div class="space-y-6">
                <div>
                    <p class="mb-1 text-sm font-medium uppercase tracking-wide text-slate-500">
                        Upload
                    </p>
                    <h2 class="text-xl font-bold text-slate-900">
                        Add New Attachment
                    </h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Add a title and choose a file to upload.
                    </p>
                </div>

                <div>
                    <label
                        for="file_title"
                        class="mb-2 block text-sm font-semibold text-slate-700"
                    >
                        Title
                    </label>
                    <input
                        id="file_title"
                        v-model="title"
                        type="text"
                        placeholder="Enter attachment title"
                        class="h-11 w-full rounded-xl border border-slate-300 bg-white px-4 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-deep-sea focus:ring-4 focus:ring-slate-200"
                    />
                </div>

                <div>
                    <label
                        for="attachment"
                        class="mb-2 block text-sm font-semibold text-slate-700"
                    >
                        Attachment
                    </label>

                    <div
                        class="rounded-2xl border border-dashed border-slate-300 bg-slate-50 p-4"
                    >
                        <input
                            id="attachment"
                            type="file"
                            accept=".pdf,.jpg,.jpeg,.png,.docx,.xlsx"
                            name="attachment"
                            @change="onFileChange"
                            class="block w-full text-sm text-slate-600 file:mr-4 file:rounded-lg file:border-0 file:bg-deep-sea file:px-4 file:py-2 file:text-sm file:font-medium file:text-white hover:file:opacity-95"
                        />

                        <p class="mt-3 text-xs text-slate-500">
                            Supported formats: PDF, JPG, PNG, DOCX, XLSX
                        </p>

                        <p
                            v-if="file"
                            class="mt-2 text-sm font-medium text-slate-800"
                        >
                            Selected: {{ file.name }}
                        </p>
                    </div>
                </div>

                <div class="flex justify-end gap-3 pt-2">
                    <Button
                        type="button"
                        @click="handleCancel"
                        variant="outline"
                        class="rounded-xl"
                    >
                        Cancel
                    </Button>
                    <Button type="submit" class="rounded-xl">
                        Save Attachment
                    </Button>
                </div>
            </div>
        </form>
    </div>
</template>

<script setup lang="ts">
import { Button } from '@/components/ui/button';
import axios from 'axios';
import { Plus } from 'lucide-vue-next';
import { onMounted, ref } from 'vue';

interface AttachmentItem {
    id: number;
    title: string;
    path: string;
}

const props = defineProps<{
    patientId?: number;
}>();

const attachments = ref<AttachmentItem[]>([]);
const file = ref<File | null>(null);
const title = ref('');
const create = ref(false);

const onFileChange = (e: Event) => {
    const target = e.target as HTMLInputElement;
    file.value = target.files?.[0] || null;
};

const getFilename = (path?: string) => {
    if (!path) return '-';
    const parts = String(path).split('/');
    return parts[parts.length - 1] || '-';
};

const refresh = async () => {
    if (!props.patientId) return;

    attachments.value = (
        await axios.get(`/api/v1/patients/${props.patientId}/attachments`)
    ).data;
};

const resetForm = () => {
    file.value = null;
    title.value = '';
};

const handleCancel = () => {
    resetForm();
    create.value = false;
};

const handleSubmit = async () => {
    const formData = new FormData();

    if (file.value) {
        formData.append('file', file.value);
    }

    formData.append('title', title.value);

    await axios.post(
        `/api/v1/patients/${props.patientId}/attachments/upload`,
        formData,
        {
            headers: {
                'Content-Type': 'multipart/form-data',
            },
        }
    );

    resetForm();
    create.value = false;
    await refresh();
};

onMounted(refresh);
</script>