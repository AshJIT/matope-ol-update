<template>
    <Head :title="kin.name" />
    <profile :name="kin.name" :image="kin.current_image_url" :edit-url="'/admin/kin/edit/' + kin.id">
        <template #title>
            <h1 class="flex w-full flex-col items-center gap-1 text-center text-3xl font-bold text-matope-darkbrown md:w-auto md:flex-row md:gap-2 md:text-left">
                {{ kin.name }}
                <gender-badge :gender="kin.gender"></gender-badge>
            </h1>
        </template>

        <template #details>
            <profile-detail label="Owner">
                <Link v-if="kin.owner" :href="'/owner/' + kin.owner.slug" class="text-matope-darktan underline decoration-matope-tan decoration-2 underline-offset-4 hover:text-matope-darkertan hover:decoration-matope-darktan">{{ kin.owner.name }}</Link>
                <span v-else class="font-normal italic text-matope-brown">Unknown</span>
            </profile-detail>
            <profile-detail label="Born">{{ displayBirthdate(kin.birthdate) }}</profile-detail>
            <profile-detail label="Gender">{{ kin.gender?.name ?? "Unknown" }}</profile-detail>
            <profile-detail label="Species">{{ kin.species?.name ?? "Unknown" }}</profile-detail>
            <profile-detail label="Colorist">
                <Link v-if="kin.colourist" :href="'/colorist/' + kin.colourist.slug" class="text-matope-darktan underline decoration-matope-tan decoration-2 underline-offset-4 hover:text-matope-darkertan hover:decoration-matope-darktan">{{ kin.colourist.name }}</Link>
                <span v-else class="font-normal italic text-matope-brown">None</span>
            </profile-detail>
            <profile-detail label="Parents" class="md:col-span-full">
                <Link v-if="kin.mother" :href="'/kin/view/' + kin.mother.slug" class="text-matope-darktan underline decoration-matope-tan decoration-2 underline-offset-4 hover:text-matope-darkertan hover:decoration-matope-darktan">{{ kin.mother.name }}</Link>
                <span v-else class="font-normal italic text-matope-brown">Unknown</span>
                <span class="px-2 text-matope-brown">×</span>
                <Link v-if="kin.father" :href="'/kin/view/' + kin.father.slug" class="text-matope-darktan underline decoration-matope-tan decoration-2 underline-offset-4 hover:text-matope-darkertan hover:decoration-matope-darktan">{{ kin.father.name }}</Link>
                <span v-else class="font-normal italic text-matope-brown">Unknown</span>
            </profile-detail>
        </template>

        <template #actions>
            <div class="flex flex-wrap gap-3">
                <copy-button label="Copy uncert link" :value="kin.current_image_url"></copy-button>
                <copy-button label="Copy cert link" :value="certLink"></copy-button>
            </div>
            <p class="mt-2 text-xs text-matope-brown">Cert links may not work for older kin.</p>
        </template>

        <section v-if="children.length > 0" class="py-5">
            <h2 class="text-3xl font-bold text-matope-darkbrown pb-3 border-b border-matope-lightbrownalt">
                Children <span class="text-base font-normal text-matope-brown">({{ children.length }})</span>
            </h2>

            <div v-for="(litter, birthdate) in litters" :key="birthdate" class="pt-6">
                <p class="font-semibold text-matope-darkbrown">
                    <Link v-if="litter[0].mother" :href="'/kin/view/' + litter[0].mother.slug" class="text-matope-darktan underline decoration-matope-tan decoration-2 underline-offset-4 hover:text-matope-darkertan hover:decoration-matope-darktan">{{ litter[0].mother.name }}</Link>
                    <span v-else>Unknown</span>
                    <span class="px-1 text-matope-brown">×</span>
                    <Link v-if="litter[0].father" :href="'/kin/view/' + litter[0].father.slug" class="text-matope-darktan underline decoration-matope-tan decoration-2 underline-offset-4 hover:text-matope-darkertan hover:decoration-matope-darktan">{{ litter[0].father.name }}</Link>
                    <span v-else>Unknown</span>
                    <span class="font-normal text-matope-brown">· Born {{ displayBirthdate(litter[0].birthdate) }}</span>
                </p>
                <div class="card-grid pt-4">
                    <kin-card v-for="child in litter" :key="child.id" :kin="child" :showImages="true"></kin-card>
                </div>
            </div>
        </section>

        <section v-if="familiars.length > 0" class="py-5">
            <h2 class="text-3xl font-bold text-matope-darkbrown pb-3 border-b border-matope-lightbrownalt">
                Familiars <span class="text-base font-normal text-matope-brown">({{ familiars.length }})</span>
            </h2>
            <div class="card-grid 2xl:grid-cols-5 py-6">
                <familiar v-for="pet in familiars" :key="pet.id" :familiar="pet" :showImages="true"></familiar>
            </div>
        </section>
    </profile>
</template>

<script>
    import Profile from "@/Components/Profile";
    import ProfileDetail from "@/Components/ProfileDetail";
    import KinCard from "@/Components/Kin";
    import Familiar from "@/Components/Familiar";
    import GenderBadge from "@/Components/GenderBadge";
    import CopyButton from "@/Components/CopyButton";
    import birthdate from "../Mixins/birthdate";

    export default {
        props: {
            kin: Object,
            children: Array,
            familiars: Array,
        },
        components: { Profile, ProfileDetail, KinCard, Familiar, GenderBadge, CopyButton },
        mixins: [ birthdate ],
        computed: {
            certLink: function() {
                return this.kin.current_image_url.replace('_uncert.png', '.gif');
            },
            litters: function() {
                return Object.groupBy(this.children, child => child.birthdate);
            },
        },
    }
</script>
