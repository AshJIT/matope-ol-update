<template>
    <div>
        <button type="submit" class="block w-full px-4 py-2 text-sm leading-5 text-matope-darkbrown dark:text-swamp-text-soft text-left hover:bg-matope-lighttan dark:hover:bg-swamp-chip-hover focus:outline-hidden focus:bg-matope-lighttan dark:focus:bg-swamp-chip-hover transition" v-if="as == 'button'">
            <slot></slot>
        </button>
        
        <a :href="href" class="block px-4 py-2 text-sm leading-5 text-matope-darkbrown dark:text-swamp-text-soft hover:bg-matope-lighttan dark:hover:bg-swamp-chip-hover focus:outline-hidden focus:bg-matope-lighttan dark:focus:bg-swamp-chip-hover transition" v-else-if="as =='a'">
            <slot></slot>
        </a>

        <Link :href="href" class="block px-4 py-2 text-sm leading-5 text-matope-darkbrown dark:text-swamp-text-soft hover:bg-matope-lighttan dark:hover:bg-swamp-chip-hover focus:outline-hidden focus:bg-matope-lighttan dark:focus:bg-swamp-chip-hover transition" v-else>
            <slot></slot>
        </Link>
    </div>
</template>

<script>
    export default {
        props: ['href', 'as']
    }
</script>
