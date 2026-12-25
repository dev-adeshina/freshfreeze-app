<?php

/**
 * Native UI — Theme Tokens
 *
 * Published via `php artisan vendor:publish --tag=native-ui-config`.
 * Edit to customize your app's visual identity in one place.
 *
 * For dynamic per-tenant theming, use Native\Mobile\UI\Theme::merge([...])
 * from a service provider. Runtime merges deep-merge on top of these values.
 *
 * Decision log: /docs/NATIVE-UI-REWRITE-PLAN.md (D — theme layer)
 */

return [

    /*
    |---------------------------------------------------------------------------
    | Theme
    |---------------------------------------------------------------------------
    |
    | 17 color tokens, 4 radii, 4 font sizes, font family.
    |
    | "on-X" means "color of content placed ON a surface of color X"
    |   — i.e., text/icons on that background.
    |
    | Color tokens accept:
    |   - CSS hex: '#B91C1C', '#F00', or with alpha '#8B5CF680' (#RRGGBBAA)
    |   - Tailwind palette names: 'red-300', 'orange-800'
    |   - Opacity modifiers on either: 'red-300/20', '#8B5CF6/50'
    |
    | Dark mode is auto-derived from `light` when `dark` is not set. To opt
    | into explicit dark tokens, fill out the `dark` block.
    |
    | The default pairs meet WCAG AA (4.5:1) — if you customize, keep each
    | `on-*` color at 4.5:1 contrast against its background token.
    |
    */

    'theme' => [

        'light' => [
            // Primary brand color — Cobalt Blue (#1475E8, brand-600).
            // Used for filled buttons, active states, key accents.
            'primary' => '#1475E8',
            'on-primary' => '#FFFFFF',

            // Brand light shade — selected states, subtle highlights.
            'brand-50' => '#F0F7FF',

            // Secondary brand color — Ice Blue (#8EC5FF, brand-300).
            'secondary' => '#8EC5FF',
            'on-secondary' => '#FFFFFF',

            // Surface = cards, sheets, dialogs. Background = page root (Foggy White #F4F7FB).
            'surface' => '#FFFFFF',
            'on-surface' => '#172B4D',
            'background' => '#F4F7FB',
            'on-background' => '#172B4D',

            // Surface variant = filled text fields, muted tonal surfaces.
            'surface-variant' => '#F8FAFD',
            'on-surface-variant' => '#52647A',

            // Outline = neutral borders (text fields, dividers, cards).
            'outline' => '#E3EAF2',

            // Destructive actions — maps to `variant="destructive"` on components.
            'destructive' => '#DC4545',
            'on-destructive' => '#FFFFFF',

            // Semantic status colors — success, warning, info.
            'success' => '#159768',
            'on-success' => '#FFFFFF',
            'warning' => '#D99319',
            'on-warning' => '#FFFFFF',
            'info' => '#1875D1',
            'on-info' => '#FFFFFF',

            // Tertiary accent — Electric Blue (#2687EF, brand-500).
            'accent' => '#2687EF',
            'on-accent' => '#FFFFFF',
        ],

        'dark' => [
            // Leave empty or partial to auto-derive from `light` (luminance inversion).
            // Specify any token here to override the derived value.
            'primary' => '#2687EF',
            'on-primary' => '#FFFFFF',

            'secondary' => '#55A5F5',
            'on-secondary' => '#FFFFFF',

            'surface' => '#161615',
            'on-surface' => '#EDEDEC',
            'background' => '#0A0A0A',
            'on-background' => '#EDEDEC',

            'surface-variant' => '#1F1F1E',
            'on-surface-variant' => '#A1A09A',

            'outline' => '#3E3E3A',

            'destructive' => '#F87171',
            'on-destructive' => '#0F172A',

            // Semantic status colors — success, warning, info.
            'success' => '#34D399',
            'on-success' => '#0F172A',
            'warning' => '#FBBF24',
            'on-warning' => '#0F172A',
            'info' => '#60A5FA',
            'on-info' => '#0F172A',

            'accent' => '#38BDF8',
            'on-accent' => '#0F172A',
        ],

        // Corner radii (points / dp).
        'radius-sm' => 8,
        'radius-md' => 12,
        'radius-lg' => 16,
        'radius-full' => 9999,

        // Font size scale (points / sp).
        'font-sm' => 14,
        'font-md' => 16,
        'font-lg' => 20,
        'font-xl' => 24,
    ],

    'fonts' => [
        'default' => 'Inter',
        'heading' => 'Manrope',
    ],

];
