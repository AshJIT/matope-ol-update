<template>
    <Head title="Petdex" />
    <listing title="Familiar Listings" :paginator="familiars" :filters="filters" image-toggle grid-class="2xl:grid-cols-5" v-slot="{ showImages }">
        <familiar v-for="familiar in familiars.data" :key="familiar.id" :familiar="familiar" :showImages="showImages"></familiar>
    </listing>
</template>

<script>
    import Listing from "@/Components/Listing";
    import Familiar from "@/Components/Familiar";
    import { familiarFilters } from "@/listingFilters";

    export default {
        props: { familiars: Object, options: Object },
        components: { Listing, Familiar },
        computed: {
            filters() {
                return familiarFilters(this.options);
            },
        },
    }
</script>
