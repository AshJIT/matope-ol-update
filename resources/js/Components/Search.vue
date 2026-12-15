<template>
    <form role="search" class="relative text-gray-300 focus-within:text-gray-400 w-full my-2" @submit.prevent="$emit('input', searchTerm.trim())">
        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3" aria-hidden="true">
            <icon type="search"></icon>
        </span>
        <input type="search" class="w-full py-2 text-sm rounded-md pl-10 pr-16 focus:outline-hidden focus:bg-white focus:text-gray-500 border-gray-300" placeholder="Search kin, familiars, owners..." aria-label="Search" autocomplete="off" name="q" v-model="searchTerm">
        <button type="submit" class="absolute inset-y-1 right-1 rounded bg-matope-darktan px-4 text-sm font-semibold text-matope-lighttan hover:bg-matope-darkertan transition-colors">Go</button>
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
