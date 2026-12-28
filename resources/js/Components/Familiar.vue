<template>
    <div class="relative flex flex-col bg-white dark:bg-swamp-card rounded-lg border border-matope-lightbrownalt dark:border-swamp-line shadow-md hover:shadow-xl dark:hover:border-swamp-line-hover transition-shadow overflow-hidden">
        <div class="h-64 flex items-center justify-center bg-matope-lightbrown/60 dark:bg-swamp-art" v-show="showImages">
            <img :src="familiar.current_image_url" :alt="familiar.name" loading="lazy" class="max-w-full max-h-full">
        </div>
        <div class="bg-matope-lightgreen dark:bg-swamp-bar px-4 py-2.5">
            <Link :href="'/familiar/view/' + familiar.slug" class="block text-lg font-bold text-white hover:text-matope-tan after:absolute after:inset-0">{{ familiar.name }}</Link>
            <p v-if="familiar.species" class="text-sm font-medium italic text-matope-lighttan">{{ familiar.species.name }}</p>
        </div>
        <div class="grow p-4 bg-matope-palegreen dark:bg-swamp-info">
            <dl class="grid grid-cols-[auto_1fr] gap-x-3 gap-y-1 text-sm">
                <dt class="text-matope-brown dark:text-swamp-muted">Owner</dt>
                <dd>
                    <template v-if="familiar.kin">
                        <Link :href="'/kin/view/' + familiar.kin.slug" class="relative z-10 text-matope-darktan dark:text-swamp-link hover:text-matope-darkertan dark:hover:text-swamp-link-hover">{{ familiar.kin.name }}</Link>
                        <template v-if="familiar.owner"> (<Link :href="'/owner/' + familiar.owner.slug" class="relative z-10 text-matope-darktan dark:text-swamp-link hover:text-matope-darkertan dark:hover:text-swamp-link-hover">{{ familiar.owner.name }}</Link>)</template>
                    </template>
                    <Link v-else-if="familiar.owner" :href="'/owner/' + familiar.owner.slug" class="relative z-10 text-matope-darktan dark:text-swamp-link hover:text-matope-darkertan dark:hover:text-swamp-link-hover">{{ familiar.owner.name }}</Link>
                    <span v-else class="text-gray-500 dark:text-swamp-faint">Unknown</span>
                </dd>
                <dt class="text-matope-brown dark:text-swamp-muted">Colorist</dt>
                <dd>
                    <Link v-if="familiar.colourist" :href="'/colorist/' + familiar.colourist.slug" class="relative z-10 text-matope-darktan dark:text-swamp-link hover:text-matope-darkertan dark:hover:text-swamp-link-hover">{{ familiar.colourist.name }}</Link>
                    <span v-else class="text-gray-500 dark:text-swamp-faint">Unknown</span>
                </dd>
            </dl>
        </div>
    </div>
</template>

<script>
    export default {
        props: {
            familiar: {
                type: Object,
                required: true,
            },
            showImages: {
                type: Boolean,
                required: true,
            }
        },
    }
</script>
