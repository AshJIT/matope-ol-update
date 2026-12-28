<template>
    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-linear-to-b from-matope-darktan to-matope-tan dark:from-swamp-page dark:to-swamp-page">
        <div>
            <slot name="logo" />
        </div>

        <div class="w-full sm:max-w-md mt-6 px-6 py-4 bg-matope-lighttan dark:bg-swamp-card shadow-md overflow-hidden sm:rounded-lg">
            <slot />
        </div>
    </div>
</template>
