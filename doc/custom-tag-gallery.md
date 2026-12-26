---
title: The custom tag gallery and roadmap
order: 2
---

# The custom tag gallery and roadmap

The documentation site shows every custom tag of the Exponential library at
[`/custom-tags`](https://doc.exponential.earth/custom-tags) and the planned tags at
[`/custom-tags/roadmap`](https://doc.exponential.earth/custom-tags/roadmap). Nothing on these pages is written by
hand: they are generated from the installation, so a tag added to the kernel appears with the next update of the site.

## Where the content comes from

| What | Source |
|---|---|
| The tags, their families, attributes, outputs, aliases and flags | The kernel's custom tag registry (`expCustomTagRegistry`) |
| The example of a tag | The first `xml` code block below `## Stored form` (or `## Example`) on the tag's page in the help center (`doc/eng-us/customtags/<id>.md` or `doc/eng-us/reference/custom-tags/<id>.md`, or one folder below either). A tag without a page gets an example built from its definition: each attribute with its default, or a valid value of its type |
| The rendered outputs | The example rendered live through the kernel's XHTML output handler in the output contexts `web`, `email`, `print` and `feed`, and the structured form the REST and GraphQL APIs give |
| The roadmap | `share/customtags/roadmap.json`; the status of each tag is worked out live against the registry |

Before the kernel has the custom tag library, the gallery says that the library is in development.

## The pages

- **The gallery** (`/custom-tags`): the families with their tag counts and a search over ids, labels and
  descriptions (English and the reader's language). The full list names the tags; a family
  (`/custom-tags/(family)/<family>`) or a search (`/custom-tags/(search)/<text>`) shows each tag's example rendered
  live, with its stored ezxml. 24 tags a page (`(offset)/<n>`).
- **A tag** (`/custom-tags/(tag)/<id>`): the facts (inline or block, what it may contain, since, default set,
  JavaScript, consent facade, schema.org type, aliases), the stored ezxml to type by hand, the attributes with their
  types, defaults and rules, and the example in every output with the HTML each gives. An alias redirects to its tag.
- **The roadmap** (`/custom-tags/roadmap`): the counts by status, a filter by family and status
  (`(family)/<family>`, `(status)/available|written|planned`), and the planned tags with their purpose. *Available*: the
  tag is part of the kernel (it links to its gallery page); *Written, in development*: the tag
  is written and not yet part of the kernel; *Planned*: not written yet.

Every filter is a view parameter, never a query string: the forms post, and the view redirects to the address with
the filters.

## Settings

`exp_doc.ini` `[CustomTagGallerySettings]`:

| Setting | Default | Meaning |
|---|---|---|
| `Path` | `custom-tags` | The gallery's URL alias (migration `20261226090000_doc_custom_tag_gallery.yml`) |
| `RoadmapPath` | `custom-tags/roadmap` | The roadmap's URL alias (the same migration) |
| `Limit` | `24` | Tags a page in a family or a search |
| `RoadmapLimit` | `100` | Tags a page of the roadmap |
| `FamilyLabels[<family>]` | layout, media, data, commerce ... | The English label of each family of the registry, in the gallery's order; translated in the context `design/exp_doc/customtags` |

The views are `doc/customtags` and `doc/customtagroadmap` (policy `doc/read`). Readers reach them through the URL
aliases; only the forms post to `/doc/...`, which the site's `/doc` redirect lets through because it redirects GET and
HEAD requests only.

A siteaccess with a `PathPrefix` looks every address up below its prefix, so the two addresses answer 404 until the
gallery's path is excluded, in the `site.ini` override of the installation:

```ini
[SiteAccessSettings]
PathPrefixExclude[]=custom-tags
```

## Updating the roadmap

The plan is kept in the library's planning catalogue. Regenerate the public file from it (public fields only: id,
label, purpose, family, placement, written or not, JavaScript, third-party service, schema.org type, industry kits):

```bash
python3 -I bin/python/customtag_roadmap.py <catalogue.json> --written <written.tsv> > share/customtags/roadmap.json
```

`--written` lists the tags already written and still in development (id, and tab separated the label, description,
family, placement, JavaScript and third-party flags): only those count as written, and a written tag
the plan does not list is added. Once a tag is part of the kernel the site shows it as available, whatever the file
says.

## Styles

The pages use the shared components (`a4-card`, `a4-btn`, `a4-tag`, `a4-table`, `a4-filterbar`) and the `--a4-*`
tokens only, in `design/standard/stylesheets/exp-doc-customtags.css` (both designs, light and dark mode). The rendered
tags get the library's own style sheets and scripts, linked once a page; their `--exp-tag-*` tokens are tied to the
site's, so a tag follows the site's color mode.

See also: [Custom tag definition reference](/exphelp/viewer/reference/custom-tag-definition.md) and the
[developer guide](/exphelp/viewer/guides/custom-tags-developer.md) in the kernel's help.
