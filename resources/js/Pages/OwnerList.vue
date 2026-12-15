<template>
    <Head title="Owners" />
    <listing title="Owner Listings" :paginator="owners">
        <owner-card v-for="owner in owners.data" :key="owner.id" :owner="owner"></owner-card>
    </listing>
</template>

<script>
    import Listing from "@/Components/Listing";
    import OwnerCard from "@/Components/OwnerCard";

    export default {
        props: { owners: Object },
        components: { Listing, OwnerCard },
    }
</script>
