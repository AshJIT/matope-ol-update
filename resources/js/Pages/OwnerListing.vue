<template>
    <Head :title="owner.name" />
    <listing :title="title" :paginator="results" :filters="filters" :tabs="tabs" :empty-message="emptyMessage" :grid-class="type === 'familiars' ? '2xl:grid-cols-5' : ''" image-toggle v-slot="{ showImages }">
        <template v-if="type === 'kin'">
            <kin v-for="singleKin in results.data" :key="singleKin.id" :kin="singleKin" :showImages="showImages"></kin>
        </template>
        <template v-else>
            <familiar v-for="familiar in results.data" :key="familiar.id" :familiar="familiar" :showImages="showImages"></familiar>
        </template>
    </listing>
</template>

<script>
    import Listing from "@/Components/Listing";
    import Kin from "@/Components/Kin";
    import Familiar from "@/Components/Familiar";
    import { kinFilters, familiarFilters } from "@/listingFilters";

    export default {
        props: {
            owner: Object,
            role: String,
            type: String,
            counts: Object,
            results: Object,
            options: Object,
        },
        components: { Listing, Kin, Familiar },
        computed: {
            title() {
                return this.owner.name + (this.role === "owner" ? "’s Kindex Listings" : "’s Matope Creations");
            },
            emptyMessage() {
                return this.counts.kin + this.counts.familiars === 0 ? `${this.owner.name} has no kin or familiars listed yet.` : "No results found";
            },
            filters() {
                if (this.results.total === 0 && !this.$page.url.includes("?")) {
                    return [];
                }
                return (this.type === "kin" ? kinFilters : familiarFilters)(this.options, this.role === "colorist" ? "colorist" : "");
            },
            tabs() {
                return [
                    { label: "Kin", count: this.counts.kin, href: `/${this.role}/${this.owner.slug}/kin`, active: this.type === "kin" },
                    { label: "Familiars", count: this.counts.familiars, href: `/${this.role}/${this.owner.slug}/familiars`, active: this.type === "familiars" },
                ].filter((tab) => tab.count > 0);
            },
        },
    }
</script>
