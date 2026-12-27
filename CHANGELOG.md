# Changelog

## 6.1.5 - 2026-12-28

### Fixed
- Fixed inline footnotes losing their links and formatting when a CKEditor field was opened and saved.
- Fixed custom attributes for anchors, list items and back links replacing the IDs and link targets that connect references with their definitions.

## 6.1.4 - 2026-12-19

### Changed

- Updated the CKEditor build tools. Rebuilding the Footnotes editor assets now requires Node.js 24.11 or later.

## 6.1.3 - 2026-12-09

### Fixed
- Fixed footnote lists using ARIA roles that fail accessibility checks. Existing CKEditor content is updated when the entry is next saved. ([#59](https://github.com/verbb/footnotes/issues/59))

## 6.1.2 - 2026-11-30

### Fixed
- Fixed a high-severity cross-site scripting vulnerability.

## 6.1.1 - 2026-10-28

### Changed
- Update build dependencies and group Dependabot security updates.
- Update SVGO, PostCSS, Nano ID and Browserslist dependencies.
- Update CKEditor build dependencies.

### Removed
- Remove unused CKEditor tooling and update compatibility.

## 6.1.0 - 2026-10-07

### Added
- Added rich footnote editing directly in CKEditor, including formatted definitions, repeated references, and accessible backlinks.
- Added `craft.footnotes.collection()` for moving, combining, and customising footnote output in Twig.
- Added configurable plain (`1`) or square-bracketed (`[1]`) in-text reference styles, with a plugin-wide default and per-collection overrides.

### Changed
- Changed CKEditor content to include accessible references and definitions so fields render complete footnotes without a Twig filter.

### Fixed
- Fixed CKEditor and Redactor integration when Footnotes initialises first.
- Fixed a moderate-severity denial-of-service vulnerability.
- Fixed a low-severity denial-of-service vulnerability.

### Deprecated
- Deprecated the request-global `footnotes` filter and `footnotes()`, `footnotes_items()`, `footnotes_exist()`, and `footnotes_set()` functions in favour of collections. Existing templates remain supported.

## 6.0.8 - 2026-10-07

### Changed
- Require Verbb Base 3.0.20 or later so shared control-panel layouts use the current asset bundle namespace. ([verbb-base#3](https://github.com/verbb/verbb-base/issues/3))

## 6.0.7 - 2026-10-05

### Fixed
- Fixed a moderate-severity denial-of-service vulnerability.
- Fixed a low-severity denial-of-service vulnerability.

## 6.0.6 - 2026-10-02

### Changed
- Updated the required version of `verbb/base` to 3.0.19.

### Fixed
- Fixed a moderate-severity denial-of-service vulnerability.

## 6.0.5 - 2026-09-30

### Changed
- Route plugin settings through the plugin’s authorized settings controller.

## 6.0.4 - 2026-09-14

### Changed
- Updated documentation for clearer, more consistent guidance.
- Clarified optional PHP configuration with focused examples and linkable setting details.

## 6.0.3 - 2026-09-13

### Changed
- Normalize plugin settings.

## 6.0.2 - 2026-05-10

### Added
- Add support for scoped footnote items/anchors when rendering multiple times.
- Add `footnotes_items()`.

## 6.0.1 - 2026-03-24

### Added
- Add GraphQL support for footnotes.

## 6.0.0 - 2026-03-16

### Added
- Add revamped UI for managing footnotes in the control panel.
- Add support for `craftcms/ckeditor:^5.0`.

## 5.2.1 - 2026-03-16

### Changed
- Revert CKEditor 5.0+ support and new editor, in favour of pinning to CKEditor 4.x.

## 5.2.0 - 2026-03-15

### Added
- Add revamped UI for managing footnotes in the control panel.
- Add support for `craftcms/ckeditor:^5.0`.

## 5.1.3 - 2025-11-29

### Added
- Add `footnotes_set` Twig function.

## 5.1.2 - 2025-11-06

### Changed
- Update English translations.

## 5.1.0 - 2025-03-21

### Added
- Add support for [CKEditor](https://plugins.craftcms.com/ckeditor).

### Deprecated
- Deprecated [Redactor](https://plugins.craftcms.com/redactor) support.

## 5.0.0 - 2024-05-13

### Changed
- Now requires PHP `8.2.0+`.
- Now requires Craft `5.0.0+`.

## 4.1.1 - 2025-07-18

### Changed
- Update English translations.

## 4.1.0 - 2025-03-24

### Added
- Add support for [CKEditor](https://plugins.craftcms.com/ckeditor).

### Deprecated
- Deprecated [Redactor](https://plugins.craftcms.com/redactor) support.

## 4.0.2 - 2023-10-25

### Added
- Add `tabindex=“0”` to `<sup>` footnotes.

### Changed
- Only admins are now allowed to access plugin settings.

## 4.0.1 - 2022-12-03

### Fixed
- Fix an error when viewing the field in Live Preview with no value.

## 4.0.0 - 2022-08-27

### Changed
- Now requires PHP `8.0.2+`.
- Now requires Craft `4.0.0+`.

## 3.0.0 - 2022-08-27

> {note} The plugin’s package name has changed to `verbb/footnotes`. Footnotes will need be updated to 3.0 from a terminal, by running `composer require verbb/footnotes && composer remove vierbeuter/craft-footnotes`.

### Added
- Add the ability to pass `anchorAttributes` object to `footnotes` filter.
- Add the ability to pass `superscriptAttributes` object to `footnotes` filter.
- Add the ability to pass `anchorAttributes` object to `footnotes` function.

### Changed
- Migration to `verbb/footnotes`.
- Now requires Craft 3.7+.

## 2.2.2 - 2019-11-08

### Fixed
 - yet another fix of changelog file … please, don't ask

## 2.2.1 - 2019-11-08

### Fixed
 - fixed changelog format to be recognized by Craft Plugin Store … again 😪

## 2.2.0 - 2019-11-08

### Added
 - [#3](https://github.com/Vierbeuter/craft-footnotes/issues/3): new setting for changing how to deal with duplicate footnotes &rarr; either combine identical footnotes to one footnote (which is the behaviour of all previous releases and therefore the plugin's default) or list all footnotes seperately, even those that are equal (which is optional, of course)
 - German translations for settings page
 - slightly extended the README file

### Fixed
 - minor fix of docs: added missing note to README about the `<sup>` tag's `footnote` class (which has been added with release 2.1.0)

## 2.1.1 - 2019-10-30

### Fixed
 - [#6](https://github.com/Vierbeuter/craft-footnotes/issues/6): fixed the footnote button whose icon always stayed black, also on hovering &rarr; now the icon color does change on hovering the button
 - fixed changelog format to be recognized by Craft Plugin Store

## 2.1.0 - 2019-10-30

### Changed
 - [#6](https://github.com/Vierbeuter/craft-footnotes/issues/6): changed icon of footnote button and slightly changed the behaviour of the footnote button: footnotes are not just tagged with `<sup>…</sup>` any longer, now they're tagged with `<sup class="footnote">…</sup>` to make footnotes coexist with regular superscript text

### Fixed
 - changelog format

## 2.0.0 - 2019-10-29

### Added
 - minor improvement: set icon for footnote button

### Changed
 - update sources for Craft CMS 3

## 1.1.3 - 2017-05-10

### Added
 - minor improvement: Footnotes directly followed by other footnotes (either with or without whitespace characters between them) will now be comma-separated:  
*"your text<sup>2</sup> <sup>3</sup><sup>4</sup>"* will now be rendered as *"your text<sup>2, 3, 4</sup>"*

## 1.1.2 - 2017-03-31

### Fixed
 - fixed anchor link replacement in "footnotes" filter

## 1.1.1 - 2016-07-19

### Fixed
- [#2](https://github.com/Vierbeuter/craft-footnotes/issues/2): fixed missing settings template

## 1.1.0 - 2016-07-05

### Added
 - [#1](https://github.com/Vierbeuter/craft-footnotes/issues/1): anchor links can now be added to footnotes

## 1.0.0 - 2016-06-23

### Added
- First version of footnotes plugin released for Craft CMS 2
