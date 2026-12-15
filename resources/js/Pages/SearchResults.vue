<template>
    <Head :title="'Search: ' + term" />
    <results-page :title="'Results for “' + term + '”'" :empty-message="'No match found “' + term + '”.'" :kin="kin" :familiars="familiars" :owners="owners" tabbed></results-page>
</template>

<script>
    import ResultsPage from "@/Components/ResultsPage";

    export default {
        props: {
            term: String,
            kin: Object,
            familiars: Object,
            owners: Object,
        },
        components: { ResultsPage },
    }
</script>
