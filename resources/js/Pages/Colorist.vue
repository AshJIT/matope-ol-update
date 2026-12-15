<template>
    <Head :title="colorist.name" />
    <results-page :title="colorist.name + '’s Matope Creations'" :empty-message="colorist.name + ' has no kin or familiars listed yet.'" :kin="kin" :familiars="familiars" tabbed></results-page>
</template>

<script>
    import ResultsPage from "@/Components/ResultsPage";

    export default {
        props: {
            colorist: Object,
            kin: Object,
            familiars: Object,
        },
        components: { ResultsPage },
    }
</script>
