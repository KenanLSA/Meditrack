<template>
    <Teleport to="body">
        <Transition name="fade">
            <div @click="$emit('close')" v-if="open"
                class="size-full h-max-screen absolute z-99 top-0 left-0 backdrop-brightness-70 backdrop-blur-xs ">
                <slot />
            </div>
        </Transition>

    </Teleport>
</template>

<script setup lang="ts">

defineProps<{
    open: boolean
}>();

defineEmits(['close']);

</script>

<style scoped>
.fade-enter-active,
.fade-leave-active {
    transition: opacity 200ms ease-in-out;
}

.fade-enter-from,
.fade-leave-to {
    opacity: 0;
}
</style>