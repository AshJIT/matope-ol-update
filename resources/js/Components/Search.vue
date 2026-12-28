<template>
    <form role="search" class="relative text-gray-300 focus-within:text-gray-400 w-full my-2" @submit.prevent="$emit('input', searchTerm.trim())">
        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3" aria-hidden="true">
            <icon type="search"></icon>
        </span>
        <input type="search" class="dark:bg-swamp-field w-full py-2 text-sm rounded-md pl-10 pr-16 focus:outline-hidden focus:bg-white dark:focus:bg-swamp-field focus:text-gray-500 dark:focus:text-swamp-text border-gray-300 dark:border-swamp-line" placeholder="Search kin, familiars, owners..." aria-label="Search" autocomplete="off" name="q" v-model="searchTerm">
        <button type="submit" class="absolute inset-y-1 right-1 rounded bg-matope-darktan dark:bg-swamp-btn px-4 text-sm font-semibold text-matope-lighttan hover:bg-matope-darkertan dark:hover:bg-swamp-btn-hover transition-colors">Go</button>
    </form>
</template>

<script>
import Icon from "@/Components/Icon";

export default {
    components: {
        Icon
    },
    emits: ['input'],
    data: function() {
        return {
            searchTerm: new URLSearchParams(window.location.search).get("q") ?? "",
        }
    }

}
</script>
