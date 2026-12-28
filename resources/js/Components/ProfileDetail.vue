<template>
    <div>
        <dt class="text-xs font-semibold uppercase tracking-wider text-matope-brown dark:text-swamp-muted">{{ label }}</dt>
        <dd class="mt-1 font-semibold text-matope-darkbrown dark:text-swamp-text break-words"><slot></slot></dd>
    </div>
</template>

<script>
    export default {
        props: {
            label: { type: String, required: true },
        },
    }
</script>
