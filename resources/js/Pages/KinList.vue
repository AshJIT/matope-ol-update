<template>
    <Head title="Kindex" />
    <listing title="Kin Listings" :paginator="kin" :filters="filters" image-toggle v-slot="{ showImages }">
        <kin v-for="singleKin in kin.data" :key="singleKin.id" :kin="singleKin" :showImages="showImages"></kin>
    </listing>
</template>

<script>
    import Listing from "@/Components/Listing";
    import Kin from "@/Components/Kin";
    import { kinFilters } from "@/listingFilters";

    export default {
        props: { kin: Object, options: Object },
        components: { Listing, Kin },
        computed: {
            filters() {
                return kinFilters(this.options);
            },
        },
    }
</script>
