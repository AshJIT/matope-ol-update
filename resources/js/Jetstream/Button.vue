<template>
    <button :type="type" class="inline-flex items-center px-4 py-2 bg-matope-green dark:bg-swamp-btn border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-matope-green/85 dark:hover:bg-swamp-btn-hover active:bg-matope-green dark:active:bg-swamp-btn focus:outline-hidden focus:border-matope-tan dark:focus:border-swamp-link focus:shadow-outline-gray disabled:opacity-25 transition">
        <slot></slot>
    </button>
</template>

<script>
    export default {
        props: {
            type: {
                type: String,
                default: 'submit',
            },
        }
    }
</script>
