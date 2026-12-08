# Ouachita Online

WordPress plugin for ouachita.online: the local business directory (industry CPTs with Schema.org LocalBusiness markup, extending MetaManager) plus the Subpage Roller widget and `[subpage_roller]` shortcode.

## Requirements

- WordPress 6.0+, PHP 8.0+
- **MetaManager** (active) — the directory features depend on it: the LocalBusiness subtype taxonomy (`MM_Mod_Local::get_business_types()`) and the schema node builder (`MM_Schema_Types::build_node_additions()`). Without MetaManager an admin notice is shown and the directory features are disabled; the Subpage Roller still works.

## Install

Manual install — no apt, no updater. Download the release zip, upload it in Plugins → Add New → Upload Plugin, and activate. The directory CPTs need MetaManager active first (or activate it after; the notice clears).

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
