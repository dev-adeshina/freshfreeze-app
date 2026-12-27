# FRESH FREEZE — Product Detail Screen Specification

**Reference basis:** Supplied FRESH FREEZE Product Detail image.

## Order
1. Compact header: back, favourite, cart.
2. Large product photograph.
3. Freshness/quality badge if supported.
4. Product name and price.
5. Stock/delivery metadata.
6. Weight selection.
7. Quantity selector.
8. Compact assurance row.
9. Description.
10. Related products.
11. Add to Cart action.
12. Bottom tabs (Shop active), matching supplied reference.

## Header and image
Back at upper left, favourite/cart right; controls 34–36px visual size. Back and Android system back work. Product image 220–260px high, full width, high-quality relevant real photo, cover crop.

## Product information
Product name 18px preferred, max 21px. Price max 20–21px, brand blue; `/kg` around 11px. Stock/delivery metadata 9–11px. Do not invent stock claims.

## Weight and quantity
Weight section label 14–16px. Compact selectable chips (e.g. 1kg/2kg/5kg/10kg only if fixtures define them). Selected blue/white; unselected white/border. Quantity control 32–36px high with compact minus, count, plus. No giant controls.

## Assurance and description
Up to three compact items (Deep Frozen, Fast Delivery, Quality Checked) only if wording is approved; otherwise neutral placeholder. Description heading 14–16px, body target 11px, line-height 1.4–1.5. Do not make unsupported product claims.

## Related products
Heading and See All row; horizontal 2–3 compact cards, consistent local photos and small add action.

## Purchase action
Compact 42–44px Add to Cart action above the tab bar. It must not overlap tabs or system gesture area. If renderer cannot fit both, report the constraint and propose a layout that preserves the approved navigation; do not silently remove the bar.

## Acceptance
Correct large product photo; compact selectors; readable price; related products aligned; Add to Cart and bottom tabs do not overlap; back works. Prototype only; update mock cart state, no backend operation.
