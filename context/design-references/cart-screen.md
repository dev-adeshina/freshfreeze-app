# FRESH FREEZE — Cart Screen Specification

**Reference basis:** Supplied Cart screenshot. This describes the Cart tab, not Checkout form.

## Layout
1. Compact “Your Cart” header with back where applicable and clear-cart icon.
2. “Your Items” heading.
3. Cart item cards.
4. Order Summary card.
5. Continue to Checkout action.
6. Bottom tabs (Cart active).

## Item card
White surface, subtle border, 12–14px radius, 10–12px padding, 10–12px gap. Thumbnail 64–72px square. Product name and compact variant/weight metadata. Quantity stepper and remove icon. Price aligned clearly to right or in a separate compact row.

Prevent flex children from collapsing: thumbnail fixed; details flexible with min-width 0; quantity fixed; price nowrap. On narrow screens stack price below name rather than squeezing amount into a narrow column. Never allow Naira amounts to wrap character by character.

Quantity stepper 32–34px high, compact 28–32px controls.

## Summary
Subtotal, Delivery Fee, divider, Total. Labels 11–12px; amounts 12–13px; total 14–16px. Right-align and keep amounts on one line. Mock values only.

## Action and navigation
“Continue to Checkout”, 42–44px, full width, blue, 13px semibold. Navigates to Checkout prototype. Cart tab visible/active. Empty cart has compact icon, “Your cart is empty”, Browse Shop action and still shows tabs.

## Acceptance
No broken wrapping, thumbnails consistent, controls compact, summary legible, CTA visible, tabs visible and content not obscured.
