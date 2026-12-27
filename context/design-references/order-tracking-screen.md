# FRESH FREEZE — Order Tracking Screen Specification

**Reference basis:** Supplied Order Tracking image. Prototype only; no live GPS, maps, rider dispatch, chat or WebSockets.

## Layout
1. Focused header: back, “Order Tracking”, help.
2. Order reference and ETA card.
3. Map/location preview.
4. Order Status timeline.
5. Rider information.
6. Live Weighing Photo Proof.
7. Bottom Call Rider action.

Hide global tabs intentionally on Tracking. Back arrow and Android back return to Orders.

## Header and summary
Back 34–36px, title 18–20px (max 21px), help at right. Summary card shows mock order number, clearly labelled sample/live-tracking mock status, ETA 18–20px max and supporting text 10–11px. Never present fixture values as real.

## Map preview
Rounded panel about 150–180px high. Use static licensed map-style asset or neutral map placeholder. Route and markers must be labelled illustrative. No location permission or live map integration in Unit 001.

## Status timeline
Fixture stages may include Order Confirmed, Packed in Cooler Box, Rider on the Way, Delivered. Vertical line, compact icons, title 11–12px, timestamp/detail 9–10px. Completed green, current blue, pending muted. Fixture timestamps must not be represented as actual events.

## Rider card
Small avatar, mock rider name/detail, optional fixture rating, compact Call and Chat actions. No real call/chat integration; show prototype notice if tapped.

## Weighing photo proof
Section title 14–16px; caption 9–10px; small consistent local sample thumbnails. Clearly label sample/mock proof; do not imply actual weighing occurred.

## Bottom action
“Call Rider”, 42–44px full width above safe area. No real call under Unit 001. Keep scroll content from hiding behind it.

## Acceptance
Compact sections, mock data clearly identified, no fabricated live tracking, back works, bottom action visible, no system-bar overlap.
