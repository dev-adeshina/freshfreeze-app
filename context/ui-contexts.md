# FRESH FREEZE — Mobile UI Design System

**Status:** Authoritative visual design specification for the mobile customer app  
**Applies to:** NativePHP mobile application, Android and iOS  
**Design source:** The approved FRESH FREEZE Home HTML prototype and the supplied FRESH FREEZE reference screens  
**Purpose:** Define the visual language, design tokens, component dimensions, typography, image treatment and responsive rules used across all customer screens.

> This document controls visual styling and reusable component rules. The Unit 001 specification still controls implementation scope and architecture. `project-overview.md` controls business context. Screen-specific reference documents control each screen's composition and content hierarchy.

---

## 1. Design direction

Build a polished, compact, premium frozen-food shopping application.

The visual direction is:
- Clean, bright and food-focused.
- Confident blue brand identity on a very light cool background.
- Compact controls and carefully managed whitespace.
- Real food photography, not illustrated or emoji-like product substitutes.
- White cards with subtle borders and restrained shadows.
- Strong but restrained typography.
- Clear navigation and obvious shopping actions.

The app must feel like a purpose-built mobile commerce app, not a desktop dashboard squeezed onto a phone and not a default NativePHP starter screen.

### Design priorities

1. Product photography and product discovery.
2. Clear product names, prices and purchase actions.
3. Compact, consistent layout.
4. Reliable primary and back navigation.
5. Legibility at realistic phone dimensions.
6. Consistent components across every screen.

Do not invent a different visual direction screen by screen.

---

## 2. Design authority and implementation hierarchy

Use the following authority order:

1. `AGENTS.md` — repository instructions.
2. `context/specs/units/001-nativephp-application-foundation.md` — Unit 001 scope and acceptance criteria.
3. `context/ai-workflow-rules.md` — implementation workflow and safeguards.
4. `context/project-overview.md` — product and business context.
5. **This document** — global visual design tokens and component rules.
6. `context/design-references/home-screen.md` and other screen-specific design documents — screen composition and layout.
7. Supplied approved visual references — visual comparison targets.
8. `fresh_freeze_home_reference.html` — interactive visual example and supplementary sizing reference.

If a conflict is found, report it before silently overriding a higher-authority project requirement.

The HTML prototype is not production application logic and must not be embedded as a WebView shortcut. Recreate its design using the existing NativePHP architecture.

---

## 3. Colour tokens

Use these tokens consistently. Do not introduce arbitrary new blues or unrelated colours.

### Brand palette

| Token | Hex |
|---|---|
| `brand-50` | `#F0F7FF` |
| `brand-100` | `#E1EFFF` |
| `brand-200` | `#BFDBFE` |
| `brand-300` | `#8EC5FF` |
| `brand-400` | `#55A5F5` |
| `brand-500` | `#2687EF` |
| `brand-600` | `#1475E8` |
| `brand-700` | `#0D5FC7` |
| `brand-800` | `#104DA0` |
| `brand-900` | `#123D78` |
| `brand-950` | `#0B264B` |

### Core surfaces and text

| Token | Hex | Use |
|---|---|---|
| `page` | `#F4F7FB` | Main app background |
| `page-soft` | `#EFF4FA` | Secondary background |
| `surface` | `#FFFFFF` | Cards, inputs, navigation |
| `surface-soft` | `#F8FAFD` | Subtle inset surfaces |
| `surface-blue` | `#EAF4FF` | Selected/light-blue surfaces |
| `text-primary` | `#172B4D` | Main text |
| `text-secondary` | `#52647A` | Supporting text |
| `text-muted` | `#8291A5` | Metadata and hints |
| `text-disabled` | `#B0BBC9` | Disabled content |
| `text-inverse` | `#FFFFFF` | Text on strong brand surfaces |
| `border` | `#E3EAF2` | Standard card/input border |
| `border-soft` | `#EEF2F7` | Very subtle separators |
| `border-strong` | `#CBD7E5` | Stronger boundaries |
| `brand` | `#0877DF` | Primary actions and active navigation |
| `brand-dark` | `#075FC6` | Strong brand text and prices |

### Semantic colours

