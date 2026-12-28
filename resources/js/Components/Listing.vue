<template>
    <layout>
        <div class="flex flex-wrap items-center justify-between gap-4 pt-6">
            <h1 class="text-3xl font-bold text-matope-darkbrown dark:text-swamp-text">{{ title }}</h1>
            <toggle-switch v-if="imageToggle" v-model="showImages" label="Show images"></toggle-switch>
        </div>

        <nav v-if="tabs.length" class="flex flex-wrap gap-2 pt-6 text-sm font-semibold border-b-4 border-matope-darktan dark:border-swamp-btn">
            <Link v-for="tab in tabs" :key="tab.href" :href="tab.href" :aria-current="tab.active ? 'page' : null" :class="tab.active ? 'bg-matope-darktan dark:bg-swamp-btn text-matope-lighttan' : 'bg-matope-lightbrown dark:bg-swamp-chip text-matope-brown dark:text-swamp-muted hover:text-matope-darkbrown dark:hover:text-swamp-text'" class="rounded-t-lg px-5 py-3 transition-colors">
                {{ tab.label }} <span class="font-normal opacity-80">({{ tab.count }})</span>
            </Link>
        </nav>

        <filter-bar v-if="filters.length" :fields="filters" class="mt-4"></filter-bar>

        <div class="py-5">
            <paginator :paginator="paginator"></paginator>
        </div>

        <p v-if="paginator.data.length === 0" class="py-6 text-matope-brown dark:text-swamp-muted">{{ emptyMessage }}</p>
        <div v-else :class="gridClass" class="card-grid">
            <slot :showImages="showImages"></slot>
        </div>

        <div class="py-5">
            <paginator :paginator="paginator"></paginator>
        </div>
    </layout>
</template>

<script>
    import Layout from "@/Components/Layout";
    import ToggleSwitch from "@/Components/ToggleSwitch";
    import Paginator from "@/Components/Paginator";
    import FilterBar from "@/Components/FilterBar";

    export default {
        components: { Layout, ToggleSwitch, Paginator, FilterBar },
        props: {
            title: { type: String, required: true },
            paginator: { type: Object, required: true },
            imageToggle: { type: Boolean, default: false },
            gridClass: { type: String, default: "" },
            filters: { type: Array, default: () => [] },
            tabs: { type: Array, default: () => [] },
            emptyMessage: { type: String, default: "No results found" },
        },
        data: function() {
            return {
                showImages: true,
            }
        },
    }
</script>
