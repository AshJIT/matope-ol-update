<template>
    <Head title="Kindex" />
    <listing title="Kin Listings" :paginator="kin" image-toggle v-slot="{ showImages }">
        <kin v-for="singleKin in kin.data" :key="singleKin.id" :kin="singleKin" :showImages="showImages"></kin>
    </listing>
</template>

<script>
    import Listing from "@/Components/Listing";
    import Kin from "@/Components/Kin";

    export default {
        props: { kin: Object },
        components: { Listing, Kin },
    }
</script>