| Token | Hex |
|---|---|
| `success` | `#159768` |
| `success-soft` | `#E9F8F0` |
| `warning` | `#D99319` |
| `warning-soft` | `#FFF6E5` |
| `danger` | `#DC4545` |
| `danger-soft` | `#FFF0F0` |
| `info` | `#1875D1` |
| `info-soft` | `#EAF4FF` |
| `rating` | `#F5B82E` |

### Usage rules

- Main app background: `page`.
- Cards, search field, category tiles and bottom navigation: `surface`.
- Main action: `brand`.
- Price text: `brand-dark`.
- Main text: `text-primary`.
- Supporting text: `text-secondary` or `text-muted`.
- Borders: use `border` at low visual emphasis.
- Do not use saturated blue for every component. Reserve it for primary actions, active states and key brand moments.

---

## 4. Typography

Use the project's approved font assets if available. Preferred direction is a clean modern sans-serif. Use **Inter** as the primary UI font when its font files are available. If Inter is not bundled, use the existing approved sans-serif asset and a system sans-serif fallback. Do not silently add a new font dependency.

### Base and unit conversion

The reference CSS uses a 16px base. Where the rendering system supports CSS relative units:

- `1rem = 16px`
- Use `rem` for typography and CSS spacing.
- Do not assume CSS `rem`, CSS `px`, Android dp and iOS points are interchangeable in NativePHP native components. Inspect the actual component API and use its documented logical dimension unit.

### Typography scale

| Role | px reference | rem at 16px base | Weight |
|---|---:|---:|---:|
| Micro label | 8px | `0.5rem` | 600–800 |
| Eyebrow / tiny metadata | 9px | `0.5625rem` | 650–800 |
| Small metadata | 10px | `0.625rem` | 600–700 |
| Body target | 11px | `0.6875rem` | 400–600 |
| Compact product title / price | 12px | `0.75rem` | 700–850 |
| Button / form text | 13px | `0.8125rem` | 600–700 |
| Product name / standard content | 14px | `0.875rem` | 600–800 |
| Section heading | 16px | `1rem` | 750–800 |
| Larger section/subheading | 18px | `1.125rem` | 750–800 |
| Maximum page/hero heading | 21px | `1.3125rem` | 800–850 |

### Strict typography limits

- No heading may exceed `1.3125rem` (21px).
- Normal supporting/body text should target `0.6875rem` (11px), as requested.
- Product names and important price values may use 12–14px for legibility.
- Button labels should generally be 12–13px.
- Do not compensate for weak hierarchy by making headings larger.
- Use weight, spacing, alignment and colour to create hierarchy.
- Avoid excessive bolding.
- Use readable line-height: approximately 1.2 for headings and 1.35–1.5 for body copy.
- Prevent prices and short numeric values from wrapping.

---

## 5. Spacing system

Use a consistent 4px-based scale.

| Token | px reference | rem |
|---|---:|---:|
| `space-1` | 4px | `0.25rem` |
| `space-1-5` | 6px | `0.375rem` |
| `space-2` | 8px | `0.5rem` |
| `space-2-5` | 10px | `0.625rem` |
| `space-3` | 12px | `0.75rem` |
| `space-4` | 16px | `1rem` |
| `space-5` | 20px | `1.25rem` |
| `space-6` | 24px | `1.5rem` |
| `space-8` | 32px | `2rem` |

### Layout rules

- Default screen horizontal inset: `1rem` (16px).
- Compact screen inset: `0.75rem` (12px), only where the design needs more usable width.
- Standard section separation: `1rem` to `1.25rem` (16–20px).
- Tight component gap: `0.5rem` to `0.75rem` (8–12px).
- Product grid gap: `0.625rem` (10px).
- Product card internal padding: approximately `0.4375rem` to `0.5rem` (7–8px).
- Do not stack padding on the screen, page wrapper and individual section if it produces oversized margins.
- Remove browser default body margin in WebView-based screens (`margin: 0`).
- Apply safe-area insets once only. Do not duplicate top or bottom inset padding.

---

## 6. Shape, borders and shadows

### Corner radii

| Component | Radius |
|---|---:|
| Small controls | 8–9px (`0.5–0.5625rem`) |
| Search and filter | 11px (`0.6875rem`) |
| Product/category cards | 11–14px (`0.6875–0.875rem`) |
| Main promotional banner | 15px (`0.9375rem`) |
| Circular avatar / icon control | 50% |

Use moderate rounding. Avoid pill-shaped controls everywhere and avoid excessive rounding on large cards.

