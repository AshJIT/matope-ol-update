<template>
    <nav v-if="paginator && paginator.last_page > 1" aria-label="Pagination" class="flex items-center justify-between">
        <div class="flex flex-1 items-center justify-between gap-3 lg:hidden">
            <Link v-if="!onFirstPage" preserve-state :href="previousPageUrl" :class="mobileButtonClass" rel="prev">‹ Prev</Link>
            <span v-else :class="mobileButtonClass" class="pointer-events-none opacity-40" aria-disabled="true">‹ Prev</span>

            <span class="flex items-center gap-2 text-sm text-matope-brown dark:text-swamp-muted">
                Page
                <input :key="paginator.current_page" type="number" inputmode="numeric" enterkeyhint="go" min="1" :max="paginator.last_page" :value="paginator.current_page" @change="jumpTo($event.target.value)" @focus="$event.target.select()" aria-label="Go to page" class="w-16 rounded-md border-matope-lightbrownalt dark:border-swamp-line bg-white dark:bg-swamp-field px-1 py-1 text-center text-sm font-bold text-matope-darkbrown dark:text-swamp-text focus:border-matope-darktan dark:focus:border-swamp-link focus:ring-matope-darktan dark:focus:ring-swamp-link">
                of {{ paginator.last_page.toLocaleString() }}
            </span>

            <Link v-if="hasMorePages" preserve-state :href="nextPageUrl" :class="mobileButtonClass" rel="next">Next ›</Link>
            <span v-else :class="mobileButtonClass" class="pointer-events-none opacity-40" aria-disabled="true">Next ›</span>
        </div>

        <div class="hidden lg:flex lg:flex-1 lg:items-center lg:justify-between">
            <div>
                <p class="text-sm text-gray-700 dark:text-swamp-text-soft leading-5">
                    Showing <span class="font-medium" v-text="firstItem"></span> to <span class="font-medium" v-text="lastItem"></span> of <span class="font-medium" v-text="total"></span> results
                </p>
            </div>

            <div class="relative z-0 inline-flex shadow-xs rounded-md">
                <Link preserve-state v-if="!onFirstPage" :href="previousPageUrl" class="relative inline-flex items-center px-2 py-2 text-sm font-medium text-matope-brown dark:text-swamp-muted bg-matope-lightbrown dark:bg-swamp-chip border border-matope-lightbrownalt dark:border-swamp-line rounded-l-md leading-5 hover:text-gray-800 dark:hover:text-swamp-text focus:z-10 focus:outline-hidden focus:ring-3 ring-gray-300 dark:ring-swamp-line-hover focus:border-blue-300 dark:focus:border-swamp-line-hover active:bg-gray-100 dark:active:bg-swamp-chip-hover active:text-matope-brown dark:active:text-swamp-text transition ease-in-out duration-150" rel="prev">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path clip-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" fill-rule="evenodd"/>
                    </svg>
                </Link>

                <div v-for="link in paginator.links">
                    <Link preserve-state v-if="!isFirstOrLastOrDots(link.label)" :class="{'bg-matope-darktan dark:bg-swamp-btn text-matope-lighttan' : link.active === true, 'bg-matope-lightbrown dark:bg-swamp-chip text-matope-brown dark:text-swamp-muted hover:text-gray-800 dark:hover:text-swamp-text' : link.active === false}" :href="link.url" class="relative inline-flex items-center px-4 py-2 -ml-px text-sm font-medium border border-matope-lightbrownalt dark:border-swamp-line leading-5 focus:z-10 focus:outline-hidden focus:ring-3 ring-gray-300 dark:ring-swamp-line-hover focus:border-blue-300 dark:focus:border-swamp-line-hover active:bg-gray-100 dark:active:bg-swamp-chip-hover active transition ease-in-out duration-150">
                        {{ link.label }}
                    </Link>

                    <span v-else-if="link.label==='...'" aria-disabled="true">
                        <span class="relative inline-flex items-center px-4 py-2 -ml-px text-sm font-medium bg-matope-lightbrown dark:bg-swamp-chip border border-matope-lightbrownalt dark:border-swamp-line cursor-default leading-5">
                            {{ link.label }}
                        </span>
                    </span>
                </div>

                <Link preserve-state v-if="hasMorePages" :href="nextPageUrl" class="relative inline-flex items-center px-2 py-2 -ml-px text-sm font-medium text-matope-brown dark:text-swamp-muted bg-matope-lightbrown dark:bg-swamp-chip border border-matope-lightbrownalt dark:border-swamp-line rounded-r-md leading-5 hover:text-gray-800 dark:hover:text-swamp-text focus:z-10 focus:outline-hidden focus:ring-3 ring-gray-300 dark:ring-swamp-line-hover focus:border-blue-300 dark:focus:border-swamp-line-hover active:bg-gray-100 dark:active:bg-swamp-chip-hover active:text-matope-brown dark:active:text-swamp-text transition ease-in-out duration-150">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path clip-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" fill-rule="evenodd"/>
                    </svg>
                </Link>
            </div>
        </div>
    </nav>
</template>

<script>
export default {
    name: "Paginator",
    props: {
        paginator: {
            current_page: Number,
            data: Array,
            first_page_url: String,
            from: Number,
            last_page: Number,
            last_page_url: String,
            links: Array,
            next_page_url: String,
            path: String,
            per_page: Number,
            prev_page_url: String,
            to: Number,
            total: Number,
        }
    },

    data() {
        return {
            mobileButtonClass: "inline-flex items-center rounded-full border border-matope-lightbrownalt dark:border-swamp-line bg-matope-lightbrown dark:bg-swamp-chip px-4 py-2 text-sm font-semibold text-matope-darkbrown dark:text-swamp-text hover:bg-matope-tan dark:hover:bg-swamp-chip-hover transition-colors",
        }
    },

    methods: {
        jumpTo(requestedPage) {
            const page = Math.min(Math.max(parseInt(requestedPage) || 1, 1), this.paginator.last_page);
            if (page === this.paginator.current_page) {
                return;
            }

            const url = new URL(this.paginator.first_page_url, window.location.origin);
            const pageParameter = [...url.searchParams.keys()].find(key => key === "page" || key.endsWith("_page")) ?? "page";
            url.searchParams.set(pageParameter, page);
            this.$inertia.visit(url.toString(), { preserveState: true });
        },

        isFirstOrLastOrDots(label) {
            return label.includes('Next') || label.includes('Previous') || label.includes('...')
        },
    },

    computed: {
        onFirstPage() {
            return this.paginator.current_page === 1;
        },

        hasMorePages() {
            return this.paginator.current_page < this.paginator.last_page;
        },

        nextPageUrl() {
            return this.paginator.next_page_url;
        },

        previousPageUrl() {
            return this.paginator.prev_page_url;
        },

        firstItem() {
            return this.paginator.from;
        },

        lastItem() {
            return this.paginator.to;
        },

        total() {
            return this.paginator.total;
        },
    }
}
</script>

