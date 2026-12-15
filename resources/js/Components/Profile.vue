<template>
    <layout>
        <div class="flex items-center justify-between gap-4 pt-6">
            <slot name="title"></slot>
            <div v-if="canEdit" class="hidden md:block shrink-0"><edit-button :href="editUrl"></edit-button></div>
        </div>

        <div class="flex flex-col md:flex-row md:items-center gap-8 md:gap-12 pt-4 pb-8">
            <figure class="self-center flex flex-col items-center max-w-full md:max-w-1/2">
                <img :src="image" :alt="name" class="max-w-full h-auto">
                <figcaption v-if="$slots.caption" class="mt-3 text-center"><slot name="caption"></slot></figcaption>
            </figure>

            <div class="flex-1 min-w-0 w-full max-w-3xl">
                <dl class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-x-8 gap-y-5">
                    <slot name="details"></slot>
                </dl>

                <div class="mt-8">
                    <slot name="actions"></slot>
                    <edit-button v-if="canEdit" :href="editUrl" class="mt-6 md:hidden"></edit-button>
                </div>
            </div>
        </div>

        <slot></slot>
    </layout>
</template>

<script>
    import Layout from "@/Components/Layout";
    import EditButton from "@/Components/EditButton";

    export default {
        components: { Layout, EditButton },
        props: {
            name: { type: String, required: true },
            image: String,
            editUrl: String,
        },
        computed: {
            canEdit: function() {
                return Boolean(this.editUrl && this.$page.props.auth.user);
            }
        },
    }
</script>
