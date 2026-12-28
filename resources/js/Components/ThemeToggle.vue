<template>
    <button type="button" role="switch" :aria-checked="isDark" aria-label="Dark theme" :title="isDark ? 'Switch to light theme' : 'Switch to dark theme'" @click="toggleTheme" class="shrink-0 rounded-md p-2 text-matope-lighttan hover:text-white transition-colors">
        <icon :type="isDark ? 'sun' : 'moon'"></icon>
    </button>
</template>

<script>
    import Icon from "@/Components/Icon";
    import { isDark, toggleTheme } from "@/theme";

    export default {
        components: { Icon },
        setup: () => ({ isDark, toggleTheme }),
    }
</script>
