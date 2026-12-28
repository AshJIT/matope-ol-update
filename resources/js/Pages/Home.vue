<template>
    <Head title="Home" />
    <layout>
        <section v-for="section in sections" :key="section.title" class="py-6">
            <div class="flex items-center justify-between gap-4 pb-3 border-b border-matope-lightbrownalt dark:border-swamp-line">
                <h2 class="text-2xl font-bold text-matope-darkbrown dark:text-swamp-text">{{ section.title }}</h2>
                <Link :href="section.href" class="shrink-0 inline-flex items-center rounded-md bg-matope-green dark:bg-swamp-btn px-5 py-2 text-sm font-semibold text-matope-lighttan shadow-sm hover:bg-matope-green/85 dark:hover:bg-swamp-btn-hover hover:text-white transition-colors">{{ section.linkText }} →</Link>
            </div>

            <div :class="section.gridClass" class="pt-6">
                <template v-if="section.title === 'Newest Kin'">
                    <kin v-for="singleKin in kin" :key="singleKin.id" :kin="singleKin" :showImages="true"></kin>
                </template>
                <template v-else-if="section.title === 'Newest Familiars'">
                    <familiar v-for="familiar in familiars" :key="familiar.id" :familiar="familiar" :showImages="true"></familiar>
                </template>
                <template v-else>
                    <owner-card v-for="owner in owners" :key="owner.id" :owner="owner"></owner-card>
                </template>
            </div>
        </section>
    </layout>
</template>

<script>
    import Layout from "@/Components/Layout";
    import Kin from "@/Components/Kin";
    import Familiar from "@/Components/Familiar";
    import OwnerCard from "@/Components/OwnerCard";

    export default {
        props: {
            kin: Array,
            familiars: Array,
            owners: Array,
        },
        components: { Layout, Kin, Familiar, OwnerCard },
        data: function() {
            return {
                sections: [
                    { title: "Newest Kin", href: "/kin", linkText: "View all kin", gridClass: "card-grid" },
                    { title: "Newest Familiars", href: "/familiars", linkText: "View all familiars", gridClass: "card-grid 2xl:grid-cols-5" },
                    { title: "Newest Owners", href: "/owners", linkText: "View all owners", gridClass: "card-grid" },
                ],
            }
        },
    }
</script>
