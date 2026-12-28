<template>
    <Head :title="familiar.name" />
    <profile :name="familiar.name" :image="familiar.current_image_url" :edit-url="'/admin/familiar/edit/' + familiar.id">
        <template #title>
            <h1 class="w-full text-center text-3xl font-bold text-matope-darkbrown dark:text-swamp-text md:w-auto md:text-left">{{ familiar.name }}</h1>
        </template>

        <template #caption v-if="familiar.species">
            <span class="text-lg italic text-matope-brown dark:text-swamp-muted">{{ familiar.species.name }}</span>
        </template>

        <template #details>
            <profile-detail label="Kin">
                <Link v-if="familiar.kin" :href="'/kin/view/' + familiar.kin.slug" class="text-matope-darktan dark:text-swamp-link underline decoration-matope-tan dark:decoration-swamp-line-hover decoration-2 underline-offset-4 hover:text-matope-darkertan dark:hover:text-swamp-link-hover hover:decoration-matope-darktan dark:hover:decoration-swamp-link">{{ familiar.kin.name }}</Link>
                <span v-else class="font-normal italic text-matope-brown dark:text-swamp-muted">None</span>
            </profile-detail>
            <profile-detail label="Owner">
                <Link v-if="familiar.owner" :href="'/owner/' + familiar.owner.slug" class="text-matope-darktan dark:text-swamp-link underline decoration-matope-tan dark:decoration-swamp-line-hover decoration-2 underline-offset-4 hover:text-matope-darkertan dark:hover:text-swamp-link-hover hover:decoration-matope-darktan dark:hover:decoration-swamp-link">{{ familiar.owner.name }}</Link>
                <span v-else class="font-normal italic text-matope-brown dark:text-swamp-muted">Unknown</span>
            </profile-detail>
            <profile-detail label="Colorist">
                <Link v-if="familiar.colourist" :href="'/colorist/' + familiar.colourist.slug" class="text-matope-darktan dark:text-swamp-link underline decoration-matope-tan dark:decoration-swamp-line-hover decoration-2 underline-offset-4 hover:text-matope-darkertan dark:hover:text-swamp-link-hover hover:decoration-matope-darktan dark:hover:decoration-swamp-link">{{ familiar.colourist.name }}</Link>
                <span v-else class="font-normal italic text-matope-brown dark:text-swamp-muted">None</span>
            </profile-detail>
        </template>

        <template #actions>
            <div class="flex flex-wrap gap-3">
                <copy-button label="Copy uncert link" :value="familiar.current_image_url"></copy-button>
                <copy-button v-if="familiar.cert_url" label="Copy cert link" :value="familiar.cert_url"></copy-button>
            </div>
        </template>
    </profile>
</template>

<script>
    import Profile from "@/Components/Profile";
    import ProfileDetail from "@/Components/ProfileDetail";
    import CopyButton from "@/Components/CopyButton";

    export default {
        props: {
            familiar: Object,
        },
        components: { Profile, ProfileDetail, CopyButton },
    }
</script>
