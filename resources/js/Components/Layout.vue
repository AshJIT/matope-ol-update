<template>
    <div>
        <navbar></navbar>
        <div class="sm:py-12 bg-linear-to-b from-matope-darktan dark:from-swamp-page-top to-matope-tan dark:to-swamp-page min-h-screen">
            <div class="max-w-(--breakpoint-2xl) mx-auto sm:px-6 lg:px-8">
                <div class="bg-matope-lighttan dark:bg-swamp-panel overflow-hidden shadow-xl sm:rounded-lg px-5">
                    <slot></slot>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
    import Navbar from "@/Components/Nav";

    export default {
        components: {
             Navbar,
        }
    }
</script>