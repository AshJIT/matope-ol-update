<template>
    <div class="relative flex flex-col bg-white dark:bg-swamp-card rounded-lg border border-matope-lightbrownalt dark:border-swamp-line shadow-md hover:shadow-xl dark:hover:border-swamp-line-hover transition-shadow overflow-hidden">
        <div class="h-64 flex items-center justify-center bg-matope-lightbrown/60 dark:bg-swamp-art" v-show="showImages">
            <img :src="kin.current_image_url" :alt="kin.name" loading="lazy" class="max-w-full max-h-full">
        </div>
        <div class="flex items-center justify-between gap-2 bg-matope-lightgreen dark:bg-swamp-bar px-4 py-2.5">
            <Link :href="'/kin/view/' + kin.slug" class="text-lg font-bold text-white hover:text-matope-tan after:absolute after:inset-0">{{ kin.name }}</Link>
            <gender-badge :gender="kin.gender"></gender-badge>
        </div>
        <div class="grow p-4 bg-matope-palegreen dark:bg-swamp-info">
            <dl class="grid grid-cols-[auto_1fr] gap-x-3 gap-y-1 text-sm">
                <dt class="text-matope-brown dark:text-swamp-muted">Owner</dt>
                <dd>
                    <Link v-if="kin.owner" :href="'/owner/' + kin.owner.slug" class="relative z-10 text-matope-darktan dark:text-swamp-link hover:text-matope-darkertan dark:hover:text-swamp-link-hover">{{ kin.owner.name }}</Link>
                    <span v-else class="text-gray-500 dark:text-swamp-faint">Unknown</span>
                </dd>
                <dt class="text-matope-brown dark:text-swamp-muted">Colorist</dt>
                <dd>
                    <Link v-if="kin.colourist" :href="'/colorist/' + kin.colourist.slug" class="relative z-10 text-matope-darktan dark:text-swamp-link hover:text-matope-darkertan dark:hover:text-swamp-link-hover">{{ kin.colourist.name }}</Link>
                    <span v-else class="text-gray-500 dark:text-swamp-faint">Unknown</span>
                </dd>
                <dt class="text-matope-brown dark:text-swamp-muted">Born</dt>
                <dd class="text-gray-700 dark:text-swamp-text-soft">{{ displayBirthdate(kin.birthdate) }}</dd>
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
