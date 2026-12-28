<template>
    <div>
        <button :class="classes" class="w-full text-left" v-if="as == 'button'">
            <slot></slot>
        </button>

        <Link :href="href" :class="classes" v-else>
            <slot></slot>
        </Link>
    </div>
</template>

<script>
    export default {
        props: ['active', 'href', 'as'],

        computed: {
            classes() {
                return this.active
                            ? 'block pl-3 pr-4 py-2 border-l-4 border-matope-tan dark:border-swamp-link text-base font-medium text-white dark:text-swamp-link bg-matope-lightgreen dark:bg-swamp-chip focus:outline-hidden focus:text-white dark:focus:text-swamp-link-hover focus:bg-matope-lightgreen dark:focus:bg-swamp-chip-hover focus:border-matope-tan dark:focus:border-swamp-link transition'
                            : 'block pl-3 pr-4 py-2 border-l-4 border-transparent text-base font-medium text-matope-lighttan dark:text-swamp-muted hover:text-white dark:hover:text-swamp-text hover:bg-matope-lightgreen dark:hover:bg-swamp-chip-hover hover:border-matope-lighttan/50 dark:hover:border-swamp-line-hover focus:outline-hidden focus:text-white dark:focus:text-swamp-text focus:bg-matope-lightgreen dark:focus:bg-swamp-chip-hover focus:border-matope-lighttan/50 dark:focus:border-swamp-line-hover transition'
            }
        }
    }
</script>
