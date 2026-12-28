<template>
    <a :href="href" target="_blank" class="shrink-0 inline-flex items-center gap-2 rounded-full bg-matope-darktan dark:bg-swamp-btn px-4 py-1.5 text-sm font-semibold text-matope-lighttan shadow-sm hover:bg-matope-darkertan dark:hover:bg-swamp-btn-hover transition-colors">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-4 w-4" aria-hidden="true">
            <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z" />
        </svg>
        Edit
    </a>
</template>

<script>
    export default {
        props: {
            href: { type: String, required: true },
        },
    }
</script>
