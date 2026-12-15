<template>
    <layout>
        <h1 class="text-3xl font-bold pt-5">{{ colorist.name }}'s Matope Creations</h1>
        <div class="py-5">
            <paginator :paginator="kin" v-if="active === 'Kin'"></paginator>
            <paginator :paginator="familiars" v-if="active === 'Familiars'"></paginator>
        </div>

        <div class="flex justify-end items-center">
            <input type="checkbox" class="form-tick appearance-none h-5 w-5 border border-gray-300 rounded-md checked:border-transparent focus:outline-hidden checked:bg-amber-800 hover:text-amber-800 active:text-amber-800 focus:text-amber-800" id="show-images" name="show-images" v-model="showImages">
            <label class="ml-2" for="show-images"> Show Images</label><br>
        </div>

        <tabs :items="tabs" v-model="active"></tabs>

        <div class="border border-matope-lightbrown rounded-b-md rounded-r-md shadow-md px-4 sm:px-6">
            <div v-if="active === 'Kin'" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 py-6">
                <kin v-for="singleKin in kin.data" :key="singleKin.id" :kin="singleKin" :showImages="showImages"></kin>
            </div>

            <div v-else class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 2xl:grid-cols-5 gap-6 py-6">
                <familiar v-for="familiar in familiars.data" :key="familiar.id" :familiar="familiar" :showImages="showImages"></familiar>
            </div>
        </div>

        <div class="py-5">
            <paginator :paginator="kin" v-if="active === 'Kin'"></paginator>
            <paginator :paginator="familiars" v-if="active === 'Familiars'"></paginator>
        </div>
    </layout>
</template>

<script>
    import Layout from "@/Components/Layout";
    import Paginator from "@/Components/Paginator";
    import Kin from "@/Components/Kin";
    import Familiar from "@/Components/Familiar";
    import Tabs from "@/Components/Tabs";

    export default {
        props: {
            kin: Object,
            familiars: Object,
            colorist: Object,
        },
        components: { Kin, Familiar, Layout, Paginator, Tabs },
        data: function() {
            return {
                tabs: ["Kin", "Familiars"],
                showImages: true,
                active: "Kin",
            }
        },
    }
</script>
