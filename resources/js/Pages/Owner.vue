<template>
    <Head :title="owner.name" />
    <results-page :title="owner.name + '’s Kindex Listings'" :empty-message="owner.name + ' has no kin or familiars listed yet.'" :kin="kin" :familiars="familiars" tabbed></results-page>
</template>

<script>
    import ResultsPage from "@/Components/ResultsPage";

    export default {
        props: {
            owner: Object,
            kin: Object,
            familiars: Object,
        },
        components: { ResultsPage },
    }
</script>
