<template>
    <span v-if="badge" :title="gender.name" :aria-label="gender.name" :class="badge.colour" class="shrink-0 inline-flex items-center justify-center h-6 w-6 rounded-full text-matope-darkbrown text-base font-black [-webkit-text-stroke:1px_currentColor] leading-none shadow-sm">{{ badge.symbol }}</span>
</template>

<script>
    export default {
        props: {
            gender: Object,
        },
        computed: {
            badge: function() {
                return {
                    male: { symbol: "♂", colour: "bg-matope-tan" },
                    female: { symbol: "♀", colour: "bg-matope-lightbrownalt" },
                }[this.gender?.name?.toLowerCase()];
            }
        },
    }
</script>
