<template>
    <span v-if="badge" :title="gender.name" role="img" :aria-label="gender.name" :class="badge.colour" class="shrink-0 inline-flex items-center justify-center h-6 w-6 rounded-full text-matope-darkbrown shadow-sm">
        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <template v-if="badge.male">
                <circle cx="10" cy="14" r="6" />
                <path d="M14.5 9.5 20 4M14 4h6v6" />
            </template>
            <template v-else>
                <circle cx="12" cy="9" r="6" />
                <path d="M12 15v7M8.5 19h7" />
            </template>
        </svg>
    </span>
</template>

<script>
    export default {
        props: {
            gender: Object,
        },
        computed: {
            badge: function() {
                return {
                    male: { male: true, colour: "bg-matope-tan" },
                    female: { male: false, colour: "bg-matope-lightbrownalt" },
                }[this.gender?.name?.toLowerCase()];
            }
        },
    }
</script>
