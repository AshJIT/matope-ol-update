<template>
    <div class="bg-white rounded-lg border border-matope-lightbrownalt shadow-md hover:shadow-xl transition-shadow overflow-hidden">
        <Link :href="'/kin/view/' + kin.slug" class="h-64 flex items-center justify-center bg-matope-lightbrown/60" v-show="showImages">
            <img :src="kin.current_image_url" :alt="kin.name" loading="lazy" class="max-w-full max-h-full">
        </Link>
        <div class="p-4">
            <div class="flex items-center justify-between gap-2">
                <Link :href="'/kin/view/' + kin.slug" class="text-lg font-bold text-matope-darkbrown hover:text-matope-darktan">{{ kin.name }}</Link>
                <span v-if="gender" :title="kin.gender.name" :aria-label="kin.gender.name" :class="gender.colour" class="shrink-0 inline-flex items-center justify-center h-6 w-6 rounded-full text-matope-darkbrown text-base font-black [-webkit-text-stroke:1px_currentColor] leading-none shadow-sm">{{ gender.symbol }}</span>
            </div>
            <dl class="mt-2 grid grid-cols-[auto_1fr] gap-x-3 gap-y-1 text-sm">
                <dt class="text-matope-brown">Owner</dt>
                <dd>
                    <Link v-if="kin.gaian" :href="'/owner/' + kin.gaian.slug" class="text-matope-darktan hover:text-matope-darkertan">{{ kin.gaian.name }}</Link>
                    <span v-else class="text-gray-500">Unknown</span>
                </dd>
                <dt class="text-matope-brown">Colorist</dt>
                <dd>
                    <Link v-if="kin.colourist" :href="'/colorist/' + kin.colourist.slug" class="text-matope-darktan hover:text-matope-darkertan">{{ kin.colourist.name }}</Link>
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
        computed: {
            gender: function() {
                return {
                    male: { symbol: "♂", colour: "bg-matope-tan" },
                    female: { symbol: "♀", colour: "bg-matope-lightbrownalt" },
                }[this.kin.gender?.name?.toLowerCase()];
            }
        },
    }
</script>
