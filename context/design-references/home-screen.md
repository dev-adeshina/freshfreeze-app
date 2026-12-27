# FRESH FREEZE — Home Screen Design Specification

**Status:** Screen-level visual implementation specification  
**Screen:** Home  
**Visual reference:** `fresh_freeze_home_reference.html` and the approved FRESH FREEZE Home reference image  
**Global rules:** Follow `context/ui-contexts.md`

This document defines the Home screen composition. It does not define backend behaviour or production business rules.

---

## 1. Screen purpose

The Home screen helps customers:
- Recognise the FRESH FREEZE brand.
- Confirm their delivery location.
- Search for frozen food.
- Discover a featured offer.
- Browse product categories.
- Discover popular products.
- Navigate to the five primary app sections.

The screen must be visually compact, immediately understandable and product-led.

## 2. Overall screen structure

Use this vertical order:

1. Operating-system status bar / safe-area top.
2. Header row: brand mark, wordmark, notification, profile.
3. Delivery location.
4. Search field and filter action.
5. Promotional hero banner.
6. Shop by Category heading and category tiles.
7. Popular Near You heading and See All.
8. Two-column product grid.
9. Bottom navigation fixed above the bottom safe area.

The content area scrolls vertically. The bottom navigation remains fixed and must not cover the last row of content.

## 3. Screen inset and layout

At the reference phone width:
- Horizontal content inset: 16px / `1rem`.
- Compact section gaps: 16–20px / `1rem`–`1.25rem`.
- Product grid gap: 10px / `0.625rem`.
- No default body margin.
- No duplicate page-wrapper and child padding.
- Safe areas are applied once.

Use the full available mobile width. Do not add a narrow centred content column on a phone.

## 4. Header

### Layout
One horizontal row:
- Left: FRESH FREEZE mark and wordmark/tagline.
- Right: notification icon and circular profile avatar.

### Styling targets
- Brand mark: approximately 35 × 35px.
- Wordmark: 18px / `1.125rem`, bold, brand blue.
- Tagline: 8px / `0.5rem`, uppercase, muted, letter-spaced.
- Notification control: approximately 34 × 34px.
- Avatar: approximately 33 × 33px.
- Keep all elements vertically centred.
- Avoid oversized circular icon backgrounds.

### Delivery location
Place directly below the brand row:
- Small blue location pin.
- Muted “Deliver to” label.
- City/area on the next line in 12px / `0.75rem`, semibold.
- Compact vertical spacing.

The location is illustrative in the prototype. Use the app's approved location source or fixture data; do not hardcode it as a real customer location.

## 5. Search and filter row

Place below the delivery location.

- Search field takes the remaining row width.
- Filter button is a separate compact square button.
- Search height: 40px / `2.5rem`.
- Filter button: 40 × 40px / `2.5rem`.
- Search radius: approximately 11px.
- White background, subtle border.
- Search icon at left, placeholder text “Search beef, chicken, fish...”.
- Input text: 12–13px.
- Filter icon centred.

Important:
- Placeholder must not clip vertically or horizontally.
- Do not allow a nested input to have its own oversized default height.
- Do not let the filter button consume search text width.
- Search field and filter button must align exactly.

## 6. Promotional hero banner

### Layout
- Full content width.
- Height approximately 151px / `9.44rem` at the reference viewport.
- Rounded corners approximately 15px.
- Blue gradient/background.
- Copy on left; relevant food photograph on right.
- Optional small savings badge in upper-right area.

### Content hierarchy
- Eyebrow: “FROZEN PARTY ESSENTIALS” (approximately 9px).
- Offer title: “Owambe Pack” (21px maximum).
- Price: “₦145,000” (approximately 17px, bold).
- Supporting copy: “Beef • Chicken • Turkey • Fish & more” (approximately 9px).
- Compact white “Shop Now” button.

### Image treatment
Use a genuine food photograph showing an appropriate assortment of frozen foods/meat. Crop to fill the right side. Keep text readable with a blue overlay/gradient.

Do not use a flat empty blue banner when an appropriate local photograph is available. Do not generate an illustration.

## 7. Shop by Category

### Section heading
- “Shop by Category” at 16px / `1rem`, bold.
- “See All” action at approximately 10px / `0.625rem`, brand blue.

### Category row
Five equal-width compact tiles:
1. Beef
2. Chicken
3. Turkey
4. Fish
5. Packs

