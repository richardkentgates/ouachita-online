# Changelog

All notable changes to Ouachita Online are documented here.

Format follows [Keep a Changelog](https://keepachangelog.com/en/1.0.0/).
Versioning follows [Semantic Versioning](https://semver.org/).

---






## [2.0.6] - 2026-12-22

### Changed
- Auto-incremented version from 2.0.5 to 2.0.6
## [Unreleased]

### Added
- Subpage Roller widget source dropdown gained a **Post Types** optgroup:
  alongside pages, every public non-builtin CPT can be selected (value
  `cpt:{slug}`); the renderer rolls that type's posts with the same slide
  markup. Page selections and the `[subpage_roller]` shortcode are
  unchanged; `update()` validates the slug against `post_type_exists()`.

## [2.0.5] - 2026-12-10

### Changed
- Auto-incremented version from 2.0.4 to 2.0.5
## [2.0.4] - 2026-12-08

### Changed
- Auto-incremented version from 2.0.3 to 2.0.4
## [2.0.3] - 2026-12-08

### Changed
- Auto-incremented version from 2.0.2 to 2.0.3
## [2.0.2] - 2026-12-08

### Changed
- Auto-incremented version from 2.0.1 to 2.0.2
## [2.0.1] - 2026-12-08

### Changed
- Auto-incremented version from 2.0.0 to 2.0.1
## [2.0.0] - 2026-12-08

### Changed
- BREAKING: the local business directory (industry CPTs, listing schema, downloads) moved to the separate MetaManager Local Business add-on. This plugin is the Subpage Roller only.

### Added
- Slide buttons obey the MetaManager Button Styles settings (honored from saved settings even without MetaManager; built-in defaults otherwise)

## [1.1.0] - 2026-12-08

### Added
- Directory: 11 industry CPTs, Listing Details metabox, LocalBusiness schema, downloads, templates (moved to the add-on in 2.0.0)
- MetaManager Button Styles / MM Archives settings integration with graceful fallback

## [1.0.0] - 2026-12-07

### Added
- Initial release: Subpage Roller widget + `[subpage_roller]` shortcode (from the former subpage-roller plugin)
