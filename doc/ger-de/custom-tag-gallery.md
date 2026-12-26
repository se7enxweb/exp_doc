---
title: Galerie und Roadmap der Custom Tags
order: 2
---

# Galerie und Roadmap der Custom Tags

Die Dokumentationssite zeigt jedes Custom Tag der Exponential-Bibliothek unter
[`/custom-tags`](https://doc.exponential.earth/custom-tags) und die geplanten Tags unter
[`/custom-tags/roadmap`](https://doc.exponential.earth/custom-tags/roadmap). Nichts auf diesen Seiten ist von Hand
geschrieben: Sie werden aus der Installation erzeugt, ein neues Tag des Kernels erscheint also mit der nächsten
Aktualisierung der Site.

## Woher der Inhalt kommt

| Was | Quelle |
|---|---|
| Die Tags, ihre Familien, Attribute, Ausgaben, Aliasse und Merkmale | Die Custom-Tag-Registry des Kernels (`expCustomTagRegistry`) |
| Das Beispiel eines Tags | Der erste `xml`-Codeblock unter `## Stored form` (oder `## Example`) auf der Seite des Tags in der Hilfe (`doc/eng-us/customtags/<id>.md` oder `doc/eng-us/reference/custom-tags/<id>.md`, oder einen Ordner darunter). Ein Tag ohne Seite bekommt ein aus seiner Definition erzeugtes Beispiel: jedes Attribut mit seinem Standardwert oder einem gültigen Wert seines Typs |
| Die dargestellten Ausgaben | Das Beispiel, live durch den XHTML-Ausgabehandler des Kernels in den Ausgabekontexten `web`, `email`, `print` und `feed` dargestellt, und die strukturierte Form der REST- und GraphQL-APIs |
| Die Roadmap | `share/customtags/roadmap.json`; der Status jedes Tags wird live gegen die Registry bestimmt |

Solange der Kernel die Custom-Tag-Bibliothek nicht hat, sagt die Galerie, dass sie in Entwicklung ist.

## Die Seiten

- **Die Galerie** (`/custom-tags`): die Familien mit ihrer Anzahl Tags und eine Suche in IDs, Bezeichnungen und
  Beschreibungen (Englisch und die Sprache des Lesers). Die ganze Liste nennt die Tags; eine Familie
  (`/custom-tags/(family)/<familie>`) oder eine Suche (`/custom-tags/(search)/<text>`) zeigt das Beispiel jedes Tags
  live dargestellt, mit seinem gespeicherten ezxml. 24 Tags je Seite (`(offset)/<n>`).
- **Ein Tag** (`/custom-tags/(tag)/<id>`): die Eckdaten (inline oder Block, was es enthalten darf, seit wann,
  Standardauswahl, JavaScript, Einwilligungsfassade, schema.org-Typ, Aliasse), das gespeicherte ezxml zum Eingeben von
  Hand, die Attribute mit Typen, Standardwerten und Regeln, und das Beispiel in jeder Ausgabe mit dem HTML, das sie
  ergibt. Ein Alias leitet auf sein Tag weiter.
- **Die Roadmap** (`/custom-tags/roadmap`): die Anzahl je Status, ein Filter nach Familie und Status
  (`(family)/<familie>`, `(status)/available|written|planned`) und die geplanten Tags mit ihrem Zweck. *Verfügbar*: Das
  Tag ist Teil des Kernels (es verlinkt auf seine Galerieseite); *Geschrieben, in Entwicklung*: Das
  Tag ist geschrieben und noch nicht Teil des Kernels; *Geplant*: noch nicht geschrieben.

Jeder Filter ist ein View-Parameter, nie ein Query-String: Die Formulare senden per POST, die View leitet auf die
Adresse mit den Filtern weiter.

## Einstellungen

`exp_doc.ini` `[CustomTagGallerySettings]`:

| Einstellung | Standard | Bedeutung |
|---|---|---|
| `Path` | `custom-tags` | Der URL-Alias der Galerie (Migration `20261226090000_doc_custom_tag_gallery.yml`) |
| `RoadmapPath` | `custom-tags/roadmap` | Der URL-Alias der Roadmap (dieselbe Migration) |
| `Limit` | `24` | Tags je Seite einer Familie oder Suche |
| `RoadmapLimit` | `100` | Tags je Seite der Roadmap |
| `FamilyLabels[<familie>]` | layout, media, data, commerce ... | Die englische Bezeichnung jeder Familie der Registry, in der Reihenfolge der Galerie; übersetzt im Kontext `design/exp_doc/customtags` |

Die Views sind `doc/customtags` und `doc/customtagroadmap` (Richtlinie `doc/read`). Leser erreichen sie über die
URL-Aliasse; nur die Formulare senden an `/doc/...`, was die `/doc`-Weiterleitung der Site durchlässt, weil sie nur
GET- und HEAD-Anfragen weiterleitet.

Ein Siteaccess mit `PathPrefix` sucht jede Adresse unter seinem Präfix; die beiden Adressen antworten deshalb mit 404,
bis der Pfad der Galerie im `site.ini`-Override der Installation ausgenommen ist:

```ini
[SiteAccessSettings]
PathPrefixExclude[]=custom-tags
```

## Die Roadmap aktualisieren

Der Plan liegt im Planungskatalog der Bibliothek. Die öffentliche Datei daraus neu erzeugen (nur öffentliche Felder:
ID, Bezeichnung, Zweck, Familie, Platzierung, geschrieben oder nicht, JavaScript, Drittanbieterdienst, schema.org-Typ,
Branchenpakete):

```bash
python3 -I bin/python/customtag_roadmap.py <catalogue.json> --written <written.tsv> > share/customtags/roadmap.json
```

`--written` nennt die bereits geschriebenen Tags, die noch in Entwicklung sind (ID und, durch Tabulatoren getrennt,
Bezeichnung, Beschreibung, Familie, Platzierung, JavaScript- und Drittanbieter-Merkmal): Nur diese zählen als
„geschrieben, in Entwicklung“, und ein geschriebenes Tag, das der Plan nicht kennt, wird ergänzt. Sobald ein Tag
Teil des Kernels ist, zeigt die Site es als verfügbar, egal was die Datei sagt.

## Styles

Die Seiten verwenden nur die gemeinsamen Komponenten (`a4-card`, `a4-btn`, `a4-tag`, `a4-table`, `a4-filterbar`) und
die `--a4-*`-Tokens, in `design/standard/stylesheets/exp-doc-customtags.css` (beide Designs, heller und dunkler
Modus). Die dargestellten Tags bekommen die Stylesheets und Skripte der Bibliothek, einmal je Seite verlinkt; ihre
`--exp-tag-*`-Tokens sind an die der Site gebunden, ein Tag folgt also dem Farbmodus der Site.

Siehe auch: [Referenz der Custom-Tag-Definition](/exphelp/viewer/reference/custom-tag-definition.md) und das
[Entwicklerhandbuch](/exphelp/viewer/guides/custom-tags-developer.md) in der Hilfe des Kernels.
