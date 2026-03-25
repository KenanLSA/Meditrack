<template>
    <div class="space-y-6">
        <header
            class="flex items-center justify-between rounded-2xl border border-slate-200 bg-white p-6 shadow-sm"
        >
            <div>
                <p class="mb-1 text-sm font-medium uppercase tracking-wide text-slate-500">
                    Administration
                </p>
                <h1 class="text-2xl font-bold text-slate-900">
                    User Management
                </h1>
                <p class="mt-1 text-sm text-slate-500">
                    Manage system users and their assigned roles.
                </p>
            </div>

            <Button size="sm" @click="create = true" class="rounded-xl">
                <Plus class="mr-2 h-4 w-4" />
                Add User
            </Button>
        </header>

        <div
            v-if="users.length === 0"
            class="rounded-2xl border border-dashed border-slate-300 bg-white p-12 text-center shadow-sm"
        >
            <h3 class="text-lg font-semibold text-slate-800">
                No users found
            </h3>
            <p class="mt-2 text-sm text-slate-500">
                There are no user accounts available at the moment.
            </p>
        </div>

        <div
            v-else
            class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm"
        >
            <div class="border-b border-slate-200 bg-slate-50 px-6 py-5">
                <h2 class="text-lg font-semibold text-slate-900">
                    User List
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    All active users currently registered in the system.
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-slate-50">
                        <tr class="border-b border-slate-200">
                            <th class="px-6 py-4 text-left font-semibold text-slate-700">
                                Username
                            </th>
                            <th class="px-6 py-4 text-left font-semibold text-slate-700">
                                Email
                            </th>
                            <th class="px-6 py-4 text-left font-semibold text-slate-700">
                                Role
                            </th>
                            <th class="w-28 px-6 py-4 text-right font-semibold text-slate-700">
                                Actions
                            </th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-200">
                        <tr
                            v-for="user in users"
                            :key="user.id"
                            class="transition hover:bg-slate-50"
                        >
                            <td class="px-6 py-4 font-medium text-slate-900">
                                {{ user.name }}
                            </td>

                            <td class="px-6 py-4 text-slate-700">
                                {{ user.email }}
                            </td>

                            <td class="px-6 py-4">
                                <span
                                    class="inline-flex rounded-full px-3 py-1 text-xs font-medium"
                                    :class="roleClass(user.role)"
                                >
                                    {{ user.role }}
                                </span>
                            </td>

                            <td class="px-6 py-4">
                                <div
                                    v-if="page.props.auth.user.role === 'Admin'"
                                    class="flex justify-end gap-2"
                                >
                                    <Button
                                        size="icon-sm"
                                        variant="outline"
                                        class="rounded-full border-red-200 bg-white hover:bg-red-50"
                                        @click.stop="handleDelete(user.id)"
                                        title="Delete"
                                    >
                                        <Trash2 class="h-4 w-4 text-red-600" />
                                    </Button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <UserCreationForm
        :create="create"
        @cancel="create = false"
        @created="handleCreated"
    />
</template>

<script setup lang="ts">
import Button from '@/components/ui/button/Button.vue';
import UserCreationForm from '@/components/user_management/UserCreationForm.vue';
import MeditrackLayout from '@/layouts/custom/MeditrackLayout.vue';
import type { User } from '@/types/usermanagement';
import { usePage } from '@inertiajs/vue3';
import axios from 'axios';
import { Plus, Trash2 } from 'lucide-vue-next';
import { onMounted, ref } from 'vue';

defineOptions({
    layout: MeditrackLayout,
});

const page = usePage();

const users = ref<User[]>([]);
const create = ref(false);

const refresh = async () => {
    users.value = (await axios.get('/api/v1/users')).data;
};

onMounted(refresh);

const handleCreated = async () => {
    await refresh();
    create.value = false;
};

const handleDelete = async (id: number) => {
    await axios.delete(`/api/v1/users/${id}/delete`);
    await refresh();
};

const roleClass = (role?: string) => {
    switch ((role || '').toLowerCase()) {
        case 'admin':
            return 'bg-rose-50 text-rose-700';
        case 'doctor':
            return 'bg-sky-50 text-sky-700';
        case 'staff':
            return 'bg-amber-50 text-amber-700';
        default:
            return 'bg-slate-100 text-slate-700';
    }
};
</script>