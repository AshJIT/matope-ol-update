<template>
    <Link :href="href" :class="classes">
        <slot></slot>
    </Link>
</template>

<script>
    export default {
        props: ['href', 'active'],

        computed: {
            classes() {
                return this.active
                            ? 'inline-flex items-center px-1 pt-1 border-b-2 border-matope-tan text-sm font-medium leading-5 text-white focus:outline-hidden focus:border-matope-lighttan transition'
                            : 'inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 text-matope-lighttan hover:text-white hover:border-matope-lighttan/50 focus:outline-hidden focus:text-white focus:border-matope-lighttan/50 transition'
            }
        }
    }
</script>
