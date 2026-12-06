<script setup>
defineProps({
    message: {
        type: String,
    },
});
</script>

<template>
    <div
        v-show="message"
        class="col-span-full row-span-full row-start-auto mt-2"
    >
        <p class="text-sm text-error">
            {{ message }}
        </p>
    </div>
</template>
