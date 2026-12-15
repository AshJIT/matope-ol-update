<template>
    <Head :title="'Search: ' + term" />
    <results-page :title="'Results for “' + term + '”'" :empty-message="'No kin, familiars or owners match “' + term + '”.'" :kin="kin" :familiars="familiars" :owners="owners"></results-page>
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
