<template>
    <Head title="Petdex" />
    <listing title="Familiar Listings" :paginator="familiars" image-toggle grid-class="2xl:grid-cols-5" v-slot="{ showImages }">
        <familiar v-for="familiar in familiars.data" :key="familiar.id" :familiar="familiar" :showImages="showImages"></familiar>
    </listing>
</template>

<script>
    import Listing from "@/Components/Listing";
    import Familiar from "@/Components/Familiar";

    export default {
        props: { familiars: Object },
        components: { Listing, Familiar },
    }
</script>