### Borders and shadows

- Use a 1px (`0.0625rem`) subtle border, normally `#E3EAF2`.
- Cards should use very subtle elevation only.
- Avoid heavy dark shadows, thick outlines and strong glow effects.
- Selected category: brand border or brand surface, not both in an excessively heavy treatment.

---

## 7. Component sizing

These are visual target dimensions from the Home reference. Convert to the platform's correct logical units when implementing native components.

| Component | Reference size |
|---|---|
| Search field | 40px high (`2.5rem`) |
| Filter button | 40 × 40px (`2.5rem`) |
| Header icon button | 34 × 34px (`2.125rem`) |
| Avatar | 33 × 33px (about `2.06rem`) |
| Hero banner | 151px high (about `9.44rem`) |
| Category tile | 65px high (about `4.06rem`) |
| Category icon surface | 31 × 29px |
| Product image | 112px high (`7rem`); width fills card |
| Product add button | 30 × 30px (about `1.875rem`) |
| Bottom navigation | approximately 65px high plus safe area |

### Buttons

- Compact button visual height: 32–36px.
- Standard button visual height: 36–40px.
- Primary CTA visual height: 42–44px.
- Avoid oversized circular add buttons.
- Keep button labels around 12–13px.
- Preserve accessible hit targets. A visually compact icon may sit inside a larger invisible/semantic touch target if supported.
- Full-width primary CTAs are appropriate for checkout/place-order actions, not every action.

### Inputs

- Search input visual height: 40px.
- Horizontal inner padding: approximately 10–12px.
- Input text: 12–13px.
- Border radius: approximately 10–11px.
- Vertically centre icon and text.
- Ensure placeholder text is not clipped and has sufficient width.
- Do not let filter controls or leading icons compress the text area excessively.

---

## 8. Product card system

Product cards are a key reusable component.

- Use a true two-column grid where the available screen width permits it.
- Define columns as equal fractions with zero minimum-content width (CSS equivalent: `repeat(2, minmax(0, 1fr))`).
- Keep cards equal width.
- Use consistent image aspect ratio/height across the row.
- Use real food photography, cropped with `object-fit: cover` or equivalent native image scaling.
- Keep the favourite control small and overlaid in the top-right of the image.
- Optional stock/bestseller badge sits at the bottom-left of the image.
- Product title stays on one line with ellipsis in the compact Home card.
- Product metadata is a single compact line where possible.
- Price stays on one line.
- Add button sits beside the price, aligned to the right.
- Do not allow flex children to shrink the product information into a vertical strip.
- Do not use illustrated placeholder graphics when suitable real product photography is available.

---

## 9. Home screen component styling

The Home screen uses this sequence:

1. Native status bar / safe area.
2. Brand header, notification and profile.
3. Delivery location.
4. Search and filter.
5. Promotional banner.
6. Shop by Category.
7. Popular Near You.
8. Product grid.
9. Bottom navigation fixed to the bottom safe area.

### Header

- Brand mark and wordmark align on one horizontal line.
- Wordmark is 18px (1.125rem), bold.
- Small tagline is approximately 8px (`0.5rem`).
- Notification and avatar controls remain compact.
- Delivery location is a two-line compact block with a location icon.

### Promotional banner

- Full content width inside screen inset.
- Approximately 151px high on the reference viewport.
- Brand blue gradient/background.
- Left-aligned offer copy.
- Food photography occupies the right portion.
- Eyebrow 9px; offer title 21px maximum; price 17px; supporting copy 9px.
- Small white Shop Now button.
- Small savings badge at upper right.
- Ensure text has enough contrast and does not overlap the image.

### Categories

- Five compact category tiles on the reference viewport: Beef, Chicken, Turkey, Fish, Packs.
- Equal-width columns.
- Small category icon surface and compact label.
- Active category uses brand blue surface and white icon/text.
- Do not leave a large empty category container when categories are missing.

### Popular products

- Section title and See All action share one horizontal row.
- Two equal-width cards.
- Use consistent real product photos.
- Compact product title, metadata, price and add button.

---

## 10. Bottom navigation

The primary bottom navigation is persistent on the main customer tabs.

Order and labels:
1. Home
2. Shop
3. Cart
4. Orders
5. Account

