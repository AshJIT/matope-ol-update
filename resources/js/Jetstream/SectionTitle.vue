<template>
    <div class="md:col-span-1 flex justify-between">
        <div class="px-4 sm:px-0">
            <h3 class="text-lg font-medium text-matope-darkbrown dark:text-swamp-text">
                <slot name="title"></slot>
            </h3>

            <p class="mt-1 text-sm text-matope-brown dark:text-swamp-muted">
                <slot name="description"></slot>
            </p>
        </div>

        <div class="px-4 sm:px-0">
            <slot name="aside"></slot>
        </div>
    </div>
</template>
