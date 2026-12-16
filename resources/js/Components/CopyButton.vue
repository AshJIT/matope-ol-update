<template>
    <button type="button" @click="copy" class="inline-flex items-center rounded-md border border-matope-green bg-matope-green px-4 py-1.5 text-sm font-semibold text-matope-lighttan hover:bg-matope-green/85 hover:text-white transition-colors">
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
