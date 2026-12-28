<template>
    <input type="checkbox" :value="value" v-model="proxyChecked"
           class="rounded-sm border-matope-lightbrownalt dark:border-swamp-line dark:not-checked:bg-swamp-field text-matope-darktan dark:text-swamp-btn-hover shadow-xs focus:border-matope-darktan dark:focus:border-swamp-link focus:ring-3 focus:ring-matope-darktan/30 dark:focus:ring-swamp-link/30">
</template>

<script>
export default {
    emits: ['update:checked'],

    props: {
        checked: {
            type: [Array, Boolean],
            default: false,
        },
        value: {
            default: null,
        },
    },

    computed: {
        proxyChecked: {
            get() {
                return this.checked;
            },

            set(val) {
                this.$emit("update:checked", val);
            },
        },
    },
}
</script>
