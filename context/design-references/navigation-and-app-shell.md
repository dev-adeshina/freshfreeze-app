# FRESH FREEZE — App Shell and Navigation Specification

**Critical requirement:** Bottom navigation must be implemented and verified before the remaining UI is considered complete.

## Architecture
The shared app shell/root layout owns global background, safe areas, primary tabs, active route state and content viewport. Do not place the tab bar only inside Home or inside a scrolling page. Use the correct shared-shell/root component for the installed NativePHP renderer.

## Required tabs
Exact order:
1. Home
2. Shop
3. Cart
4. Orders
5. Account

Visual style: white surface, subtle top border `#E3EAF2`, restrained elevation, five equal tap areas, icons 18–20px, labels 9–10px. Active uses `#0877DF`; inactive uses `#8291A5`. Optional small cart count badge. Height target 60–66px plus safe-area inset. No oversized floating pill. Assurance strip must never replace this bar.

## Route visibility
| Screen | Tab bar | Active |
|---|---|---|
| Home | Visible | Home |
| Shop | Visible | Shop |
| Product Detail | Visible | Shop |
| Cart | Visible | Cart |
| Orders | Visible | Orders |
| Account | Visible | Account |
| Checkout | Hidden intentionally | Back control required |
| Order Tracking | Hidden intentionally | Back control and bottom action required |

## Diagnose why it is missing
Inspect, do not guess:
- Tab bar absent from shared shell.
- Routes bypass the shell/layout.
- Bar is inside scroll content and scrolls away.
- Parent clips it via overflow/height.
- Hidden behind Android system navigation/gesture area.
- Safe-area inset duplicated or applied incorrectly.
- Route-name conditional does not match actual route.
- z-index/elevation/stacking issue.
- Native navigation component not mounted/registered.
- CSS positioning unsupported by current renderer.

## Implementation
For WebView/EDGE, put the bar outside the scroll container, reserve matching bottom content space, and use supported sticky/fixed positioning and safe-area handling. For SuperNative, use the documented native root-shell/navigation component. Do not paste a CSS fixed-position patch without checking support. The bar must remain visible while content scrolls and must not cover the last card.

## Back and forward
Every secondary page has a visible 34–36px back control and Android system-back support. Back returns to prior meaningful route or parent tab fallback:
- Product Detail → Shop
- Checkout → Cart
- Tracking → Orders

Forward journeys:
- Home/category/product → Shop or Product Detail
- Shop product → Product Detail
- Product Detail add → mock Cart state/badge
- Cart continue → Checkout
- Checkout mock completion → mock Orders state only if supported
- Orders item → Tracking

No live commerce operations are authorised by this design spec.

## Mandatory verification
Capture Android screenshots for Home, Shop, Product Detail, Cart, Orders and Account. For every route, verify tab visibility, active state, tap navigation and no content overlap. If any required route lacks the bar, navigation acceptance fails. Report route-by-route pass/fail.
