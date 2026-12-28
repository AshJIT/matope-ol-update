<template>
    <button :type="type" class="inline-flex items-center px-4 py-2 bg-white dark:bg-swamp-card border border-matope-lightbrownalt dark:border-swamp-line rounded-md font-semibold text-xs text-matope-darkbrown dark:text-swamp-text-soft uppercase tracking-widest shadow-xs hover:text-matope-darkertan dark:hover:text-swamp-text focus:outline-hidden focus:border-matope-darktan dark:focus:border-swamp-link focus:shadow-outline-blue active:text-matope-darkbrown dark:active:text-swamp-text active:bg-matope-lightbrown dark:active:bg-swamp-chip disabled:opacity-25 transition">
        <slot></slot>
    </button>
</template>

<script>
    export default {
        props: {
            type: {
                type: String,
                default: 'button',
            },
        }
    }
</script>
