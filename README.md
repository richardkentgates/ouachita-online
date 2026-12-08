# Ouachita Online

WordPress plugin for ouachita.online: the local business directory (industry CPTs with Schema.org LocalBusiness markup, extending MetaManager) plus the Subpage Roller widget and `[subpage_roller]` shortcode.

## Requirements

- WordPress 6.0+, PHP 8.0+
- **MetaManager** (active) — the directory is built to extend it. With MetaManager active the plugin reads and obeys its settings: the **Button Styles** page (label + colors, radius, padding, font, border, shadow, hover) and the **MM Archives** archive layout (Menu / Grid) per industry, and reuses its schema node builder and sitemap machinery.

**Fallback mode (MetaManager not active):** the plugin degrades gracefully instead of failing — listings, CPTs, metaboxes, schema (self-emitted LocalBusiness JSON-LD), downloads, templates and the roller all keep working. Subtype options fall back to a bundled copy of the LocalBusiness taxonomy; button/archive styling falls back to built-in Ouachita-palette defaults (saved MetaManager settings in `mm_meta_settings` / `mm_meta_contact_style` are still honored if present). An admin notice names the mode.

## Install

Manual install — no apt, no updater. Download the release zip, upload it in Plugins → Add New → Upload Plugin, and activate. MetaManager may be activated before or after; until then the plugin runs in fallback mode.

## Settings integration (MetaManager)

- **Button Styles** (MetaManager admin): the button label (`listing.btn_text`) and full button style (background, text color, radius, padding, font size/weight, border, box shadow, hover) apply to the Subpage Roller buttons, the listing Details download buttons, and the archive "Learn more" links. The archive card links also inherit MetaManager's own generated button CSS when it is active.
- **MM Archives** (Appearance → Customize): per-industry Menu Layout / Grid Layout for the 11 directory archives. When MetaManager is active the controls join its section (same stored settings keys, `mm_meta_settings[schema][archive_layouts][<cpt>]`); otherwise the plugin registers its own "Directory Archives" section. The roller widget uses its own widget settings.

## The directory

**Admin:** **Ouachita Online** menu → dashboard listing the 11 industries (schema subtype counts + published listing counts) with View All / Add New per industry. Each industry is its own listing type (CPT):

| Industry (CPT) | Archive URL |
|---|---|
| General (`oua_general`) | `/general/` |
| Professional Services (`oua_professional`) | `/professional-services/` |
| Medical & Wellness (`oua_medical`) | `/medical-wellness/` |
| Home & Construction (`oua_construction`) | `/home-construction/` |
| Food & Dining (`oua_food`) | `/food-dining/` |
| Retail (`oua_retail`) | `/retail/` |
| Automotive (`oua_automotive`) | `/automotive/` |
| Beauty & Personal Care (`oua_beauty`) | `/beauty-personal-care/` |
| Education & Fitness (`oua_fitness`) | `/education-fitness/` |
| Lodging & Travel (`oua_lodging`) | `/lodging-travel/` |
| Tourism & Recreation (`oua_tourism`) | `/tourism-recreation/` |

**Navigation by industry** falls out of the CPT archives: one listing page per industry (add the archives to the site menu as needed).

**Per listing (Listing Details metabox):** the full business field set — Business Type (Schema.org LocalBusiness subtype, options scoped to the industry), contact fields, structured address + geo, Location Type (Brick & Mortar / Service Area / None — controls address/geo visibility in schema and detail output), website, price range, payment, opening hours (schema.org syntax), service areas, booking link + label, founding date, employees, show toggles (phone/email/vCard/JSON/CSV), and social profiles. Plus a breadcrumb label. All values are stored in the `mm_schema_fields` post meta — the same convention MetaManager uses.

**Schema:** each listing emits its own LocalBusiness node (`@type` overridden to the selected subtype) under a WebPage container with the `mainEntity` back-link, using MetaManager's node builder so the output shape matches the rest of the fleet. Featured image → logo.

**Detail output:** a Details table on the listing page (hidden machine fields excluded; show_* toggles honored) with vCard (.vcf) / JSON / CSV downloads (`?oua_vcard=` / `?oua_json=` / `?oua_csv=`) and Google / Bing / Apple map links.

**Page Builder:** the listing CPTs are enabled for SiteOrigin Page Builder (filter + settings sync), matching the MetaManager CPTs.

**Templates:** plugin-provided `single-oua-listing.php` and `archive-oua-listing.php` (listing cards) — no theme dependency.

## Subpage Roller

**Sidebar widget:** Appearance → Widgets → **Subpage Roller**. Pick the parent page whose subpages should roll, set seconds per slide, and set the button label.

**Shortcode (for Page Builder / Mirror Widget embedding):**

```
[subpage_roller parent="123" interval="5" button="Read More"]
```

`parent` = the parent page ID. Direct children roll in menu order (any post type — CPT entries parented to a hub page roll too). Each slide shows the subpage's excerpt in full, exactly as written. Slides pause on hover. Slides without a featured image render text only. Styling: `assets/roller.css`, overridable by the theme.

## Notes

- Generic subtypes (LocalBusiness, Organization, Corporation, NGO) remain available as General options; MetaManager's `mm_organization` CPT keeps its separate role (community resources / free listings lane).
- Listings are populated through the Directory > Get Listed funnel (manual, human-approved) — this plugin is the storage/organization layer only.

## License

GPL-2.0-or-later.
