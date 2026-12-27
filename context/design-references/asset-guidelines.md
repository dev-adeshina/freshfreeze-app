# FRESH FREEZE — Photography and Asset Selection Guidelines

**Purpose:** Give the coding agent clear instructions for selecting, storing and applying real product photography and supporting visual assets.

## 1. Use real food photography

Use Unsplash or another approved/licensed photo source. Do not generate product illustrations and do not use:
- Emoji as product art.
- CSS-drawn food.
- Flat coloured circles as product substitutes.
- Generic icons as product photos.
- Unrelated meat/fish photographs that do not match the product label.
- Broken-image placeholders in the finished UI.

The photo must depict the actual product or a close, truthful representation.

## 2. Suggested Unsplash search terms

Search Unsplash for the following specific subjects:

| App product | Search terms |
|---|---|
| Frozen beef | `raw beef cubes butcher cut meat dark slate food photography` |
| Chicken laps | `raw chicken legs thighs food photography white background` |
| Turkey wings | `raw turkey wings poultry food photography` |
| Frozen fish | `whole mackerel fish fresh seafood food photography` |
| Shrimp | `raw peeled shrimp seafood food photography` |
| Mixed vegetables | `frozen mixed vegetables food photography` |
| Party pack banner | `assorted raw meat chicken fish seafood platter food photography` |

Choose images with:
- Clear subject.
- Clean lighting.
- Natural food colour.
- Minimal clutter.
- Enough image area for a square or landscape crop.
- Similar visual quality across the product grid.

## 3. Image crop and shape

### Home product cards
- Two-column grid.
- Same image height for all cards in the same grid.
- Reference prototype image height: approximately 112px (7rem at 16px base).
- Image fills the card width.
- Use `cover` crop behaviour where supported.
- Keep the food subject centred and recognisable.
- Use consistent corner radius.

### Promotional banner
- Wide landscape image treatment.
- Food photo occupies the right portion.
- Brand-blue gradient/overlay behind left-side text.
- Do not let text overlap important parts of the food photo.

### Product detail
- Large, prominent product image.
- Use a high-resolution source.
- Avoid overly tight crops that hide the food type.

### Cart and checkout
- Small consistent thumbnail crops.
- Keep the same product photo used on Shop and Product Detail.

## 4. Store assets locally

Do not rely on remote Unsplash URLs at runtime in the shipped app.

Recommended location (adapt to the repository's existing asset convention):

```text
public/
└── images/
    ├── products/
    │   ├── frozen-beef.jpg
    │   ├── chicken-laps.jpg
    │   ├── turkey-wings.jpg
    │   ├── frozen-fish.jpg
    │   ├── shrimp.jpg
    │   └── mixed-vegetables.jpg
    └── banners/
        └── owambe-pack.jpg
```

If the project uses a different established asset directory, follow that convention rather than creating a competing structure.

## 5. Asset optimisation

- Prefer WebP or optimised JPEG if supported by the app pipeline.
- Do not ship huge original downloads when a smaller crop is sufficient.
- Preserve adequate detail on high-density mobile screens.
- Use consistent aspect ratios.
- Add meaningful alt text where applicable.
- Ensure every referenced local path exists.
- Provide a deliberate neutral fallback for missing assets.

## 6. Attribution and licensing

- Follow Unsplash's current licence and the project's asset policy.
- Keep an asset manifest with the source page/photographer where practical.
- Do not hotlink remote images in production.
- Do not claim a photo depicts a specific supplier, origin or product grade unless verified.

## 7. Asset acceptance checklist

- [ ] Every product image matches its product label.
- [ ] No generated cartoon/vector food illustrations are used as product photography.
- [ ] Product images have consistent crop and quality.
- [ ] Banner image is appropriate for a frozen-food party pack.
- [ ] Images are stored locally in the app.
- [ ] No broken image paths.
- [ ] File sizes are optimised for mobile.
- [ ] Source/attribution details are recorded as required.
