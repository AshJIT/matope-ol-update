<template>
    <div class="relative flex flex-col bg-white rounded-lg border border-matope-lightbrownalt shadow-md hover:shadow-xl transition-shadow overflow-hidden">
        <div class="h-64 flex items-center justify-center bg-matope-lightbrown/60" v-show="showImages">
            <img :src="kin.current_image_url" :alt="kin.name" loading="lazy" class="max-w-full max-h-full">
        </div>
        <div class="flex items-center justify-between gap-2 bg-matope-lightgreen px-4 py-2.5">
            <Link :href="'/kin/view/' + kin.slug" class="text-lg font-bold text-white hover:text-matope-tan after:absolute after:inset-0">{{ kin.name }}</Link>
            <gender-badge :gender="kin.gender"></gender-badge>
        </div>
        <div class="grow p-4 bg-matope-palegreen">
            <dl class="grid grid-cols-[auto_1fr] gap-x-3 gap-y-1 text-sm">
                <dt class="text-matope-brown">Owner</dt>
                <dd>
                    <Link v-if="kin.owner" :href="'/owner/' + kin.owner.slug" class="relative z-10 text-matope-darktan hover:text-matope-darkertan">{{ kin.owner.name }}</Link>
                    <span v-else class="text-gray-500">Unknown</span>
                </dd>
                <dt class="text-matope-brown">Colorist</dt>
                <dd>
                    <Link v-if="kin.colourist" :href="'/colorist/' + kin.colourist.slug" class="relative z-10 text-matope-darktan hover:text-matope-darkertan">{{ kin.colourist.name }}</Link>
                    <span v-else class="text-gray-500">Unknown</span>
                </dd>
                <dt class="text-matope-brown">Born</dt>
                <dd class="text-gray-700">{{ kin.birthdate ? displayBirthdate(kin.birthdate) : 'Unknown' }}</dd>
            </dl>
        </div>
    </div>
</template>

<script>
    import birthdate from "../Mixins/birthdate";
    import GenderBadge from "@/Components/GenderBadge";

    export default {
        props: {
            kin: {
                type: Object,
                required: true,
            },
            showImages: {
                type: Boolean,
                required: true
            }
        },
        mixins: [ birthdate ],
        components: { GenderBadge },
    }
</script>
