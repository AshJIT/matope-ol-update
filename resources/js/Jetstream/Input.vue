<template>
    <input class="text-matope-darkbrown border-matope-lightbrownalt dark:border-swamp-line dark:bg-swamp-field dark:text-swamp-text focus:border-matope-darktan dark:focus:border-swamp-link focus:ring-3 focus:ring-matope-darktan/30 dark:focus:ring-swamp-link/30 rounded-md shadow-xs" :value="modelValue" @input="$emit('update:modelValue', $event.target.value)" ref="input">
</template>

<script>
    export default {
        props: ['modelValue'],

        emits: ['update:modelValue'],

        methods: {
            focus() {
                this.$refs.input.focus()
            }
        }
    }
</script>

