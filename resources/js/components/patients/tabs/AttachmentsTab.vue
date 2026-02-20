<template>
    <div class="size-full max-w-full [&_h5]:text-mirage [&_h5]:text-sm [&_h5]:font-semibold flex flex-col gap-6">
        <header class="flex justify-between items-center">
            <h4 class="font-semibold text-lg">Attachments</h4>
            <Button v-if="!create" @click="create = true">
                <Plus />
            </Button>
        </header>
        <div v-if="!create" class="size-full">
            <h4 v-if="attachments.length === 0">No Attachment for the moment</h4>
            <ul v-else>
                <li v-for="att in attachments" :key="att['id']">
                    <a :href="`/api/v1/patients/${props.patientId}/attachments/${att['id']}/download`" download>
                        {{ att['title'] }} -- {{ String(att['path']).split('/')[2] }}
                    </a>
                </li>
            </ul>
        </div>
        <form v-else @submit.prevent="handleSubmit" method="post" class="h-full w-[50%] flex flex-col gap-6">
            <h1 class="border-none text-md font-semibold">Add New Attachment</h1>
            <div class="form-group">
                <label for="file_title">Title</label>
                <input type="text" id="file_title" v-model="title">
            </div>

            <div class="form-group">
                <label for="attachment">Attachment</label>
                <input type="file" accept=".pdf,.jpg,.jpeg,.png,.docx,.xlx" name="attachment" id="attachment"
                    @change="onFileChange" class="bg-aliceblue">
            </div>

            <div class="mt-auto flex gap-2">
                <Button @click="create = false" class="ml-auto" variant="outline">Cancel</Button>
                <Button type="submit">Save</Button>
            </div>
        </form>
    </div>
</template>

<script setup lang="ts">
import { Button } from '@/components/ui/button';
import axios from 'axios';
import { Plus } from 'lucide-vue-next';
import { onMounted, ref } from 'vue';

const props = defineProps<{
    patientId?: number
}>()

const attachments = ref([])
const file = ref<File | null>(null)
const title = ref<string>('');

const create = ref<boolean>(false)

const onFileChange = (e: Event) => {
    const target = e.target as HTMLInputElement;
    file.value = target.files?.[0] || null
}

const refresh = async () => {
    if (props.patientId)
        attachments.value = (await axios.get(`/api/v1/patients/${props.patientId}/attachments`)).data
}

onMounted(refresh);

const handleSubmit = async () => {
    const formData = new FormData();
    if (file.value) formData.append('file', file.value)
    formData.append('title', title.value);

    await axios.post(`/api/v1/patients/${props.patientId}/attachments/upload`, formData, {
        headers: {
            'Content-Type': 'multipart/form-data'
        }
    })

    file.value = null;
    title.value = '';

    create.value = false
    refresh()
    // TODO implement logic to save on backend
}

</script>