### Tile style
- White surface.
- Subtle border.
- Radius approximately 11px.
- Height approximately 65px / `4.06rem`.
- Small pale-blue icon surface.
- Label around 10px / `0.625rem`.
- Active category uses brand blue background and white icon/label.

Use clear, consistent category icons. Do not show empty squares or missing-glyph boxes. If an icon asset cannot load, use a valid bundled vector icon from the existing project icon system.

Do not leave a tall empty category section. The category tiles must appear directly under the heading.

## 8. Popular Near You

### Section heading
- “Popular Near You” at 16px / `1rem`, bold.
- “See All” aligned to the right.

### Product grid
- Two equal-width columns.
- Grid gap approximately 10px / `0.625rem`.
- Each card must use `minmax(0, 1fr)`-equivalent sizing where CSS grid is supported.
- Equal card widths.
- No horizontal overflow.
- No content-driven column collapse.

### Product card
- White background.
- Subtle 1px border.
- Radius 13px approximately.
- Internal padding approximately 7–8px.
- Product photo height approximately 112px / `7rem` in the reference prototype.
- Image fills card width and uses consistent crop.
- Favourite icon: small white circular control in image upper-right.
- Optional badge at image lower-left.
- Product name: compact, bold, one line with ellipsis.
- Metadata: compact muted line.
- Price: brand-dark blue, bold, one line.
- Add button: compact blue circular plus button, approximately 30 × 30px in the visual reference.

### Example fixture content
These names/prices are illustrative only. Use approved mock fixtures if the repository already contains them:
- Frozen Beef — ₦8,500/kg.
- Chicken Laps — ₦4,800/kg.
- Turkey Wings — ₦5,200/kg.
- Frozen Fish — ₦6,500/kg.

Do not treat prototype prices as authoritative business pricing.

### Image rules
Use real, relevant food photography:
- Frozen beef cuts for Frozen Beef.
- Chicken portions for Chicken Laps.
- Turkey wings for Turkey Wings.
- Whole fish/mackerel for Frozen Fish.

Use Unsplash or another project-approved licensed source. Download selected images to local project assets; do not rely on remote image URLs at runtime. Do not use the vector-style mock product illustrations from the previous broken implementation.

## 9. Assurance strip

If the project requires a trust/assurance strip, place it after the product content, not in place of navigation.

It may contain three compact messages:
- Frozen Guaranteed.
- Fast Delivery in Ibadan.
- Quality Assured.

Use small icons and small supporting text. Keep it visually secondary.

## 10. Bottom navigation

A persistent bottom navigation bar is required on Home.

Five equal-width items:
- Home (active)
- Shop
- Cart
- Orders
- Account

Style:
- White background.
- Subtle top border and light shadow.
- Icons approximately 19px.
- Labels approximately 9px.
- Active item in brand blue.
- Inactive items muted grey.
- Optional cart count badge on Cart.
- Respect bottom safe-area inset.
- Keep content scroll area padded so the last product row is not obscured.

The assurance strip must never replace this navigation.

## 11. Interactions in the visual prototype

These are prototype-level interactions only:
- Search filters the visible fixture products.
- Category selection updates active category styling and visible products.
- Favourite toggles the heart state.
- Add button increments a mock cart badge and gives brief feedback.
- See All, notification, filter and navigation may show prototype feedback if destination screens are not implemented yet.

Do not interpret these as authorisation to implement backend commerce operations.

## 12. Home screen acceptance checklist

- [ ] Brand row is compact and aligned.
- [ ] Delivery location is visible and compact.
- [ ] Search field placeholder is fully visible.
- [ ] Filter button is compact and aligned with search.
- [ ] Promotional banner includes relevant food photography.
- [ ] Hero title does not exceed 21px.
- [ ] Category tiles appear immediately below their heading.
- [ ] Five category tiles fit evenly across the screen.
- [ ] Product section is visible without a large blank gap.
- [ ] Product grid has two equal columns.
- [ ] Product photos are genuine food images, not illustrations.
- [ ] Product names and prices are readable and do not wrap badly.
- [ ] Add buttons are compact.
- [ ] Bottom navigation displays all five items.
- [ ] Bottom navigation remains visible while content scrolls.
- [ ] No horizontal overflow, body margin or duplicate safe-area padding.
- [ ] Android screenshot has been captured and compared to the approved reference.
