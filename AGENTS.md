# AGENTS.md — Ouachita Online

## Purpose

Ouachita.online site plugin: the Subpage Roller widget and `[subpage_roller]`
shortcode (rolling slider of a page's subpages). The directory CPTs live in
the separate **MetaManager Local Business** add-on — never re-add them here.

## Repo & distribution

- Repo: `richardkentgates/ouachita-online` (public)
- **`main` only — manual install** (release zip → Plugins → Add New). NOT on
  apt. No CI/CD workflows (`GITHUB-ACTIONS-RULES.md` promotion flow does not
  apply).
- Site of record for Ouachita: `OUACHITA-STANDARDS.md` (workspace root).

## Conventions

- PHP: WordPress coding standards (tabs, snake_case, PascalCase classes)
- Class prefix `Subpage_Roller_`, constants `OUA_ONLINE_*`, text domain
  `ouachita-online`
- Rollers' button style comes from MetaManager's Button Styles settings via
  `includes/class-oua-settings.php` (reads `mm_meta_settings` /
  `mm_meta_contact_style`; honors saved settings even without MetaManager;
  built-in defaults otherwise). Do not hardcode button colors in the CSS.
- The slider is dependency-free vanilla JS; no build step.

## Testing

Minimum bar per change: `php -l` every PHP file, and one live check on
ouachita.online (blog sidebar roller renders, button style matches the
MetaManager Button Styles page).

## Versioning

Semantic versioning; bump `OUA_ONLINE_VERSION` and the plugin header
together. Never re-tag broken releases — fix and bump.
