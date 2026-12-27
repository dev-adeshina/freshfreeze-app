# FRESH FREEZE — Checkout Screen Specification

**Reference basis:** Supplied Cart & Checkout image. Visual prototype only; no payment/order processing.

## Layout
1. Focused header with back arrow and “Cart & Checkout”.
2. Small store subtitle if approved.
3. Compact order items.
4. Delivery Address card and Change action.
5. Delivery Options.
6. Payment Method.
7. Subtotal, Delivery Fee, Order Total.
8. Place Order CTA and small reassurance line.

Hide global bottom tabs intentionally on Checkout. Show visible back control and support Android system back to Cart.

## Header and item rows
Title 16–18px, max 21px; back control 34–36px; subtitle 9–10px. Item thumbnails 48–56px, name/weight left, amount right. Keep rows compact.

## Address
Compact white card, subtle border, 10–12px radius. Label 13–14px; address 11–12px; Change 10–11px. Use mock address only; never imply it is the user's actual address.

## Delivery and payment choices
Compact selectable cards/tiles. Show icon, label, illustrative estimate/fee only where fixture data exists. Selected state blue border and pale-blue surface. Payment methods are visual selections only; no SDK or payment processing.

## Summary and action
Subtotal, delivery fee and total aligned; values from fixtures only. Total 14–16px bold. Place Order 42–44px, full width, blue, white 13px semibold. Prototype action may show a mock confirmation only; no real order creation or charge.

## Acceptance
Compact layout, readable address/options, aligned totals, visible CTA, working back navigation, no real payment/order logic.
