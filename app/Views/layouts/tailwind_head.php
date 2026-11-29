<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= esc($title ?? 'UrbanGreen Bandar Lampung') ?></title>
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<script id="tailwind-config">
globalThis.tailwind = globalThis.tailwind || {};
globalThis.tailwind.config = {
  darkMode: 'class',
  theme: {
    extend: {
      colors: {
        'brand-green': '#2E7D32',
        'dark-green': '#1B4332',
        'secondary-green': '#52A675',
        'light-green': '#E8F5E9',
        'main-text': '#263238',
        'secondary-text': '#64748B',
        'warning': '#F59E0B',
        'warning-container': '#FEF3C7',
        'on-warning-container': '#92400E',
        'danger': '#DC2626',
        'danger-container': '#FEE2E2',
        'on-danger-container': '#991B1B',
        'info': '#2563EB',
        'info-container': '#DBEAFE',
        'on-info-container': '#1E40AF',
        'success': '#2E7D32',
        'success-container': '#E8F5E9',
        'on-success-container': '#1B4332',
        'light-primary': '#2E7D32',
        'light-on-primary': '#FFFFFF',
        'light-primary-container': '#E8F5E9',
        'light-on-primary-container': '#1B4332',
        'light-secondary': '#1B4332',
        'light-on-secondary': '#FFFFFF',
        'light-secondary-container': '#9CF2BB',
        'light-on-secondary-container': '#0B6C41',
        'light-error': '#DC2626',
        'light-on-error': '#FFFFFF',
        'light-error-container': '#FEE2E2',
        'light-on-error-container': '#991B1B',
        'light-background': '#F7F9F7',
        'light-on-background': '#263238',
        'light-surface': '#FFFFFF',
        'light-surface-dim': '#E6E9E7',
        'light-surface-bright': '#FFFFFF',
        'light-surface-container-lowest': '#FFFFFF',
        'light-surface-container-low': '#F7F9F7',
        'light-surface-container': '#EFF3EF',
        'light-surface-container-high': '#E6ECE6',
        'light-surface-container-highest': '#DCE4DC',
        'light-on-surface': '#263238',
        'light-surface-variant': '#E8F5E9',
        'light-on-surface-variant': '#606F86',
        'light-outline': '#94A3B8',
        'light-outline-variant': '#E2E8E2',
        'light-inverse-surface': '#1B4332',
        'light-inverse-on-surface': '#F7F9F7',
        'light-inverse-primary': '#88D982',
      },
      borderRadius: {
        'sm': '4px',
        'DEFAULT': '8px',
        'md': '12px',
        'lg': '16px',
        'xl': '24px',
        'full': '9999px',
      },
      spacing: {
        'gutter-xs': '4px',
        'gutter-sm': '8px',
        'gutter-md': '16px',
        'gutter-lg': '24px',
        'gutter-xl': '32px',
        'section': '64px',
        'page-margin': '24px',
      },
      fontFamily: {
        'display': ['"Plus Jakarta Sans"', 'sans-serif'],
        'headline': ['"Plus Jakarta Sans"', 'sans-serif'],
        'title': ['"Inter"', 'sans-serif'],
        'body': ['"Inter"', 'sans-serif'],
        'label': ['"Inter"', 'sans-serif'],
        'mono': ['"Source Code Pro"', 'monospace'],
      },
      fontSize: {
        'display-lg': ['44px', { lineHeight: '52px', letterSpacing: '-0.5px', fontWeight: '800' }],
        'display-lg-mobile': ['30px', { lineHeight: '38px', letterSpacing: '-0.25px', fontWeight: '800' }],
        'headline-lg': ['32px', { lineHeight: '40px', letterSpacing: '-0.25px', fontWeight: '700' }],
        'headline-md': ['24px', { lineHeight: '32px', letterSpacing: '-0.15px', fontWeight: '700' }],
        'headline-sm': ['20px', { lineHeight: '28px', letterSpacing: '0px', fontWeight: '600' }],
        'title-lg': ['18px', { lineHeight: '26px', letterSpacing: '0px', fontWeight: '600' }],
        'title-md': ['16px', { lineHeight: '24px', letterSpacing: '0px', fontWeight: '600' }],
        'body-lg': ['16px', { lineHeight: '24px', letterSpacing: '0px', fontWeight: '400' }],
        'body-md': ['14px', { lineHeight: '20px', letterSpacing: '0px', fontWeight: '400' }],
        'body-sm': ['12px', { lineHeight: '16px', letterSpacing: '0.1px', fontWeight: '400' }],
        'label-lg': ['14px', { lineHeight: '20px', letterSpacing: '0px', fontWeight: '600' }],
        'label-md': ['12px', { lineHeight: '16px', letterSpacing: '0.2px', fontWeight: '600' }],
        'label-sm': ['11px', { lineHeight: '14px', letterSpacing: '0.2px', fontWeight: '600' }],
        'mono-md': ['13px', { lineHeight: '18px', letterSpacing: '0px', fontWeight: '500' }],
      },
    },
  },
};
</script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&family=Source+Code+Pro:wght@500;600&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
<style>
.material-symbols-outlined, .material-symbols-rounded, .material-symbols-sharp, .material-icons {
  display: inline-block; width: 1em; height: 1em; line-height: 1 !important;
  box-sizing: content-box; overflow: hidden; white-space: nowrap; direction: ltr; vertical-align: middle;
}
</style>
<?php if (! empty($useLeaflet)): ?>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="">
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
<?php endif; ?>
<?php if (! empty($useChartJs)): ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<?php endif; ?>