Rules:
- White surface with subtle top border and very light shadow.
- Five equal-width tap areas.
- Icon approximately 19px.
- Label approximately 9px.
- Active item uses brand blue; inactive items use muted grey.
- A small cart-count badge may appear on Cart.
- Respect bottom safe-area inset exactly once.
- Do not replace bottom navigation with an assurance strip.
- Do not hide the primary navigation on Home or Shop.
- Secondary/detail screens must follow their screen-specific references; do not force bottom navigation onto every screen if the approved screen uses a dedicated action bar instead.

---

## 11. Photography and image assets

Use genuine food photography. Do not generate product illustrations or use emoji, generic coloured circles, CSS-drawn meat, or unrelated stock art as product images.

Preferred source:
- Unsplash photographs, selected to match the actual food/product.
- Other project-approved, properly licensed image sources may be used if required.

Asset workflow:
1. Search Unsplash for the specific food: raw beef cuts, chicken portions/laps, turkey wings, whole mackerel/fish, seafood, frozen food packs.
2. Select images that visually match the product and reference composition.
3. Download chosen images into the project's local asset directory, for example `public/images/products/` or the existing approved asset location.
4. Use descriptive filenames such as `frozen-beef.jpg`, `chicken-laps.jpg`, `turkey-wings.jpg`, `frozen-fish.jpg`.
5. Optimise image dimensions and file size for mobile.
6. Preserve image aspect ratio and use a consistent crop.
7. Keep source/attribution records in an asset manifest if required by the project's licensing policy.
8. Do not rely on remote image URLs at runtime for production screens.
9. Provide a deliberate neutral fallback if a local image is unavailable.

Do not download random images simply because they are food. Confirm that the pictured food corresponds to the product label.

---

## 12. Responsive behaviour and mobile layout

- Design mobile-first.
- Use full available width minus intentional screen inset.
- Avoid fixed desktop widths.
- Prevent horizontal scrolling.
- Avoid body margins and nested duplicate padding.
- Use safe-area-aware top and bottom layout.
- Account for Android status/navigation bars and iOS safe areas.
- Ensure scrolling content is not hidden behind bottom navigation.
- Product grid must retain equal columns at supported phone widths; if the viewport is too narrow, reduce gap and card padding before considering a single column.
- Do not use fixed positioning that causes content to overlap the native system bars.

---

## 13. NativePHP implementation requirements

Before implementation, establish the installed NativePHP version and rendering architecture.

- Determine whether the app uses WebView/EDGE or SuperNative.
- Use CSS `rem`, grid, flex and CSS layout only where the rendering layer supports them.
- For native components, use the documented logical sizing and layout properties.
- Do not assume CSS pixels, Android dp and iOS points are interchangeable.
- Do not embed the HTML prototype as a WebView shortcut.
- Recreate the design with the project's actual NativePHP component system.
- Do not modify vendor/framework internals.
- Keep business logic and authoritative data in the Laravel monolith as required by Unit 001.
- This visual specification does not authorise authentication, payments, backend APIs or other excluded features.

---

## 14. Visual quality acceptance checklist

A screen is not visually complete merely because it compiles.

Verify on a real or representative Android viewport:

- [ ] Correct FRESH FREEZE brand identity; no starter branding.
- [ ] Correct background and palette.
- [ ] Heading never exceeds 21px.
- [ ] Body text follows the compact 11px target where appropriate.
- [ ] Search and controls are compact and unclipped.
- [ ] No visible default body margin.
- [ ] No duplicate safe-area padding.
- [ ] No excessive blank vertical sections.
- [ ] Product cards have equal widths.
- [ ] Product images are genuine and relevant.
- [ ] Product names and prices remain readable.
- [ ] No text squeezed into vertical columns.
- [ ] Buttons are proportionate.
- [ ] Bottom navigation is present where specified.
- [ ] Back navigation is present on secondary screens.
- [ ] No overlap with system bars or bottom navigation.
- [ ] Screenshots are compared with approved references.

---

## 15. Implementation priority

1. Confirm NativePHP rendering architecture and dimension units.
2. Establish global root background, safe area and screen inset.
3. Establish typography and shared spacing tokens.
4. Build shared header and bottom navigation.
5. Build shared search, buttons, category tiles and product cards.
6. Implement Home to match `home-screen.md`.
7. Implement remaining screens against their own design references.
8. Replace temporary images with locally stored, relevant Unsplash photographs.
9. Capture Android screenshots and correct visual differences.