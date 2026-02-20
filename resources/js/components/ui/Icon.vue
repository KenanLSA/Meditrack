<template>
    <component :is="iconComponent" v-if="iconComponent" size="16" />
</template>

<script setup lang="ts">
import * as icons from "lucide-vue-next"
import { computed } from "vue"
import type { Component } from "vue"

export type IconName = keyof typeof icons

const props = defineProps<{
    name: IconName
}>()

const iconComponent: Component = computed(() => icons[props.name])
</script>