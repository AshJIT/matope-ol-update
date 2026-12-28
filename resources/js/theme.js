import { ref } from 'vue';

export const isDark = ref(document.documentElement.classList.contains('dark'));

let savedTheme = null;

function readSavedTheme() {
    try {
        return localStorage.getItem('theme');
    } catch {
        return savedTheme;
    }
}

function saveTheme(theme) {
    savedTheme = theme;
    try {
        localStorage.setItem('theme', theme);
    } catch {
        // Storage unavailable: the theme still changes but isn't saved
    }
}

function applyTheme(dark) {
    isDark.value = dark;
    document.documentElement.classList.toggle('dark', dark);
}

export function toggleTheme() {
    applyTheme(!isDark.value);
    saveTheme(isDark.value ? 'dark' : 'light');
}

window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', (event) => {
    if (!readSavedTheme()) {
        applyTheme(event.matches);
    }
});
