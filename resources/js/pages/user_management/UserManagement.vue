<template>
    <h1>User Management</h1>

    <table class="table-fixed w-full [&_th]:text-left">
        <thead>
            <tr>
                <th>Username</th>
                <th>Email</th>
                <th>Role</th>
            </tr>
            <tr class="h-2"></tr>
        </thead>
        <tbody>
            <tr v-for="user in users">
                <td>{{ user.name }}</td>
                <td>{{ user.email }}</td>
                <td>{{ user.role }}</td>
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
import password from '@/routes/password';
import axios from 'axios';
import { onMounted, ref } from 'vue';

defineOptions({
    layout: MeditrackLayout
})

export type UserRoles = 'Admin' | 'Doctor' | 'Secretary'

export interface User {
    name: string
    email: string
    password: string
    role: UserRoles
}

const initialUser = () => ({
    name: '',
    email: '',
    password: '',
    role: 'Admin' as UserRoles
})

const users = ref<User[]>([])
const userForm = ref<User>(initialUser())

const refresh = async () => {
    users.value = (await axios.get('/api/v1/users')).data;
}

onMounted(refresh);

const handleSubmit = async () => {
    await axios.post('/api/v1/users/register', userForm.value);
    userForm.value = initialUser()
    refresh()
}

</script>