<template>
<nav class="flex items-center flex-wrap md:justify-between bg-matope-green dark:bg-swamp-nav p-6">
  <div class="flex flex-wrap lg:flex-no-wrap items-center justify-center md:justify-between text-white mr-6">
    <Link href="/">
        <img src="/images/site_logo.png" alt="Matope home of the kimeti">
    </Link>
    <Link href="https://matope-swamp.com/forums/">
      <img src="/images/dajointheforums.png" alt="Join the forums">
    </Link>
  </div>

  <div class="flex w-full md:w-auto justify-center gap-8 py-3 md:py-0 md:ml-auto lg:ml-0 lg:mr-auto">
    <Link v-for="section in sections" :key="section.href" :href="section.href" :aria-current="isActive(section) ? 'page' : null" :class="isActive(section) ? 'border-matope-tan text-white' : 'border-transparent text-matope-lighttan hover:text-white hover:border-matope-lighttan/50'" class="border-b-2 pb-1 text-lg font-semibold transition-colors">{{ section.title }}</Link>
  </div>

  <div class="flex w-full items-center gap-3 lg:w-1/3 md:pt-3 lg:pt-0">
    <search @input="search"></search>
    <theme-toggle></theme-toggle>
  </div>
</nav>
</template>

<script>
  import Search from '@/Components/Search';
  import ThemeToggle from '@/Components/ThemeToggle';

  export default {
    components: { Search, ThemeToggle },
    data: function() {
      return {
        sections: [
          { title: "Kindex", href: "/kin", prefix: "/kin" },
          { title: "Petdex", href: "/familiars", prefix: "/familiar" },
          { title: "Owners", href: "/owners", prefix: "/owner" },
        ],
      }
    },
    methods: {
      isActive: function(section) {
        return this.$page.url.startsWith(section.prefix);
      },
      search: function(searchTerm) {
        this.$inertia.visit(searchTerm ? '/search' : '/', {
          data: searchTerm ? { q: searchTerm } : {},
        });
      }
    }
  }
</script>