<script setup lang="ts">
import { Form, Head } from '@inertiajs/vue3';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Checkbox } from '@/components/ui/checkbox';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { store } from '@/routes/login';

defineProps<{
    status?: string;
    canResetPassword: boolean;
    canRegister: boolean;
}>();
</script>

<template>
    <div class="w-screen h-screen flex items-center justify-center bg-deep-sea">
        <div
            class="aspect-5/3 w-[70%] bg-white [&_input]:bg-white flex *:w-1/2 *:h-full shadow-lg rounded-2xl overflow-hidden border divide-x divide-black/10">
            <div class="*:w-full flex flex-col">
                <div class="h-[95%] bg-[url('@/assets/images/login_image.jpeg')] bg-cover bg-center">
                </div>
                <div class="h-[5%] text-xs flex items-center pr-4">
                    <p class="mx-auto flex items-center">
                        <span class="">® 2026 Neurosoft Solutions Ltd </span>
                        <img src="@/assets/images/logo.jpeg" alt="" class="w-6 h-auto mx-2">
                        <span></span>All Rights Reserved
                    </p>
                </div>

            </div>
            <div class="px-12 flex items-center">
                <Form v-bind="store.form()" :reset-on-success="['password']" v-slot="{ errors, processing }"
                    class="w-full flex flex-col gap-6">
                    <img src="@/assets/images/client-logo.jpeg" alt="" class="w-60 h-auto mx-auto">
                    <h1 class="font-bold text-xl text-center mb-4">Log In to your account</h1>
                    <div class="grid gap-6">
                        <div class="grid gap-2">
                            <Label for="email">Email address</Label>
                            <Input id="email" type="email" name="email" required autofocus :tabindex="1"
                                autocomplete="email" placeholder="email@example.com" />
                            <InputError :message="errors.email" />
                        </div>

                        <div class="grid gap-2">
                            <div class="flex items-center justify-between">
                                <Label for="password">Password</Label>
                                <!-- <TextLink v-if="canResetPassword" :href="request()" class="text-sm" :tabindex="5">
                                    Forgot password?
                                </TextLink> -->
                            </div>
                            <Input id="password" type="password" name="password" required :tabindex="2"
                                autocomplete="current-password" placeholder="Password" />
                            <InputError :message="errors.password" />
                        </div>

                        <div class="flex items-center justify-between">
                            <Label for="remember" class="flex items-center space-x-3">
                                <Checkbox id="remember" name="remember" :tabindex="3" />
                                <span>Remember me</span>
                            </Label>
                        </div>

                        <Button type="submit" class="mt-4 w-full bg-deep-sea" :tabindex="4" :disabled="processing"
                            data-test="login-button">
                            <Spinner v-if="processing" />
                            Log in
                        </Button>
                    </div>
                </Form>
            </div>
        </div>
    </div>
    <!-- <AuthBase title="Log in to your account" description="Enter your email and password below to log in">

        <Head title="Log in" />

        <div v-if="status" class="mb-4 text-center text-sm font-medium text-green-600">
            {{ status }}
        </div>

        <Form v-bind="store.form()" :reset-on-success="['password']" v-slot="{ errors, processing }"
            class="flex flex-col gap-6">
            <div class="grid gap-6">
                <div class="grid gap-2">
                    <Label for="email">Email address</Label>
                    <Input id="email" type="email" name="email" required autofocus :tabindex="1" autocomplete="email"
                        placeholder="email@example.com" />
                    <InputError :message="errors.email" />
                </div>

                <div class="grid gap-2">
                    <div class="flex items-center justify-between">
                        <Label for="password">Password</Label>
                        <TextLink v-if="canResetPassword" :href="request()" class="text-sm" :tabindex="5">
                            Forgot password?
                        </TextLink>
                    </div>
                    <Input id="password" type="password" name="password" required :tabindex="2"
                        autocomplete="current-password" placeholder="Password" />
                    <InputError :message="errors.password" />
                </div>

                <div class="flex items-center justify-between">
                    <Label for="remember" class="flex items-center space-x-3">
                        <Checkbox id="remember" name="remember" :tabindex="3" />
                        <span>Remember me</span>
                    </Label>
                </div>

                <Button type="submit" class="mt-4 w-full" :tabindex="4" :disabled="processing" data-test="login-button">
                    <Spinner v-if="processing" />
                    Log in
                </Button>
            </div>

            <div class="text-center text-sm text-muted-foreground" v-if="false">
                Don't have an account?
                <TextLink :href="register()" :tabindex="5">Sign up</TextLink>
            </div>
        </Form>
    </AuthBase> -->
</template>
