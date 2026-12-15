<template>
    <label class="inline-flex cursor-pointer items-center gap-3 select-none">
        <input type="checkbox" role="switch" class="peer sr-only" :checked="modelValue" @change="$emit('update:modelValue', $event.target.checked)">
        <span aria-hidden="true" class="relative h-6 w-11 shrink-0 rounded-full bg-matope-lightbrownalt shadow-inner transition-colors peer-checked:bg-matope-darktan peer-focus-visible:ring-2 peer-focus-visible:ring-matope-darktan peer-focus-visible:ring-offset-2 peer-focus-visible:ring-offset-matope-lighttan after:absolute after:left-0.5 after:top-0.5 after:h-5 after:w-5 after:rounded-full after:bg-white after:shadow after:transition-transform peer-checked:after:translate-x-5"></span>
        <span class="text-sm font-semibold text-matope-darkbrown">{{ label }}</span>
    </label>
</template>

<script>
    export default {
        emits: ["update:modelValue"],
        props: {
            modelValue: Boolean,
            label: { type: String, required: true },
        },
    }
</script>
