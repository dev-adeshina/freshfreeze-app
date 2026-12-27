# FRESH FREEZE — Orders Screen Specification

**Design status:** Consistent extension; no complete supplied Orders screenshot. Use mock fixtures and avoid inventing business rules.

## Layout
1. Compact header “My Orders”.
2. Optional horizontal status filters (All, Processing, Delivered, Cancelled) only if fixture statuses exist.
3. Order cards.
4. Empty state.
5. Bottom tabs (Orders active).

## Order card
White card, subtle border, 12–14px radius, 10–12px padding. Include mock order reference, date if fixture exists, status badge, small product thumbnails/item summary, total and View Details/Track Order action. Reference 12–13px bold; metadata 9–10px; status 10px; total 13–14px.

Semantic status colours: processing/info blue, delivered/success green, cancelled/danger red. Do not add statuses absent from fixtures. Amounts never wrap.

## Empty state
Small order/package icon, “No orders yet”, short support line and Start Shopping action. Keep tabs visible.

## Navigation
Orders tab active. Tapping a fixture order opens Tracking. Back from Tracking returns to Orders.

## Acceptance
Compact cards, clear status, aligned totals, tabs visible/active, card opens tracking, empty state links to Shop.
