<script setup>
import { useId } from 'vue';

defineOptions({
    inheritAttrs: false,
});

defineProps({
    error: {
        type: String,
    },
    id: {
        type: String,
        default() {
            return `select-input-${useId()}`;
        },
    },
});

const model = defineModel({
    type: [String, Number, Boolean],
});
</script>

<template>
    <div :class="$attrs.class">
        <select
            :id="id"
            ref="input"
            v-model="model"
            v-bind="{ ...$attrs, class: null }"
            class="select-bordered select w-full bg-base-200 [&:has(option:disabled:checked)]:text-neutral-600"
            :class="{ 'input-error': error }"
        >
            <slot />
        </select>
    </div>
</template>
