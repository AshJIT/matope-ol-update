<template>
    <form class="flex flex-wrap items-end justify-end gap-3" @change="apply">
        <label v-for="field in fields" :key="field.name" class="flex grow flex-col gap-1 text-xs font-semibold uppercase tracking-wider text-matope-brown sm:grow-0">
            {{ field.label }}
            <select :name="field.name" :value="currentValue(field.name)" class="rounded-md border-matope-lightbrownalt py-1.5 text-sm font-normal normal-case tracking-normal text-matope-darkbrown">
                <option v-for="option in field.options" :key="option.value" :value="option.value">{{ option.label }}</option>
            </select>
        </label>
        <button v-if="active" type="button" @click="visit([])" class="rounded-md border border-matope-green bg-matope-green px-4 py-1.5 text-sm font-semibold text-matope-lighttan hover:bg-matope-green/85 hover:text-white transition-colors">Clear</button>
    </form>
</template>

<script>
    export default {
        props: {
            fields: { type: Array, required: true },
            pageName: { type: String, default: "page" },
        },
        computed: {
            query() {
                return new URLSearchParams(this.$page.url.split("?")[1]);
            },
            active() {
                return this.fields.some((field) => this.currentValue(field.name) !== "");
            },
        },
        methods: {
            currentValue(name) {
                return this.query.get(name) ?? "";
            },
            apply(event) {
                this.visit([...new FormData(event.currentTarget)]);
            },
            visit(entries) {
                const params = new URLSearchParams(this.query);
                [...this.fields.map((field) => field.name), this.pageName].forEach((name) => params.delete(name));
                entries.filter(([, value]) => value.trim() !== "").forEach(([name, value]) => params.set(name, value.trim()));
                this.$inertia.visit(`${this.$page.url.split("?")[0]}?${params}`, { preserveState: true, preserveScroll: true });
            },
        },
    }
</script>
