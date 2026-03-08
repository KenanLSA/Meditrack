<template>
    <div class="size-full space-y-8">
        <header class="flex justify-between">
            <h1 class="text-xl font-semibold">User Management</h1>
            <Button size="sm" @click="create = true">
                <Plus />
            </Button>
        </header>

        <table class="table-fixed w-full [&_th]:text-left">
            <thead>
                <tr>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th></th>
                </tr>
                <tr class="h-2"></tr>
            </thead>
            <tbody>
                <tr v-for="user in users" :key="user.id">
                    <td>{{ user.name }}</td>
                    <td>{{ user.email }}</td>
                    <td>{{ user.role }}</td>
                    <td v-if="page.props.auth.user.role === 'Admin'"
                        class="flex *:text-xs! gap-2 justify-end *:bg-gray-100! *:rounded-full! *:hover:bg-gray-300! *:cursor-pointer">
                        <Button size="icon-sm" @click.stop="handleDelete(user.id)" title="Delete">
                            <Trash2 class="text-red-600" />
                        </Button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
    <UserCreationForm :create="create" @cancel="create = false" @created="handleCreated" />
</template>

<script setup lang="ts">
import Button from '@/components/ui/button/Button.vue';
import UserCreationForm from '@/components/user_management/UserCreationForm.vue';
import MeditrackLayout from '@/layouts/custom/MeditrackLayout.vue';
import { User } from '@/types/usermanagement';
import { usePage } from '@inertiajs/vue3';
import axios from 'axios';
import { Plus, Trash2 } from 'lucide-vue-next';
import { onMounted, ref } from 'vue';

defineOptions({
    layout: MeditrackLayout
})

const page = usePage()

const users = ref<User[]>([])

const create = ref<boolean>(false)

const refresh = async () => {
    users.value = (await axios.get('/api/v1/users')).data;
}

onMounted(refresh);

const handleCreated = () => {
    refresh()
    create.value = false
}

const handleDelete = async (id: number) => {
    await axios.delete(`/api/v1/users/${id}/delete`);
    refresh();
}

</script>