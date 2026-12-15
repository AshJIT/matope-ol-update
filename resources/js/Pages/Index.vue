<template>
    <layout>
        <h1 class="text-3xl font-bold pt-5">{{ active ? active + " Listings" : "No results found" }}</h1>
        <template v-if="active">
            <div class="py-5">
                <paginator :paginator="kin" v-if="active === 'Kin'"></paginator>
                <paginator :paginator="familiars" v-if="active === 'Familiars'"></paginator>
                <paginator :paginator="owners" v-if="active === 'Owners'"></paginator>
            </div>

            <div class="flex justify-end items-center">
                <input type="checkbox" class="form-tick appearance-none h-5 w-5 border border-gray-300 rounded-md checked:border-transparent focus:outline-hidden checked:bg-amber-800 hover:text-amber-800 active:text-amber-800 focus:text-amber-800" id="show-images" name="show-images" v-model="showImages">
                <label class="ml-2" for="show-images"> Show Images</label><br>
            </div>

            <!-- <div class="flex justify-end py-5">
                <kin-filter :sortBy="sortBy" @sort="sort" />
            </div> -->

            <tabs :items="tabs" v-model="active"></tabs>

            <div class="border border-matope-lightbrown rounded-b-md rounded-r-md shadow-md px-4 sm:px-6">
                <div v-if="active === 'Kin'" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 py-6">
                    <kin v-for="singleKin in kin.data" :key="singleKin.id" :kin="singleKin" :showImages="showImages"></kin>
                </div>

                <div v-if="active === 'Familiars'" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 2xl:grid-cols-5 gap-6 py-6">
                    <familiar v-for="familiar in familiars.data" :key="familiar.id" :familiar="familiar" :showImages="showImages"></familiar>
                </div>

                <div v-if="active === 'Owners'" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 py-6">
                    <Link v-for="owner in owners.data" :key="owner.id" :href="'/owner/' + owner.slug" class="group bg-white rounded-lg border border-matope-lightbrownalt shadow-md hover:shadow-xl transition-shadow p-4 flex items-center gap-4">
                        <div class="shrink-0 text-white bg-matope-brown group-hover:bg-matope-darktan rounded-full h-16 w-16 flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-9 h-9" aria-hidden="true">
                                <path fill-rule="evenodd" d="M7.5 6a4.5 4.5 0 119 0 4.5 4.5 0 01-9 0zM3.751 20.105a8.25 8.25 0 0116.498 0 .75.75 0 01-.437.695A18.683 18.683 0 0112 22.5c-2.786 0-5.433-.608-7.812-1.7a.75.75 0 01-.437-.695z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <p class="text-lg font-bold text-matope-darkbrown group-hover:text-matope-darktan truncate">{{ owner.name }}</p>
                            <p class="text-sm text-matope-brown">{{ owner.kin_count }} Kin · {{ owner.familiar_count }} Familiars</p>
                        </div>
                    </Link>
                </div>
            </div>

            <div class="py-5">
                <paginator :paginator="kin" v-if="active === 'Kin'"></paginator>
                <paginator :paginator="familiars" v-if="active === 'Familiars'"></paginator>
                <paginator :paginator="owners" v-if="active === 'Owners'"></paginator>
            </div>
        </template>
    </layout>
</template>

<script>
    import Layout from "@/Components/Layout";
    import Kin from "@/Components/Kin";
    import Familiar from "@/Components/Familiar";
    import Paginator from "@/Components/Paginator";
    import KinFilter from "@/Components/Filter";
    import Tabs from "@/Components/Tabs";

    export default {
        props: ['kin', 'familiars', 'owners'],
        components: { Kin, Familiar, Layout, Paginator, KinFilter, Tabs },
        data: function() {
            return {
                showImages: true,
                active: "Kin",
            }
        },
        computed: {
            tabs: function() {
                return ["Kin", "Familiars", "Owners"].filter(tab => this[tab.toLowerCase()].total > 0);
            }
        },
        watch: {
            tabs: {
                immediate: true,
                handler: function(tabs) {
                    if (!tabs.includes(this.active)) {
                        this.active = tabs[0] ?? null;
                    }
                }
            }
        },
        methods: {
            sort: function(sortType) {
                this.$inertia.reload({
                    data: {
                        sort: sortType
                    }
                })
            }
        }
    }
</script>
