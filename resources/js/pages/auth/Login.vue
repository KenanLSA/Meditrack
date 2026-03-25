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
    <div class="w-screen h-screen flex items-center justify-center 
                bg-gradient-to-br from-[#0f2027] via-[#203a43] to-[#2c5364]">

        <div
            class="aspect-5/3 w-[70%] 
                   bg-white/90 backdrop-blur-md 
                   flex *:w-1/2 *:h-full 
                   shadow-2xl rounded-3xl overflow-hidden 
                   border border-white/20 divide-x divide-black/10">

            <!-- LEFT IMAGE -->
            <div class="flex flex-col">
                <div class="h-[95%] 
                            bg-[url('@/assets/images/login_image.jpeg')] 
                            bg-cover bg-center relative">

                    <!-- Overlay for better contrast -->
                    <div class="absolute inset-0 bg-black/30"></div>
                </div>

                <div class="h-[5%] text-xs flex items-center pr-4 text-gray-500">
                    <p class="mx-auto flex items-center gap-2">
                        <span>® 2026 Neurosoft Solutions Ltd</span>
                        <img src="@/assets/images/logo.jpeg" class="w-5 h-auto" />
                        <span>All Rights Reserved</span>
                    </p>
                </div>
            </div>

            <!-- RIGHT FORM -->
            <div class="px-14 flex items-center">
                <Form v-bind="store.form()" 
                      :reset-on-success="['password']" 
                      v-slot="{ errors, processing }"
                      class="w-full flex flex-col gap-6">

                    <!-- LOGO (bigger as requested) -->
                    <img 
                        src="@/assets/images/logo-2.png" 
                        alt="" 
                        class="w-80 h-auto mx-auto mb-2 drop-shadow-md"
                    >

                    <h1 class="font-semibold text-2xl text-center text-gray-800">
                        Welcome Back
                    </h1>
                    <p class="text-center text-sm text-gray-500 -mt-3 mb-2">
                        Log in to continue
                    </p>

                    <div class="grid gap-5">

                        <!-- EMAIL -->
                        <div class="grid gap-2">
                            <Label for="email">Email address</Label>
                            <Input id="email"
                                   type="email"
                                   name="email"
                                   required
                                   autofocus
                                   :tabindex="1"
                                   autocomplete="email"
                                   placeholder="email@example.com"
                                   class="h-11 rounded-lg border-gray-300 focus:ring-2 focus:ring-[#2c5364]" />
                            <InputError :message="errors.email" />
                        </div>

                        <!-- PASSWORD -->
                        <div class="grid gap-2">
                            <div class="flex items-center justify-between">
                                <Label for="password">Password</Label>
                            </div>
                            <Input id="password"
                                   type="password"
                                   name="password"
                                   required
                                   :tabindex="2"
                                   autocomplete="current-password"
                                   placeholder="Password"
                                   class="h-11 rounded-lg border-gray-300 focus:ring-2 focus:ring-[#2c5364]" />
                            <InputError :message="errors.password" />
                        </div>

                        <!-- REMEMBER -->
                        <div class="flex items-center justify-between text-sm">
                            <Label for="remember" class="flex items-center space-x-2">
                                <Checkbox id="remember" name="remember" :tabindex="3" />
                                <span class="text-gray-600">Remember me</span>
                            </Label>
                        </div>

                        <!-- BUTTON -->
                        <Button type="submit"
                                class="mt-4 w-full h-11 rounded-lg 
                                       bg-[#2c5364] hover:bg-[#203a43] 
                                       transition-all duration-200 shadow-md"
                                :tabindex="4"
                                :disabled="processing">

                            <Spinner v-if="processing" />
                            <span v-else>Log in</span>
                        </Button>
                    </div>
                </Form>
            </div>
        </div>
    </div>
</template>