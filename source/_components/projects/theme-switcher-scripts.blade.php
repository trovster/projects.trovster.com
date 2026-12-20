<script>
    window.ProjectThemes = {{ Illuminate\Support\Js::from(\App\Support\Themes::config()) }};

    (() => {
        const projectThemeConfig = window.ProjectThemes;
        const themes = projectThemeConfig.themes || {};
        const fallback = projectThemeConfig.defaultTheme;
        let theme = fallback;

        try {
            theme = localStorage.getItem('project-theme') || fallback;
        } catch (error) {
            theme = fallback;
        }

        document.documentElement.dataset.projectTheme = Object.prototype.hasOwnProperty.call(themes, theme)
            ? theme
            : fallback;
    })();
</script>
