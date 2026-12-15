<template>
    <Head title="Home" />
    <layout>
        <section v-for="section in sections" :key="section.title" class="py-6">
            <div class="flex items-center justify-between gap-4 pb-3 border-b border-matope-lightbrownalt">
                <h2 class="text-2xl font-bold text-matope-darkbrown">{{ section.title }}</h2>
                <Link :href="section.href" class="shrink-0 inline-flex items-center rounded-full bg-matope-darktan px-5 py-2 text-sm font-semibold text-matope-lighttan shadow-sm hover:bg-matope-darkertan transition-colors">{{ section.linkText }} →</Link>
            </div>

            <div :class="section.gridClass" class="card-grid pt-6">
                <template v-if="section.title === 'Newest Kin'">
                    <kin v-for="singleKin in kin" :key="singleKin.id" :kin="singleKin" :showImages="true"></kin>
                </template>
                <template v-else>
                    <familiar v-for="familiar in familiars" :key="familiar.id" :familiar="familiar" :showImages="true"></familiar>
                </template>
            </div>
        </section>

        <section class="my-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4 rounded-lg bg-matope-lightbrown/60 px-6 py-5">
            <div>
                <h2 class="text-xl font-bold text-matope-darkbrown">Owners</h2>
                <p class="text-matope-brown">Browse every owner and the kin and familiars they care for.</p>
            </div>
            <Link href="/owners" class="shrink-0 inline-flex items-center rounded-full bg-matope-darktan px-5 py-2 text-sm font-semibold text-matope-lighttan shadow-sm hover:bg-matope-darkertan transition-colors">View all owners →</Link>
        </section>
    </layout>
</template>

<script>
    import Layout from "@/Components/Layout";
    import Kin from "@/Components/Kin";
    import Familiar from "@/Components/Familiar";

    export default {
        props: {
            kin: Array,
            familiars: Array,
        },
        components: { Layout, Kin, Familiar },
        data: function() {
            return {
                sections: [
                    { title: "Newest Kin", href: "/kin", linkText: "View all kin", gridClass: "" },
                    { title: "Newest Familiars", href: "/familiars", linkText: "View all familiars", gridClass: "2xl:grid-cols-5" },
                ],
            }
        },
    }
</script>
