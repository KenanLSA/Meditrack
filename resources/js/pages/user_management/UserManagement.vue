<template>
    <h1>User Management</h1>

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
                <td v-if="page.props.auth.user.role === 'Admin'">
                    <Button variant="destructive" @click="handleDelete(user.id)">Delete</Button>
                </td>
            </tr>
        </tbody>
    </table>
    <form @submit.prevent="handleSubmit">
        <input type="text" v-model="userForm.name">
        <input type="email" v-model="userForm.email">
        <input type="password" v-model="userForm.password">
        <select name="" v-model="userForm.role">
            <option value="Admin">Admin</option>
            <option value="Doctor">Doctor</option>
            <option value="Secretary">Secretary</option>
        </select>

        <Button variant="outline">Cancel</Button>
        <Button type="submit">Register</Button>
    </form>
</template>

<script setup lang="ts">
import Button from '@/components/ui/button/Button.vue';
import MeditrackLayout from '@/layouts/custom/MeditrackLayout.vue';
import { User, UserForm, UserRoles } from '@/types/usermanagement';
import { usePage } from '@inertiajs/vue3';
import axios from 'axios';
import { onMounted, ref } from 'vue';

defineOptions({
    layout: MeditrackLayout
})

const page = usePage()

const initialUserForm = () => ({
    name: '',
    email: '',
    password: '',
    role: 'Admin' as UserRoles
})

const users = ref<User[]>([])
const userForm = ref<UserForm>(initialUserForm())

const refresh = async () => {
    users.value = (await axios.get('/api/v1/users')).data;
}

onMounted(refresh);

const handleSubmit = async () => {
    await axios.post('/api/v1/users/register', userForm.value);
    userForm.value = initialUserForm()
    refresh()
}

const handleDelete = async (id: number) => {
    await axios.delete(`/api/v1/users/${id}/delete`);
    refresh();
}

</script>