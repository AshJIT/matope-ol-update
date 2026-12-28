<template>
    <layout>
        <div class="flex flex-wrap items-end justify-between gap-2 pt-5">
            <h1 class="text-3xl font-bold text-matope-darkbrown dark:text-swamp-text">{{ title }}</h1>
            <toggle-switch v-if="kin.total + familiars.total > 0" v-model="showImages" label="Show images"></toggle-switch>
        </div>

        <p v-if="sections.length === 0" class="py-10 text-matope-brown dark:text-swamp-muted">{{ emptyMessage }}</p>

        <nav v-if="tabbed && sections.length > 0" class="flex flex-wrap gap-2 pt-6 text-sm font-semibold" role="tablist">
            <button v-for="section in sections" :key="section.title" type="button" role="tab" :aria-selected="section.title === currentTab" @click="activeTab = section.title" :class="section.title === currentTab ? 'bg-matope-darktan dark:bg-swamp-btn text-matope-lighttan' : 'bg-matope-lightbrown dark:bg-swamp-chip text-matope-brown dark:text-swamp-muted hover:text-matope-darkbrown dark:hover:text-swamp-text'" class="rounded-t-lg px-5 py-3 transition-colors">
                {{ section.title }} <span class="font-normal opacity-80">({{ section.results.total }})</span>
            </button>
        </nav>

        <section v-for="section in visibleSections" :key="section.title" :class="tabbed ? 'border-t-4 border-matope-darktan dark:border-swamp-btn' : 'py-5'">
            <h2 v-if="!tabbed" class="text-2xl font-bold text-matope-darkbrown dark:text-swamp-text pb-3 border-b border-matope-lightbrownalt dark:border-swamp-line">
                {{ section.title }} <span class="text-base font-normal text-matope-brown dark:text-swamp-muted">({{ section.results.total }})</span>
            </h2>

            <paginator :paginator="section.results" class="pt-5"></paginator>

            <div :class="section.gridClass" class="card-grid py-6">
                <template v-if="section.title === 'Kin'">
                    <kin v-for="singleKin in kin.data" :key="singleKin.id" :kin="singleKin" :showImages="showImages"></kin>
                </template>
                <template v-else-if="section.title === 'Familiars'">
                    <familiar v-for="familiar in familiars.data" :key="familiar.id" :familiar="familiar" :showImages="showImages"></familiar>
                </template>
                <template v-else>
                    <owner-card v-for="owner in owners.data" :key="owner.id" :owner="owner"></owner-card>
                </template>
            </div>

            <paginator :paginator="section.results" class="pb-5"></paginator>
        </section>
    </layout>
</template>

<script>
    import Layout from "@/Components/Layout";
    import ToggleSwitch from "@/Components/ToggleSwitch";
    import Paginator from "@/Components/Paginator";
    import Kin from "@/Components/Kin";
    import Familiar from "@/Components/Familiar";
    import OwnerCard from "@/Components/OwnerCard";

    export default {
        props: {
            title: { type: String, required: true },
            emptyMessage: { type: String, required: true },
            kin: { type: Object, required: true },
            familiars: { type: Object, required: true },
            owners: Object,
            tabbed: { type: Boolean, default: false },
        },
        components: { Layout, ToggleSwitch, Paginator, Kin, Familiar, OwnerCard },
        data: function() {
            return {
                showImages: true,
                activeTab: null,
            }
        },
        computed: {
            sections: function() {
                return [
                    { title: "Kin", results: this.kin, gridClass: "" },
                    { title: "Familiars", results: this.familiars, gridClass: "2xl:grid-cols-5" },
                    { title: "Owners", results: this.owners, gridClass: "" },
                ].filter(section => section.results?.total > 0);
            },
            currentTab: function() {
                return this.activeTab ?? this.sections[0]?.title;
            },
            visibleSections: function() {
                return this.tabbed ? this.sections.filter(section => section.title === this.currentTab) : this.sections;
            }
        },
    }
</script>
