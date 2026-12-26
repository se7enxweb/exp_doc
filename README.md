# Exponential Documentation (exp_doc)

The Exponential documentation site as an Exponential site: the static documentation export
(https://exponential.doc.exponential.earth) imported into content classes made for documentation, shown in two
designs.

- **Content classes** in the class group Documentation, each with a Bootstrap icon:
  - pages, sections, manuals and versions;
  - tutorials and their steps;
  - FAQ groups and their questions;
  - extension reference pages;
  - images and files.

  Every class has a metadata attribute in the Meta category.
- **The import.** `extension/exp_doc/bin/php/doc-import-pages.php` (or `./console exp:doc:import`) runs the static
  import of [exp_static_html_imports](https://github.com/se7enxweb/exp_static_html_imports) with the documentation's
  type, `--doc-html`, and its rules (`settings/statichtmlimport.ini.append.php`).
  - It can run again: changed pages are updated, and edits made in the CMS are kept.
  - Old paths redirect to the new pages.
  - Known variants of a contributor's name are one person (`[ContributorAliases] Map[]`). Duplicates made earlier
    are merged with `./console exp:doc:contributor-merge --into=<contributor> --from=<duplicate> [--dry-run]`: every
    relation points at the canonical contributor, the duplicate goes to the trash, and its address redirects.
- **Two designs.**
  - **Classic** (`design/doc2025`): the static site, exactly.
  - **Modern** (`design/doc2026`, linked as `design/doc`).

  The header switches between them with one click.
- **The custom tag gallery and roadmap** (`/custom-tags`, `/custom-tags/roadmap`): every tag of the kernel's custom
  tag library rendered live from its registry, and the planned tags with their status. See
  [doc/custom-tag-gallery.md](doc/custom-tag-gallery.md).

Install: see [INSTALL.md](INSTALL.md). Credits for the original design and content: [CREDITS.md](CREDITS.md).

License: GNU General Public License v2.0 (or any later version). Copyright (C) 1998 - 2026 Exponential Foundation
and 7x.
