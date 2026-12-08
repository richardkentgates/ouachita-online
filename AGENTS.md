# AGENTS.md — Ouachita Online

## Purpose

Ouachita.online site plugin: the Subpage Roller widget and `[subpage_roller]`
shortcode (rolling slider of a page's subpages). The directory CPTs live in
the separate **MetaManager Local Business** add-on — never re-add them here.

## Repo & distribution

- Repo: `richardkentgates/ouachita-online` (public)
- **Branches: `dev` → `test` → `main`** with the standard promotion flow
  (`gh workflow run "Promote to Test" --ref dev`, then
  `gh workflow run "Promote to Main" --ref test`) — same rules as the rest of
  the suite (`GITHUB-ACTIONS-RULES.md`; CI auto-bumps the version on every
  dev push; pinned check-ci gates; never merge branches manually).
- **Distribution:** the Promote to Main workflow tags the release and builds
  the install zip (GitHub Releases) — installed manually via Plugins → Add
  New. NOT on apt.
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

CI auto-bumps the patch version on every dev push (plugin header +
`OUA_ONLINE_VERSION` + `CHANGELOG.md`) — never edit versions manually. Never
re-tag broken releases — fix on dev and promote again.
