<template>
    <Link :href="'/owner/' + owner.slug" class="group bg-white dark:bg-swamp-card rounded-lg border border-matope-lightbrownalt dark:border-swamp-line shadow-md hover:shadow-xl dark:hover:border-swamp-line-hover transition-shadow p-4 flex items-center gap-4">
        <div class="shrink-0 text-white bg-matope-brown dark:bg-swamp-btn group-hover:bg-matope-darktan dark:group-hover:bg-swamp-btn-hover rounded-full h-16 w-16 flex items-center justify-center">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-9 h-9" aria-hidden="true">
                <path fill-rule="evenodd" d="M7.5 6a4.5 4.5 0 119 0 4.5 4.5 0 01-9 0zM3.751 20.105a8.25 8.25 0 0116.498 0 .75.75 0 01-.437.695A18.683 18.683 0 0112 22.5c-2.786 0-5.433-.608-7.812-1.7a.75.75 0 01-.437-.695z" clip-rule="evenodd" />
            </svg>
        </div>
        <div class="min-w-0">
            <p class="text-lg font-bold text-matope-darkbrown dark:text-swamp-text group-hover:text-matope-darktan dark:group-hover:text-swamp-link truncate">{{ owner.name }}</p>
            <p class="text-sm text-matope-brown dark:text-swamp-muted">{{ owner.kin_count }} Kin · {{ owner.familiar_count }} Familiars</p>
        </div>
    </Link>
</template>

<script>
    export default {
        props: {
            owner: {
                type: Object,
                required: true,
            },
        },
    }
</script>
