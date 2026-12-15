<template>
    <layout>
        <div class="flex flex-wrap items-center justify-between gap-4 pt-6">
            <h1 class="text-3xl font-bold text-matope-darkbrown">{{ title }}</h1>
            <toggle-switch v-if="imageToggle" v-model="showImages" label="Show images"></toggle-switch>
        </div>

        <div class="py-5">
            <paginator :paginator="paginator"></paginator>
        </div>

        <p v-if="paginator.data.length === 0" class="py-6 text-matope-brown">No results found</p>
        <div v-else :class="gridClass" class="card-grid">
            <slot :showImages="showImages"></slot>
        </div>

        <div class="py-5">
            <paginator :paginator="paginator"></paginator>
        </div>
    </layout>
</template>

<script>
    import Layout from "@/Components/Layout";
    import ToggleSwitch from "@/Components/ToggleSwitch";
    import Paginator from "@/Components/Paginator";

    export default {
        components: { Layout, ToggleSwitch, Paginator },
        props: {
            title: { type: String, required: true },
            paginator: { type: Object, required: true },
            imageToggle: { type: Boolean, default: false },
            gridClass: { type: String, default: "" },
        },
        data: function() {
            return {
                showImages: true,
            }
        },
    }
</script>
