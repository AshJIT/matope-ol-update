<template>
    <button type="button" @click="copy" class="inline-flex items-center rounded-full border border-matope-darktan px-4 py-1.5 text-sm font-semibold text-matope-darktan hover:bg-matope-darktan hover:text-matope-lighttan transition-colors">
        {{ copied ? "Copied!" : label }}
    </button>
</template>

<script>
    export default {
        props: {
            label: { type: String, required: true },
            value: { type: String, default: "" },
        },
        data: function() {
            return {
                copied: false,
            }
        },
        methods: {
            copy: async function() {
                await navigator.clipboard.writeText(this.value ?? "");
                this.copied = true;
                setTimeout(() => this.copied = false, 1500);
            }
        },
    }
</script>
