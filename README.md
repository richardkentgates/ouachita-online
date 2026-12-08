# Ouachita Online

Ouachita.online site plugin: the **Subpage Roller** widget and `[subpage_roller]` shortcode. Rolling slider of a page's subpages — featured image, excerpt, and a button per slide.

The local business directory (industry CPTs, listing schema, downloads) lives in the **MetaManager Local Business** add-on (separate plugin, `metamanager-local-business`).

## Install

Manual install — no apt, no updater. Download the release zip, upload it in Plugins → Add New → Upload Plugin, and activate.

## Subpage Roller

**Sidebar widget:** Appearance → Widgets → **Subpage Roller**. Pick the parent page whose subpages should roll, set seconds per slide, and set the button label.

**Shortcode (for Page Builder / Mirror Widget embedding):**

```
[subpage_roller parent="123" interval="5" button="Read More"]
```

`parent` = the parent page ID. Direct children roll in menu order (any post type — CPT entries parented to a hub page roll too). Each slide shows the subpage's excerpt in full, exactly as written. Slides pause on hover. Slides without a featured image render text only.

## Button styling

The slide buttons obey the **MetaManager Button Styles** settings (label, colors, radius, padding, font, border, shadow, hover) when MetaManager is active; saved settings are honored even when it is not. Without MetaManager the built-in defaults apply.

## License

GPL-2.0-or-later.
