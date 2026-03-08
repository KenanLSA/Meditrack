<template>
    <Overlay :open="create" @close="$emit('cancel')">
        <div class="size-full flex items-center justify-center">
            <form @click.stop v-if="create" @submit.prevent="handleSubmit"
                class="w-80 flex flex-col bg-white py-6 px-4 gap-8 rounded-lg">
                <h2 class="font-semibold text-lg">Add New User</h2>

                <div class="flex flex-col gap-2 *:flex *:flex-col">
                    <div>
                        <label for="">Username</label>
                        <input type="text" v-model="userForm.name" placeholder="Username">
                    </div>
                    <div>
                        <label for="">Email</label>
                        <input type="email" v-model="userForm.email" placeholder="Email">
                    </div>
                    <div>
                        <label for="">Password</label>
                        <input type="password" v-model="userForm.password" placeholder="Password">
                    </div>
                    <div>
                        <label for="">Role</label>
                        <select name="" v-model="userForm.role">
                            <option value="Admin">Admin</option>
                            <option value="Doctor">Doctor</option>
                            <option value="Secretary">Secretary</option>
                        </select>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-2">
                    <Button variant="outline" @click="$emit('cancel')">Cancel</Button>
                    <Button type="submit">Register</Button>
                </div>

            </form>
        </div>

    </Overlay>

</template>

<script setup lang="ts">
import axios from 'axios';
import { ref } from 'vue';
import { UserForm, UserRoles } from '@/types/usermanagement';
import Overlay from '@/shared/Overlay.vue';
import Button from '../ui/button/Button.vue';

const emits = defineEmits(['cancel', 'created'])

const props = defineProps<{
    create: boolean
}>()

const initialUserForm = () => ({
    name: '',
    email: '',
    password: '',
    role: 'Admin' as UserRoles
})

const userForm = ref<UserForm>(initialUserForm())

const handleSubmit = async () => {
    await axios.post('/api/v1/users/register', userForm.value);
    userForm.value = initialUserForm()
    emits('created')
}

</script>