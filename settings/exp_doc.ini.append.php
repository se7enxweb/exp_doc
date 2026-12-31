<?php /* #?ini charset="utf-8"?

# exp_doc: the documentation site.
[DocSettings]
# The remote id of the Documentation site's root node (the migration creates it)
RootRemoteID=exp_doc_site_root
# The remote id of the media folder
MediaRemoteID=exp-doc-media
# Who gets the feedback of "Was this page helpful?" (empty: site.ini [MailSettings] AdminEmail)
FeedbackRecipient=
# The PDF tools for a manual, tried in this order: ezpdf, chromium, wkhtmltopdf
PdfTools[]
PdfTools[]=ezpdf
PdfTools[]=chromium
PdfTools[]=wkhtmltopdf


# The Classic design (doc2025): the frame of the static documentation site (design/doc2025, templates/parts/doc_*).
[ClassicSettings]
# The front page's title, description and Open Graph site name (parts/doc_head.tpl)
FrontTitle=The Official Documentation For Exponential 6 CMS
# The heading of the front page and its last path item (the static index.html was the page "Exponential")
FrontHeading=Exponential
FrontDescription=Read Exponential Documentation For Free and Join Our Community!
SiteName=Exponential 6.0 CMS Documentation
# Every other page: "<path from the page up> - <TitleSuffix>"
TitleSuffix=Doc
# The first item of the path line, linking the front page
PathHomeName=7x
# The static file whose page the path's "documentation" (the site's root) links
PathRootSource=documentation.html
# The static start page: the root shows its description; while that is empty, the body of the page imported from
# this file (hidden since the root took its place)
RootSource=index.html
# The first folders of the static paths whose pages come from the Confluence space: their byline is drawn in the
# Confluence markup (parts/doc_confluence_meta.tpl), not the ezdoc "Written by" box
ConfluencePrefixes[]
ConfluencePrefixes[]=display
ConfluencePrefixes[]=pages
ConfluencePrefixes[]=label
# The meta tags of every page, as on the static site
MetaTags[]
MetaTags[author]=7x
MetaTags[copyright]=Exponential Foundation and 7x
MetaTags[description]=Exponential Documentation
MetaTags[keywords]=Exponential, documentation, manual, reference, 7x
# The caution box above every page (parts/doc_disclaimer.tpl): enabled|disabled
Disclaimer=enabled
# The views without the caution box (the start of the address below the site's root), as on the static site
DisclaimerHideViews[]
DisclaimerHideViews[]=content/advancedsearch
# The left menu (parts/doc_menu.tpl): the classes whose node opens a "Table of contents" (a manual version, an
# extension with its versions), the sections that open one too (by their static source path: the static Upgrading
# and Tutorials pages had a table of contents, the other sections the quick links), the classes whose node opens
# the flat "Table of contents" of its steps (a tutorial), and those whose node opens a flat list (the FAQ); a page
# under none of them shows the quick links
TocRootClasses[]
TocRootClasses[]=exp_doc_version
TocRootClasses[]=exp_doc_extension
TocRootSources[]
TocRootSources[]=Exponential/Upgrading.html
TocRootSources[]=Tutorials.html
StepsRootClasses[]
StepsRootClasses[]=exp_doc_tutorial
ListRootClasses[]
ListRootClasses[]=exp_doc_faq
# The classes left out of the flat list and the steps menu: as MenuHideClasses, but the FAQ's questions and the
# tutorial's steps are what those two menus list
ListMenuHideClasses[]
ListMenuHideClasses[]=exp_doc_image
ListMenuHideClasses[]=exp_doc_file
ListMenuHideClasses[]=exp_doc_contributor
ListMenuHideClasses[]=exp_doc_historical
ListMenuHideClasses[]=comment_historical
ListMenuHideClasses[]=comment
# How deep the open chapter of a table of contents unfolds
TocDepth=2
# The class of the historical comments of the old site under a page (parts/doc_comments.tpl in Classic,
# parts/doc_historical_comments.tpl in Modern; replies are their children, in the order of their priority)
CommentClass=comment_historical
# The pages that draw the static site's empty comments block ("Comments", "There are no comments.", "New comment")
# when they have no comments (parts/doc_comments.tpl): the classes, and the starts of their static source paths (the
# manuals' pages had it, the version landings, FAQ, tutorials, extensions and Confluence pages did not)
EmptyCommentsClasses[]
EmptyCommentsClasses[]=exp_doc_page
EmptyCommentsClasses[]=exp_doc_section
EmptyCommentsPrefixes[]
EmptyCommentsPrefixes[]=Exponential/
EmptyCommentsPrefixes[]=doc_hidden/Exponential/
# Classes never listed in the menus
MenuHideClasses[]
MenuHideClasses[]=exp_doc_image
MenuHideClasses[]=exp_doc_file
MenuHideClasses[]=exp_doc_faq_question
MenuHideClasses[]=exp_doc_tutorial_step
MenuHideClasses[]=exp_doc_contributor
MenuHideClasses[]=exp_doc_historical
MenuHideClasses[]=comment_historical
# the readers' new comments (parts/doc_page_comments.tpl lists them)
MenuHideClasses[]=comment
# Nodes never listed in the menus, by remote id: the Contributors folder (its people have their own pages, linked
# from the bylines)
MenuHideNodeRemoteIDs[]
MenuHideNodeRemoteIDs[]=exp-doc-contributors
# the media folder (images and files of the pages, not pages)
MenuHideNodeRemoteIDs[]=exp-doc-media
# Pages never listed in the menus, by name (exactly, or with the suffix the import adds to a taken name: "Comments
# (11403666)"): the old site's view of one comment was a page of its own, headed "Comments"; the import made 88 of
# them, which the old site's menus never listed (the comment itself is below its page as comment_historical)
MenuHideNames[]
MenuHideNames[]=Comments
# The social links of the footer: SocialLinks[<label>]=<address>
SocialLinks[]
SocialLinks[YouTube]=https://www.youtube.com/@ExponentialCMSInsights
SocialLinks[Linkedin]=http://www.Linkedin.com/groups?gid=2759&trk=myg_ugrp_ovr
SocialLinks[Instagram]=https://www.Instagram.com/se7enxweb
SocialLinks[Facebook]=http://facebook.exponential.earth
SocialLinks[BlueSky]=https://bsky.app/profile/exponentialcms.bsky.social
SocialLinks[X]=https://twitter.com/se7enxweb
# The class of a social link where the static footer's was not the label (class="youtube" on the YouTube link):
# SocialClasses[<label>]=<class>
SocialClasses[]
SocialClasses[YouTube]=youtube

# The quick links of the Classic front and top-level pages (parts/doc_menu_quicklinks.tpl), as on the static site.
# Links[]=<static file the page was imported from>;<label>, or Links[]=path:<url alias>;<label> for a page the site has
# of its own (/choose, /products)
[ClassicQuicklinks]
# The groups of the front page
Groups[]
Groups[]=exponential
Groups[]=platform
Groups[]=extensions
# The groups of every other page with the quick links: the static site's shorter "Exponential" group, no
# "Exponential Platform"
PageGroups[]
PageGroups[]=exponential_page
PageGroups[]=extensions

[Quicklinks_exponential_page]
Heading=Exponential
Links[]
Links[]=path:choose;Choosing a product
Links[]=path:products;Products
Links[]=Exponential/Technical-manual/6.html;Technical manual (v6.x)
Links[]=Exponential/User-manual/6.html;User manual (v6.x)
Links[]=Exponential/Upgrading.html;Upgrading manual
Links[]=documentation.html;Manual Downloads
Links[]=display/MAIN/ExponentialPlatformDocumentationCenter.html;Symfony Stack (5.x) Manuals
Links[]=Tutorials.html;Tutorials
Links[]=FAQ.html;FAQ

[Quicklinks_exponential]
Heading=Exponential
Links[]
Links[]=path:choose;Choosing a product
Links[]=path:products;Products
Links[]=Exponential/Technical-manual/6.x/Reference.html;TM : Reference (v6.x)
Links[]=Exponential/Technical-manual/6.html;Technical manual (v6.x)
Links[]=Exponential/User-manual/6.html;User manual (v6.x)
Links[]=Extensions.html;Extensions
Links[]=Tutorials.html;Tutorials
Links[]=FAQ.html;FAQ
Links[]=Exponential/Upgrading.html;Upgrading manual
Links[]=documentation.html;Manual Downloads (PDF / Zip+HTML)
Links[]=display/MAIN/ExponentialPlatformDocumentationCenter.html;Symfony Stack (5.x) Manuals
Links[]=License.html;Documentation License
Links[]=doc_hidden/Standing-on-the-shoulders-of-giants.html;Credits

[Quicklinks_platform]
Heading=Exponential Platform
Links[]
Links[]=display/MAIN/ExponentialPlatformDocumentationCenter.html;Symfony Stack (5.x) Manuals

[Quicklinks_extensions]
Heading=Extensions
HeadingSource=Extensions.html
Links[]
Links[]=Extensions/Exponential-extensions.html;All bundled extensions
Links[]=Extensions/Exponential-extensions/eZ-Find.html;eZ Find
Links[]=Extensions/Exponential-extensions/eZ-Flow.html;eZ Flow
Links[]=Extensions/Exponential-extensions/Website-Interface.html;Website Interface (eZ Webin)
Links[]=Extensions/Exponential-extensions/eZ-JS-Core.html;eZ JS-Core
Links[]=Extensions/Exponential-extensions/Online-Editor/4.html;eZ Online Editor (eZ OE)
Links[]=Extensions/Exponential-extensions/eZ-Image-Editor.html;eZ Image Editor
Links[]=Extensions/Exponential-extensions/eZ-Multiupload.html;eZ Multiupload
Links[]=Extensions/Exponential-extensions/Exponential-Extension-for-Oracle-R-database.html;Exponential Extension for <br />Oracle&reg; database

# The Modern design (doc2026, the "doc" design)
[ModernSettings]
SiteName=Exponential Documentation
SiteDescription=The documentation of Exponential: installation, configuration, development and every extension.
LandingTitle=Exponential Documentation
# The landing heading after the official logo, which stands for the word "Exponential" (named so for screen readers)
LandingHeading=Documentation
LandingText=Install, configure, extend and run Exponential: manuals for every version, tutorials, FAQ and the extensions.
# Documentation sites paired with this one (2026-11-26): the docs of a brand live at doc.<brand domain>. One line names
# them all, in the footer and under the front page's search (exp_doc/pair_sites.tpl): PairSelf is this site, PairSites[]
# the others, each "<url>;<name>". Empty PairSites[]: no line.
PairSelf=
PairSites[]
# More sections at the end of the front page (Modern), before the help center's bottom blocks: templates other
# extensions provide, as design: URIs, in this order (e.g. design:exp_world/cards.tpl). Empty: none.
LandingTemplates[]
# More stylesheets (Modern) for what those templates draw, packed with the design's own in the page head, after them
# (file names below stylesheets/ of a design, e.g. exp_world.css). Empty: none.
Stylesheets[]
# The last box of the front page's Manuals (Modern): the upgrade guides, at this path below the site's root; empty: none
UpgradeGuidesPath=exponential/upgrading
# The products of the front page, in this order: "<path below the site's root>;<name>;<one line>[;<status>]".
# The name is always this one (the owner's product names); the short text and status come from the container node at
# that path once it exists (its short_description, summary or intro, else the description of its Metadata attribute,
# which editors change), until then
# these (plain lines on purpose: the containers carry the products' own texts). A status of [ModernSettings]
# SupportedStatuses[] gets the Supported badge. Each container is the product's landing page ([ProductLandingSettings]).
ProductList[]
ProductList[]=exponential;Exponential;Manuals, tutorials, upgrading and the extensions of Exponential.;current
ProductList[]=platform;Exponential Platform;The documentation of Exponential Platform.;current
ProductList[]=platform/legacy;Exponential Platform Legacy;The documentation of Exponential Platform Legacy.;current
ProductList[]=platform/nexus;Exponential Platform Nexus;The documentation of Exponential Platform Nexus.;current
ProductList[]=platform/dxp;Exponential Platform DXP;The documentation of Exponential Platform DXP.;current
ProductList[]=basic;Exponential Basic;The documentation of Exponential Basic.;current
# The page of every product (below the site's root; [PageDisplaySettings] draws the list on it): the front page links
# to it when it shows fewer products than ProductList[]
ProductsPath=products
# The products the front page (Modern) shows, their ProductList paths, in ProductList order; the others are on the
# page of every product (ProductsPath), which the front page links to. Empty: every product.
FrontProductList[]
FrontProductList[]=exponential
FrontProductList[]=platform/dxp
# How many levels the page tree (parts/doc_tree.tpl) draws below the manual version
TreeDepth=3
# How many of the site's top pages the tree of a page outside the manuals lists (then a link to all of them)
SiteTreeLimit=40
# The classes that count as pages (recently changed on the front page)
PageClasses[]
PageClasses[]=exp_doc_page
PageClasses[]=exp_doc_section
PageClasses[]=exp_doc_tutorial
PageClasses[]=exp_doc_faq
PageClasses[]=exp_doc_extension
# "Was this page helpful?" under every page (parts/doc_feedback.tpl): enabled or disabled
Feedback=enabled
# The information collector attributes of "Was this page helpful?" (parts/doc_feedback.tpl); a class without them
# shows no form
FeedbackAttributes[]
FeedbackAttributes[]=feedback_helpful
FeedbackAttributes[]=feedback_comment
# The version statuses that count as supported: those versions get the accent outline and a "Supported" badge
# (parts/doc_version_tag.tpl); the other statuses (legacy, EOL) show as their own badge
SupportedStatuses[]
SupportedStatuses[]=current
SupportedStatuses[]=maintained
# The content types offered as quick filters above the search results (content/search.tpl)
SearchQuickClasses[]
SearchQuickClasses[]=exp_doc_tutorial
SearchQuickClasses[]=exp_doc_faq
SearchQuickClasses[]=exp_doc_extension
# The admin siteaccess's address prefix, for "Edit this page"
AdminPrefix=admin
# The image size embedded images are shown at
EmbedImageAlias=large
# The front page's "Recent forum activity" (Modern): the newest topics and replies of the Exponential Share forums,
# read by the server from this RSS 2.0 feed (https only) with the kernel commit feed's timeout and cache time
# (exphelp.ini [CommitFeedSettings]); empty: no box. Links are always made on this address's host.
ForumFeedURL=https://share.exponential.earth/rss/feed/all_forums
# How many posts the box lists
ForumFeedLimit=8
# The "See all forum activity" link
ForumURL=https://share.exponential.earth/forums
# Titles left out of the box: shell patterns (* and ?), case-insensitive, matched against the whole title without
# "Re: " (escorts leaves out exactly "escorts", *escort* every title containing it). Empty: everything shows.
ForumFeedExcludeTitles[]

# The brand images of both designs (bin/python/doc_brand_images.py, from the official logo): the theme color for
# light and dark (the accent and the dark surface tokens), and the manuals that have their own social image
# (images/og-<manual name, lower case, dashes>.png)
[BrandSettings]
ThemeColor=#f26a21
ThemeColorDark=#1a1f29
ManualImages[]
ManualImages[]=technical-manual
ManualImages[]=user-manual

# The custom tag gallery and roadmap (the views doc/customtags and doc/customtagroadmap, classes/expdoccustomtags.php):
# every library tag of the kernel's custom tag registry, rendered live, and the planned tags of
# share/customtags/roadmap.json with their status
[CustomTagGallerySettings]
# The gallery's address: its URL alias (migrations/20261226090000_doc_custom_tag_gallery.yml), from the site's root
Path=custom-tags
# The roadmap's address: its URL alias (the same migration)
RoadmapPath=custom-tags/roadmap
# Tags per page of a family or a search (each rendered live), and of the full list
Limit=24
# Tags per page of the roadmap
RoadmapLimit=100
# The English label of each family of the registry (content.ini Family=); the order is the gallery's order. A family
# not listed is shown by its name. The labels are translated in the context design/exp_doc/customtags.
FamilyLabels[]
FamilyLabels[layout]=Layout and text
FamilyLabels[text]=Text
FamilyLabels[media]=Media
FamilyLabels[data]=Data and content
FamilyLabels[content]=Content
FamilyLabels[commerce]=Commerce and marketing
FamilyLabels[marketing]=Marketing
FamilyLabels[navigation]=Navigation
FamilyLabels[social]=Social
FamilyLabels[form]=Forms
FamilyLabels[general]=General

# The recent changes (the view doc/recent, classes/expdocrecent.php) and the front page's link to them
[RecentSettings]
# The view's address: its URL alias (migrations/20261104100800_doc_recent.yml), from the site's root
Path=recent
# The recent comments (the view doc/comments) and their URL alias (migrations/20261104101100_doc_recent_comments_and_new.yml)
CommentsPath=recent/comments
# The pages added, newest first (the view doc/new), and its URL alias (the same migration)
NewPath=recent/new
# The newest ratings (the view doc/ratings), and its URL alias (migrations/20261104101400_doc_recent_ratings.yml)
RatingsPath=recent/ratings
# The classes the list takes: the pages, and the historical copies (shown as "moved to history")
Classes[]
Classes[]=exp_doc_page
Classes[]=exp_doc_section
Classes[]=exp_doc_tutorial
Classes[]=exp_doc_faq
Classes[]=exp_doc_extension
Classes[]=exp_doc_historical
HistoryClasses[]
HistoryClasses[]=exp_doc_historical
# Entries per page: the choices, and the default
Limits[]
Limits[]=20
Limits[]=50
Limits[]=100
DefaultLimit=20
# The Atom feed's entries
FeedLimit=30
# Characters of the body shown below each entry
ExcerptLength=220
# The contributors of the filter: the Contributors folder's exp_doc_contributor objects, by name, at most this many
ContributorFolderRemoteID=exp-doc-contributors
ContributorLimit=500

# The Confluence container (/platform/confluence, the spaces of the former documentation center, made by the import
# from display/confluence/): Modern draws the spaces' landing page for it (parts/doc_platform_landing.tpl). Until
# 2026-11-04 this was the Platform container, which is a product landing page now ([ProductLandingSettings]).
[PlatformSettings]
RemoteID=staticimport-doc-html-8565d9ad2d987fe3c2406f986f5f4fbc
# How many recently changed pages of the spaces the landing lists
RecentLimit=8

# The Confluence pages in the Classic design (fetch exp_doc/confluence_context, parts/confluence_*.tpl): the pages below
# the Confluence container and the pages imported from a [ClassicSettings] ConfluencePrefixes[] path show in the static
# site's Atlassian frame (its header, the space's sidebar with the page tree, the breadcrumbs, the byline, the labels,
# the comments and the Confluence footer), filled from the content tree.
[ConfluenceFrame]
# The classes of a page's attachments (its related objects of these classes, listed in the page's "..." menu)
AttachmentClasses[]
AttachmentClasses[]=exp_doc_image
AttachmentClasses[]=exp_doc_file
# The heading of the sidebar's first block of links, on spaces with links ([ConfluenceSpace_<key>] Links[])
LinksHeading=General

# A space's sidebar as the static space had it ([ConfluenceSpace_<space key>], the key is the space's short title):
# Heading: the heading above "Back to the top" (default: the space's name); SearchName: the name in the search box's
# placeholder "search <name> docs" (default: the space's name); Links[]=<address or static file>;<label>: the links of
# the first block (a static file names the page imported from it)
[ConfluenceSpace_DEVELOPER]
Heading=Developer documentation
Links[]
Links[]=http://ez.no/;eZ Systems Website
Links[]=display/USER.html;Editor documentation

[ConfluenceSpace_USER]
Heading=Editor documentation
SearchName=Editor
Links[]
Links[]=http://ez.no/;eZ Systems Website
Links[]=display/DEVELOPER/Documentation.html;Developer documentation

# The products' landing pages: the container at each path of [ModernSettings] ProductList[] (fetch exp_doc/
# product_landing). Modern draws the whole page (parts/doc_product_landing.tpl: the hero with the product's text, its
# Supported badge and its links, its sections as cards, the related sections, the container's own text, the recently
# changed pages and the family); Classic keeps its page and adds the product's box after the heading (the links, the
# sections and the family, exp_doc/product_*.tpl). The texts are content: the product's short text is the description
# of the container's Metadata attribute, the longer one its body.
[ProductLandingSettings]
# How many of a product's sections show as cards; with more, a link to all of them (the node's sitemap view)
MaxSections=8
# How many recently changed pages the landing lists
RecentLimit=8
# The classes of a container's children that are no section cards: the version containers (the manuals' cards carry
# their versions) and the historical copies
HideSectionClasses[]
HideSectionClasses[]=exp_doc_version
HideSectionClasses[]=exp_doc_historical
HideSectionClasses[]=comment
HideSectionClasses[]=comment_historical
# The guide comparing every distribution (the help center's DISTRIBUTIONS.md), linked from the family box
CompareURL=exphelp/viewer/DISTRIBUTIONS.md#1-the-quick-start-which-one-should-i-choose

# One group per product: [ProductLanding_<its ProductList path, "_" for "/">]
# Links[]=<kind>;<address>: the hero's buttons, in this order. Kinds: install, upgrade, compare, source (GitHub),
#   package (Packagist), website. An address with :// is outside this site, any other a path of it (help center pages
#   included). Every fact behind them was read from the product's own repository (composer.json, README) and the help
#   center's "Distributions of Exponential" on 2026-11-04.
# Related[]=<path below the site's root>: sections elsewhere on the site that belong to the product (its spaces of the
#   former documentation center)
# ShowBody=enabled|disabled: whether the Modern landing shows the container's body (disabled where the body is the
#   static page the container came from, which Classic shows)
[ProductLanding_exponential]
Links[]
Links[]=install;exphelp/viewer/INSTALL.md
Links[]=upgrade;exponential/upgrading
Links[]=source;https://github.com/se7enxweb/exponential
Links[]=package;https://packagist.org/packages/se7enxweb/exponential
Links[]=website;https://exponential.earth
Related[]
ShowBody=enabled

[ProductLanding_platform]
Links[]
Links[]=compare;exphelp/viewer/DISTRIBUTIONS.md#2-all-distributions-at-a-glance
Links[]=upgrade;exphelp/viewer/DISTRIBUTIONS.md#10-moving-between-distributions
Links[]=source;https://github.com/se7enxweb
Links[]=website;https://platform.exponential.earth
Related[]
ShowBody=enabled

[ProductLanding_platform_legacy]
Links[]
Links[]=install;exphelp/viewer/DISTRIBUTIONS.md#4-exponential-platform-legacy
Links[]=upgrade;exphelp/viewer/DISTRIBUTIONS.md#10-moving-between-distributions
Links[]=source;https://github.com/se7enxweb/exponential-platform-legacy
Links[]=package;https://packagist.org/packages/se7enxweb/exponential-platform-legacy
Links[]=website;https://platform.exponential.earth
Related[]
Related[]=platform/confluence/ezp
Related[]=platform/confluence/ezp51
ShowBody=enabled

[ProductLanding_platform_nexus]
Links[]
Links[]=install;exphelp/viewer/DISTRIBUTIONS.md#5-exponential-platform-nexus
Links[]=upgrade;exphelp/viewer/DISTRIBUTIONS.md#10-moving-between-distributions
Links[]=source;https://github.com/se7enxweb/exponential-platform-nexus
Links[]=package;https://packagist.org/packages/se7enxweb/exponential-platform-nexus
Links[]=website;https://platform.exponential.earth
Related[]
ShowBody=enabled

[ProductLanding_platform_dxp]
Links[]
Links[]=install;exphelp/viewer/DISTRIBUTIONS.md#6-exponential-platform-dxp
Links[]=upgrade;exphelp/viewer/DISTRIBUTIONS.md#10-moving-between-distributions
Links[]=source;https://github.com/se7enxweb/exponential-platform-dxp-skeleton
Links[]=package;https://packagist.org/packages/se7enxweb/exponential-platform-dxp-skeleton
Links[]=website;https://platform.exponential.earth
Related[]
Related[]=platform/confluence/developer
Related[]=platform/confluence/techdoc
Related[]=platform/confluence/userguide
Related[]=platform/confluence/user
ShowBody=enabled

[ProductLanding_basic]
Links[]
Links[]=install;https://github.com/se7enxweb/exponentialbasic#installation-via-composer--packagist
Links[]=compare;exphelp/viewer/DISTRIBUTIONS.md#exponential-basic
Links[]=source;https://github.com/se7enxweb/exponentialbasic
Links[]=package;https://packagist.org/packages/se7enxweb/exponentialbasic
Links[]=website;https://basic.exponential.earth
Related[]
ShowBody=enabled

# "Choosing a product" on the front page (exp_doc/landing_choose.tpl): right before the products in Modern, and in
# Classic, which has no products list, at the same place (before "Start where you are"). The products come in the
# order of [ModernSettings] ProductList[], with its names and paths; a product shows when it has a [ChooseProduct_<its
# path, "_" for "/">] group. The texts are English settings that editors can correct without a code change; the
# template runs every one of them through the translation (context design/exp_doc), so a changed text shows in English
# until its catalogue entry is changed too. Every fact was read from the product's own repository (composer.json,
# README) and the help center's "Distributions of Exponential" (DISTRIBUTIONS.md) on 2026-11-05; never add a feature
# that those do not state.
[ChooseSettings]
# enabled or disabled
Enabled=enabled
# The recommended product (its ProductList path): its card is marked, and the recommendation's buttons go to the
# install link of its [ProductLanding_<path>] Links[] and to its landing page
Recommended=exponential
# "How to choose": <ProductList path of the product>;<the need it answers>, in this order
Needs[]
Needs[]=exponential;You want the most complete CMS with the best editor experience: many sites and languages, a shop, workflows, Exponential Layouts and a built-in help center
Needs[]=platform/legacy;You build on Symfony and need the Exponential 6 kernel and its administration inside
Needs[]=platform/nexus;You want a finished Symfony website with Exponential Platform Layouts and demo content
Needs[]=platform/dxp;You want a Symfony-only stack, without the Exponential 6 kernel
Needs[]=basic;You want a very small site for learning or personal use
# The page of every choice (below the site's root; [PageDisplaySettings] draws the whole box on it): the front page
# links to it when it shows fewer products than there are
ChoosePath=choose
# The products "Choosing a product" shows on the front page (both designs; their ProductList paths, in ProductList
# order) with their lines of "How to choose"; the others are on the page of every choice (ChoosePath), which the box
# links to. Empty: every product.
FrontProducts[]
FrontProducts[]=exponential
FrontProducts[]=platform/dxp

# The pages that draw one of the front page's lists in full, by the remote id of their object:
# Display[<remote id>]=<list>. products: every product of [ModernSettings] ProductList[] (exp_doc/landing_products.tpl);
# choose: "Choosing a product" with every product (exp_doc/landing_choose.tpl). Both designs draw the page's own title
# and text first, then the list. The pages are content of their own (not imported), so editors change their texts.
[PageDisplaySettings]
Display[]
Display[exp-doc-page-products]=products
Display[exp-doc-page-choose]=choose

# One group per product, every key one short text: What (what it is), BestFor, Languages (how many content languages; not shown when missing), Stack
# (kernel and framework), Admin
# (editing and administration), Features (the key features), PHP (the PHP versions it supports), Learning (what there
# is to learn)
[ChooseProduct_exponential]
What=The complete content management system and application framework, maintained by 7x, and the line this help center documents
BestFor=Structured content, several sites or several languages from one installation; agencies, hosting providers and developers who build without Symfony
Languages=No fixed maximum in 6.0.15 (main branch): 62 of them can be the main language of content, every further one is a language for translations, switched on once with ./console exp:language:extra. 6.0.14 and older: at most 62
Stack=The Exponential 6 kernel in plain PHP, no Symfony; SQLite, MySQL, MariaDB, PostgreSQL, MongoDB or Oracle
Admin=The admin4 administration and the editor siteaccess, in more than 150 languages, with the help center built in
Features=Customizable content model, versions and translations, roles and policies, multisite, a shop, workflows, REST and GraphQL, Exponential Layouts, Exponential Velocity
PHP=8.0 to 8.6 (7.4 usable without support); newest release 6.0.14
Learning=One stack: PHP and Exponential's templates; installs with two commands on SQLite

[ChooseProduct_platform]
What=The Symfony based family of Exponential: Legacy, Nexus and DXP, the free continuation of eZ Platform and Ibexa Open Source, with a release line for every platform generation from v2 to v6
BestFor=Teams that build on Symfony
Languages=At most 62 today, on all lines
Stack=Symfony 3.4, 5.4, 7.4 LTS or 8 by generation (7x Synergy); the Exponential 6 kernel in Legacy and Nexus through the legacy bridge
Admin=The platform's Symfony administration; Legacy and Nexus add the Exponential administration
Features=By distribution: Exponential Platform Layouts in Nexus and in Legacy 4.6, 5.0 and 6.0; the Multi-Kernel Bridge for other applications next to the platform
PHP=By distribution and line, 7.3 to 8.7 (see each one)
Learning=Symfony, plus Exponential 6 where it is included

[ChooseProduct_platform_legacy]
What=A Symfony platform with a full Exponential 6 inside: two kernels share one database
BestFor=Existing Exponential sites that want Symfony next to them, and teams that need both stacks at once
Languages=At most 62 today, on all lines
Stack=Five lines, one per platform generation: 2.5 (Symfony 3.4), 3.3 and 4.6 (Symfony 5.4), 5.0 (Symfony 7.4 LTS) and 6.0 (Symfony 8), each with the Exponential 6 kernel through the legacy bridge
Admin=The Exponential administration next to the platform's Symfony administration
Features=The Exponential 6 kernel next to the Symfony platform; Exponential Platform Layouts on the 4.6, 5.0 and 6.0 lines
PHP=By line: 7.1.3 or later on 2.5, 8.0 or later on 3.3, 7.4 to 8.6 on 4.6, 8.3 or later on 5.0, 8.4 or later on 6.0
Learning=Two stacks: Symfony and Exponential 6

[ChooseProduct_platform_nexus]
What=A finished website project: the Symfony platform with the media site, its designs and demo content, and Exponential 6 next to it on every line
BestFor=Agencies and teams that want a complete website with demo content and a page builder in minutes
Languages=At most 62 today, on all lines
Stack=Five lines: 1.0.0.x (Symfony 3.4), 1.1.0.x and 1.2.0.x (Symfony 5.4), 1.3.0.x (Symfony 7.4 LTS) and Nexus 6 (Symfony 8); the Exponential 6 kernel through the legacy bridge on every line
Admin=The platform's Symfony administration, the Exponential administration and the Exponential Platform Layouts page builder
Features=Exponential Platform Layouts, Tags, the site API and the media site's demo content on SQLite, MariaDB, MySQL or PostgreSQL
PHP=By line, 8.0 or later; 8.4 or later on 1.3.0.x and Nexus 6
Learning=Symfony and Exponential 6; always install with a version

[ChooseProduct_platform_dxp]
What=A Symfony-only digital experience platform, the free continuation of eZ Platform and Ibexa Open Source, on 7x packages from 2.5 to DXP v3.0
BestFor=New Symfony projects, and teams leaving eZ Platform or Ibexa Open Source for current PHP
Languages=At most 62 today, on all lines
Stack=DXP v3.0 (Platform 6, Symfony 8), DXP 5.x (Platform v5, Symfony 7.4 LTS), 4.6, 3.3 and 2.5; the Exponential 6 kernel only on the Legacy Bridge lines
Admin=The platform's admin UI
Features=REST, GraphQL, the HTTP cache, Solr and core search
PHP=8.4 to 8.7 on DXP v3.0, 8.3 to 8.7 on 5.x, 7.4 to 8.7 on 4.6
Learning=Symfony only

[ChooseProduct_basic]
What=The small CMS of the 2.x line, a code base of its own and not a version of Exponential 6
BestFor=Education, personal use and very small sites
Stack=Exponential Basic in PHP, no Symfony; MySQL, PostgreSQL, SQLite or Informix
Admin=A user website and an admin website of its own
Features=A simple personal home page CMS, extendable through settings
PHP=7.4 to 8.6; newest release 2.4.0.11
Learning=Small and easy to understand

# "Release lines and documentation" (exp_doc/release_lines.tpl): one table per product with every stable release line
# from v2 to v6 (the platform generation), its newest release, PHP, framework, status and the documentation entry
# points of that line. Drawn on the page of every product, the page of every choice and each product's landing page
# (the family's page shows its members' lines), so all of them show the same facts. Every version was read from the
# repositories' tags and GitHub releases, every PHP range from composer.json at that tag (and the help center's DXP
# lines page, DISTRIBUTIONS.md, for the tested ranges) on 2026-12-26; every link answered 200. Update the versions
# here when a line releases; never add a line or a fact those sources do not state.
[ReleaseLineSettings]
# enabled or disabled
Enabled=enabled
# The products, their ProductList paths, in this order; each has a [ReleaseLines_<path, "_" for "/">] group
Products[]
Products[]=exponential
Products[]=platform/legacy
Products[]=platform/nexus
Products[]=platform/dxp
Products[]=basic
# A family's landing page shows the lines of its members: Members[<path>]=<path>;<path>...
Members[]
Members[platform]=platform/legacy;platform/nexus;platform/dxp
# The date the versions were checked (shown under the heading)
Checked=December 26, 2026

# Lines[]=<generation>;<release line>;<newest release>;<PHP>;<framework>;<status>;<label>><address>|<label>><address>...
# status: current, maintained (both Supported) or manuals (the manuals of a line before 6.0)
[ReleaseLines_exponential]
Text=Exponential 6.0 is the release line; the manuals of the earlier lines stay online next to it. se7enxweb/exponential on Packagist.
Lines[]
Lines[]=v6;6.0;6.0.14 (6.0.15 in development);8.0 to 8.6 (7.4 usable without support);none, plain PHP;current;Technical manual 6.x>exponential/6/technical-manual|Reference 6.x>exponential/6/technical-manual/reference|User manual 6.x>exponential/6/user-manual|Headless and REST API>exphelp/viewer/bc/6.0/headless-api.md|Installing 6.0>exphelp/viewer/INSTALL.md|Updating 6.0>exphelp/viewer/UPDATE.md
Lines[]=v5;5.x;upgrades to 6.0;see the 5.x manual;none, plain PHP;manuals;Technical manual 5.x>exponential/5/technical-manual|Reference 5.x>exponential/5/technical-manual/reference|User manual 5.x>exponential/5/user-manual|Upgrading>exponential/upgrading
Lines[]=v4;4.x (4.3 to 4.7);upgrades to 6.0;see the 4.x manual;none, plain PHP;manuals;Technical manual 4.x>exponential/4/technical-manual|Reference 4.x>exponential/4/technical-manual/reference|User manual 4.x>exponential/4/user-manual|Upgrading>exponential/upgrading
Lines[]=v3;3.x (3.6 to 3.10);upgrades to 6.0;see the 3.x manual;none, plain PHP;manuals;Technical manual 3.10>exponential/3.10/technical-manual|Reference 3.10>exponential/3.10/technical-manual/reference|User manual 3.10>exponential/3.10/user-manual|Upgrading>exponential/upgrading

[ReleaseLines_platform_legacy]
Text=One line per platform generation, each with its own branch and tags; the Exponential 6 kernel runs inside every line through the legacy bridge. se7enxweb/exponential-platform-legacy on Packagist.
Lines[]
Lines[]=v6;6.0 (branch 6.x);v6.0.0.0;8.4 or later, tested 8.4 to 8.6;Symfony 8 (7x Synergy 8.2);current;Platform Legacy 6>exphelp/viewer/help/dxp-developers/platform-legacy-6.md|DXP v3.0 with Legacy Bridge>exphelp/viewer/help/dxp-developers/dxp-lines-on-7x-packages.md#the-legacy-bridge-lines|Legacy bridge>exphelp/viewer/features/6.0/legacy-bridge.md|Exponential 6 reference>exponential/6/technical-manual/reference
Lines[]=v5;5.0 (branch 5.x);v5.0.3.12;8.3 or later, tested 8.3 to 8.6;Symfony 7.4 LTS;maintained;DXP 5.x>exphelp/viewer/help/dxp-developers/dxp-lines-on-7x-packages.md#dxp-5x|REST API>exphelp/viewer/help/dxp-developers/the-rest-api.md|Legacy bridge>exphelp/viewer/features/6.0/legacy-bridge.md|Exponential 6 reference>exponential/6/technical-manual/reference
Lines[]=v4;4.6 (branch 4.6.x);v4.6.23.16;7.4 to 8.6, supported from 8.0;Symfony 5.4 (7x Synergy);maintained;DXP 4.6>exphelp/viewer/help/dxp-developers/dxp-lines-on-7x-packages.md#dxp-46|REST API>exphelp/viewer/help/dxp-developers/the-rest-api.md|Legacy bridge>exphelp/viewer/features/6.0/legacy-bridge.md|Exponential 6 reference>exponential/6/technical-manual/reference
Lines[]=v3;3.3 (branch 3.x);v3.3.44.22;8.0 or later, tested 8.0 to 8.5;Symfony 5.4 (7x Synergy);maintained;DXP 3.3>exphelp/viewer/help/dxp-developers/dxp-lines-on-7x-packages.md#dxp-33|eZ Platform developer documentation>platform/confluence/developer|Exponential 6 reference>exponential/6/technical-manual/reference
Lines[]=v2;2.5 (branch master);v2.5.0.15;7.1.3 or later and 8.x, tested 8.1 to 8.6;Symfony 3.4 LTS (7x Synergy);maintained;DXP 2.5>exphelp/viewer/help/dxp-developers/dxp-lines-on-7x-packages.md#dxp-25|Exponential 5.x developer documentation>platform/confluence/ezp|eZ Platform developer documentation>platform/confluence/developer|Exponential 6 reference>exponential/6/technical-manual/reference

[ReleaseLines_platform_nexus]
Text=One line per platform generation; install with a version (for example se7enxweb/exponential-platform-nexus:1.3.0.16). The default branch master carries the v2.5.0.x tags of the 2.5 generation (newest v2.5.0.14).
Lines[]
Lines[]=v6;6.0.0.x (Nexus 6);v6.0.0.1;8.4 or later, tested 8.4 to 8.6;Symfony 8 (7x Synergy 8.2);current;Nexus 6>exphelp/viewer/help/dxp-developers/nexus-6.md|Every Nexus line>exphelp/viewer/help/dxp-developers/nexus-6.md#every-nexus-line|DXP v3.0: start here>exphelp/viewer/help/dxp-developers/dxp-v3/README.md|Exponential 6 reference>exponential/6/technical-manual/reference
Lines[]=v5;1.3.0.x;1.3.0.16;8.4 or later, tested 8.4 to 8.6;Symfony 7.4 LTS (7x Synergy);current;Nexus with both kernels>exphelp/viewer/help/dxp-developers/nexus-dual-kernel/README.md|Nexus starter>exphelp/viewer/features/6.0/platform-nexus-starter.md|DXP 5.x>exphelp/viewer/help/dxp-developers/dxp-lines-on-7x-packages.md#dxp-5x|Exponential 6 reference>exponential/6/technical-manual/reference
Lines[]=v4;1.2.0.x;v1.2.0.11;8.2 or later, tested 8.2 to 8.6;Symfony 5.4 (7x Synergy);maintained;Every Nexus line>exphelp/viewer/help/dxp-developers/nexus-6.md#every-nexus-line|DXP 4.6>exphelp/viewer/help/dxp-developers/dxp-lines-on-7x-packages.md#dxp-46|Exponential 6 reference>exponential/6/technical-manual/reference
Lines[]=v3;1.1.0.x;v1.1.0.17;8.0 or later, tested 8.0 to 8.6;Symfony 5.4 (7x Synergy);maintained;Every Nexus line>exphelp/viewer/help/dxp-developers/nexus-6.md#every-nexus-line|DXP 3.3>exphelp/viewer/help/dxp-developers/dxp-lines-on-7x-packages.md#dxp-33|Exponential 6 reference>exponential/6/technical-manual/reference
Lines[]=v2;1.0.0.x;1.0.0.18;8.0 or later, tested 8.1 to 8.6;Symfony 3.4 LTS (7x Synergy);maintained;Every Nexus line>exphelp/viewer/help/dxp-developers/nexus-6.md#every-nexus-line|DXP 2.5>exphelp/viewer/help/dxp-developers/dxp-lines-on-7x-packages.md#dxp-25|eZ Platform developer documentation>platform/confluence/developer|Exponential 6 reference>exponential/6/technical-manual/reference

[ReleaseLines_platform_dxp]
Text=The metapackage se7enxweb/exponential-platform-dxp and its project skeletons, Symfony only; the Legacy Bridge lines (v1.2.0.0, v1.4.0.0, v1.5.0.0) are the base of Exponential Platform Legacy.
Lines[]
Lines[]=v6;DXP v3.0 (Platform 6, branch 6.0);v6.0.0.2, skeleton v3.0.0.1;8.4 to 8.7, tested to 8.6;Symfony 8 (7x Synergy 8.2);current;DXP v3.0: start here>exphelp/viewer/help/dxp-developers/dxp-v3/README.md|Release notes DXP v3.0>exphelp/viewer/help/dxp-developers/dxp-v3/release-notes-dxp-v3-0.md|REST API>exphelp/viewer/help/dxp-developers/the-rest-api.md|GraphQL>exphelp/viewer/help/dxp-developers/graphql-and-graphiql.md
Lines[]=v5;DXP 5.x (Platform v5, branch 5.x);v0.0.0.8, skeleton v2.0.0.10;8.3 to 8.7;Symfony 7.4 LTS (7x Synergy);current;DXP 5.x>exphelp/viewer/help/dxp-developers/dxp-lines-on-7x-packages.md#dxp-5x|The DXP skeleton>exphelp/viewer/features/6.0/platform-dxp-skeleton.md|REST API>exphelp/viewer/help/dxp-developers/the-rest-api.md|GraphQL>exphelp/viewer/help/dxp-developers/graphql-and-graphiql.md
Lines[]=v4;4.6 (branch 4.6);v4.6.33.1, v4x skeleton v1.0.0.7;7.4 to 8.7, tested 7.4 to 8.6;Symfony 5.4 (7x Synergy);maintained;DXP 4.6>exphelp/viewer/help/dxp-developers/dxp-lines-on-7x-packages.md#dxp-46|The v4x skeleton>exphelp/viewer/help/dxp-developers/the-v4x-skeleton.md|REST API>exphelp/viewer/help/dxp-developers/the-rest-api.md
Lines[]=v3;3.3 (branch 3.3);v3.3.44.4;7.3 to 8.5;Symfony 5.4 (7x Synergy);maintained;DXP 3.3>exphelp/viewer/help/dxp-developers/dxp-lines-on-7x-packages.md#dxp-33|eZ Platform developer documentation>platform/confluence/developer|Technical documentation>platform/confluence/techdoc
Lines[]=v3;3.2 (Exponential Platform, branch 3.2);v3.2.13;7.4 or 8.x;Symfony 5;maintained;Exponential Platform 3.2>exphelp/viewer/DISTRIBUTIONS.md#exponential-platform-329|eZ Platform developer documentation>platform/confluence/developer
Lines[]=v2;2.5 (branch 2.5);v2.5.32.3;7.4 to 8.5;Symfony 3.4 LTS (7x Synergy);maintained;DXP 2.5>exphelp/viewer/help/dxp-developers/dxp-lines-on-7x-packages.md#dxp-25|eZ Platform developer documentation>platform/confluence/developer|Technical documentation>platform/confluence/techdoc

[ReleaseLines_basic]
Text=A code base of its own with its own website, basic.exponential.earth. se7enxweb/exponentialbasic on Packagist.
Lines[]
Lines[]=v2;2.4.0.x;v2.4.0.11;7.4 to 8.6 (composer.json 7.4 or later);none, plain PHP;current;Exponential Basic>exphelp/viewer/DISTRIBUTIONS.md#exponential-basic|Website and documentation>https://basic.exponential.earth|README and installation>https://github.com/se7enxweb/exponentialbasic#installation-via-composer--packagist

# "Community and partner distributions" (exp_doc/landing_partners.tpl) on the page of every product and, with the
# "How to choose" lines below, on the page of every choice ([PageDisplaySettings]); never on the front page. They are
# distributions built on the kernels of the products above, so the counts of the products ("six products") leave them
# out. One group per distribution, [PartnerProduct_<key>], shown in the order of Products[]: Name (never translated),
# Status (a status of [ModernSettings] SupportedStatuses[] gets the Supported badge), Text (the short text), the facts
# of [ChooseProduct_*] (What, BestFor, Stack, Admin, Features, PHP, Learning) and Links[]=<kind>;<address> as in
# [ProductLanding_*] (also: starter, demo; an address beginning with # is a card on the same page, the starter's card in
# "Starter distributions"); the name links to the first link. Every text goes through the translation
# (design/exp_doc). Every fact was read from the distribution's own repositories (README, composer.json, package.xml)
# and the help center's page of cjw_multisite on 2026-11-05; never add one they do not state.
[PartnerSettings]
Products[]
Products[]=cjw_nexus
Products[]=cjw_starter
# "How to choose" on the page of every choice: <key>;<the need it answers>, in this order
Needs[]
Needs[]=cjw_nexus;You want a ready-made Symfony site with the CJW JAC example content on the eZ Platform 2.5 APIs
Needs[]=cjw_starter;You want the CJW design and starter content in German and English on the Exponential 6 kernel

# se7enxweb/cjw-exponential-platform-nexus (1.0.0.19, 2026-12-21), its ready-to-run starter se7enxweb/cjw-exponential-platform-nexus-starter
# and the example data se7enxweb/cjw-exponential-media-site-data
[PartnerProduct_cjw_nexus]
Name=CJW Exponential Platform Nexus
Status=current
Text=The CJW distribution of Exponential Platform Nexus: Platform Legacy with the Netgen media site, Exponential Platform Layouts and Tags on the eZ Platform 2.5 kernel APIs, with the CJW JAC example site and the Composer vendor files included.
What=Exponential Platform Nexus with the CJW JAC example site: a Symfony platform on the eZ Platform 2.5 APIs with Exponential 6 inside
BestFor=Symfony based Exponential Platform (Legacy) web applications that start from a complete example site
Stack=Symfony 3.4 with ezpublish-kernel 7.5 (the eZ Platform 2.5 API) and the Exponential 6 legacy kernel (6.0.12 or later) through the legacy bridge; MySQL, SQLite, PostgreSQL or Oracle
Admin=The platform's admin UI, the Netgen AdminUI bundle and the Exponential 6 administration
Features=Netgen media site, Exponential Platform Layouts, Tags, the Netgen site API, GraphQL, the HTTP cache, Solr search, RichText and XmlText fields; a ready-to-run starter tuned for SQLite
PHP=8.0 to 8.6 (composer.json from 7.1.3)
Learning=Two kernels: Symfony and Twig, and Exponential's templates for the legacy side
Links[]
Links[]=install;https://github.com/se7enxweb/cjw-exponential-platform-nexus/blob/master/doc/INSTALL.md
Links[]=starter;#exp-doc-starter-cjw_nexus_starter
Links[]=source;https://github.com/se7enxweb/cjw-exponential-platform-nexus
Links[]=website;https://platform.exponential.earth

# CJW Multisite: the site package cjw_multisite (se7enxweb/cjw_multisite-ezpackage) of Exponential 6.0.15 with the design
# starter of the extension se7enxweb/cjw_themes_jumper; the help center's page help/site-packages/cjw-multisite
[PartnerProduct_cjw_starter]
Name=CJW Exponential Starter
Status=current
Text=CJW Multisite, the CJW starter site package of Exponential 6.0.15: an English and a German site in the design of CJW Themes Jumper, with the starter content, its layouts and the administration.
What=The CJW starter site on the Exponential 6 kernel: the site package cjw_multisite with the design starter of the cjw_themes_jumper extension, the look of the Nexus v2 CJW starter site in Exponential templates
BestFor=A ready German and English site with the CJW design on Exponential 6, installed from the setup wizard or one console command
Stack=The Exponential 6 kernel (6.0.15) in plain PHP, no Symfony; the Layouts engine explayouts and ezjscore
Admin=The Exponential 6 administration: the admin and editor siteaccesses
Features=Starter content in German and English with its layouts, paged list and grid blocks, Leaflet maps through a cached tile proxy, feedback forms with a honeypot field, the cjw image aliases
PHP=8.0 or later (the imagick extension for the image aliases)
Learning=One stack: PHP and Exponential's templates; installs with ./console exp:install --package=cjw_multisite
Links[]
Links[]=install;exphelp/viewer/help/site-packages/cjw-multisite/README.md
Links[]=demo;https://site.cjw.demo.exponential.earth
Links[]=source;https://github.com/se7enxweb/cjw_multisite-ezpackage

# "Starter distributions" (exp_doc/landing_starters.tpl): ready-to-run installations, one GitHub repository each, on the
# page of every product after the products and on the page of every choice after "Choosing a product" (with the "How to
# choose" lines below); never on the front page. One group per starter, [Starter_<key>], shown in the order of
# Starters[]: Name (never translated), Version (the newest release tag; empty: none), Kind (distribution: a ready-to-run
# installation of a product; template: a template repository, not a product), Product (the ProductList path of the
# product it starts: its card on the page of every product gets a "Starter:" line for every distribution of Kind
# distribution, and its name links to the product), Partner (a [PartnerSettings] Products[] key: the starter is the
# ready-to-run copy of that partner distribution, whose card links back here), Text (the short text), the facts What,
# Starts, BestFor, Stack, PHP, Run and Learning, Commands[] (shown as code, never translated) and Links[]=<kind>;<address>
# as in [ProductLanding_*] (also: product, guide). Every text goes through the translation (design/exp_doc). Every fact
# was read from the starter's own repository (README, composer.json, .env, the files of its newest tag) and the help
# center (DISTRIBUTIONS.md, features/6.0/platform-nexus-starter.md, guides/host-static-sites-on-github-pages.md) on
# 2026-11-05; never add one they do not state. The CJW Nexus starter shows here, not twice: the partner card of CJW
# Exponential Platform Nexus links its "Ready-to-run starter" button to this card.
[StarterSettings]
Starters[]
Starters[]=exponential_starter
Starters[]=platform_legacy_starter
Starters[]=platform_nexus_starter
Starters[]=cjw_nexus_starter
Starters[]=platform_dxp_starter
Starters[]=static_site_starter
# The starter of the recommendation of "Choosing a product" ([ChooseSettings] Recommended), also on the front page:
# "Fastest way to try it:", its name linked to its first link, then RecommendedText; empty: no line
Recommended=exponential_starter
RecommendedText=Exponential 6 ready to run on SQLite, with the Composer vendor directory included: clone it and serve it.
# "How to choose" on the page of every choice: <key>;<the need it answers>, in this order
Needs[]
Needs[]=exponential_starter;You want to try Exponential 6 in minutes on SQLite, with nothing to install but PHP
Needs[]=platform_legacy_starter;You want Symfony 7.4 with Exponential 6 inside, the Composer vendor directory already in place
Needs[]=platform_nexus_starter;You want the finished Nexus v5 site with its SQLite database and vendor directory already in the repository
Needs[]=cjw_nexus_starter;You want the CJW example site of Nexus (Symfony 3.4 with Exponential 6) ready to run on SQLite
Needs[]=platform_dxp_starter;You want the Symfony-only Platform v5 with its SQLite database and vendor directory already in the repository
Needs[]=static_site_starter;You want a free static copy of your Exponential site on GitHub Pages, built by GitHub Actions

# se7enxweb/exponential-starter, tag 1.0.0.7 (2026-11-04): lib/version.php 6.0.13, var/storage/sqlite3/starter.db, vendor/
[Starter_exponential_starter]
Name=Exponential Starter Distribution (ESD)
Version=1.0.0.7
Kind=distribution
Product=exponential
Text=Exponential 6 as a ready-to-run installation: the whole kernel with the Composer vendor directory and a small SQLite database already in the repository.
What=A default installation of Exponential, preconfigured for immediate use without any configuration
Starts=Exponential 6.0.13, the kernel of release 1.0.0.7; the features new in 6.0.15, such as static publishing, are not in it yet
BestFor=Trying Exponential 6 in minutes, and starting a new site from a working installation
Stack=The Exponential 6 kernel in plain PHP, no Symfony; SQLite (var/storage/sqlite3/starter.db included); Composer vendor directory included
PHP=8.1 to 8.5
Run=Clone the repository and serve its folder with a web server (the README names the PHP built-in server, Apache and Nginx). The README gives the starting password of the admin account: change it at the first login
Commands[]
Commands[]=git clone https://github.com/se7enxweb/exponential-starter.git
Learning=One stack: PHP and Exponential's templates; nothing to set up before the first page
Links[]
Links[]=source;https://github.com/se7enxweb/exponential-starter
Links[]=product;exponential

# se7enxweb/exponential-platform-legacy-starter, tag 1.0.0.4 (2026-12-23): composer.json PHP >=8.3, exponential-platform-dxp ~1.4.0.0
# (DXP 5.x with Legacy Bridge), legacy-bridge ^5.0.15, Exponential Platform Layouts, .env DATABASE_URL sqlite, vendor/, no database file
[Starter_platform_legacy_starter]
Name=Exponential Platform Legacy Starter Distribution (EPLSD)
Version=1.0.0.4
Kind=distribution
Product=platform/legacy
Text=Exponential Platform Legacy v5 with the Composer vendor directory in the repository and SQLite set up in .env: Symfony 7.4 LTS with a full Exponential 6 inside.
What=The Platform v5 project skeleton of Exponential Platform Legacy, with the legacy bridge enabled by default
Starts=Exponential Platform Legacy, the Platform v5 (5.0) line: the Platform v5 kernel and the Exponential 6 kernel side by side
BestFor=Teams that want Symfony 7.4 and the Exponential 6 administration, templates and extensions in one project
Stack=Symfony 7.4 LTS with the legacy bridge and Exponential Platform Layouts; SQLite by default, MySQL, MariaDB or PostgreSQL by DATABASE_URL; Composer vendor directory included
PHP=8.3 or later
Run=Clone the repository: the vendor directory is in it, so the README's Composer step is done. For SQLite set MESSENGER_TRANSPORT_DSN=sync:// in .env.local (README step 2); the install command creates the database; the README lists the steps for the assets and the REST key before the start
Commands[]
Commands[]=git clone https://github.com/se7enxweb/exponential-platform-legacy-starter.git
Commands[]=cd exponential-platform-legacy-starter
Commands[]=php bin/console exponential:install --no-interaction exponential-oss
Commands[]=symfony server:start
Learning=Two stacks: Symfony and Exponential 6
Links[]
Links[]=source;https://github.com/se7enxweb/exponential-platform-legacy-starter
Links[]=product;platform/legacy

# se7enxweb/exponential-platform-nexus-starter, tag 1.0.0.6 (2026-12-23; 2.x: 2.0.0.1): PHP >=8.4, exponential-platform-dxp ~0.0.0.8, legacy-bridge ^5.0.15 and the
# Netgen media site packages, .env DATABASE_URL sqlite, var/data_dev.db, vendor/; help center features/6.0/platform-nexus-starter.md
[Starter_platform_nexus_starter]
Name=Exponential Platform Nexus Starter Distribution (EPNSD)
Version=1.0.0.6
Kind=distribution
Product=platform/nexus
Text=The Nexus site as a repository of its own, with the Composer vendor directory, both kernels and the SQLite demo database already included. Branch 1.x (releases 1.0.0.x) follows Nexus 1.3.0.x; branch 2.x (newest 2.0.0.1) follows Nexus 6 on DXP v3.0 and Symfony 8.
What=The Exponential Platform Nexus v5 site: the 7x fork of the Netgen media site blueprint on Platform v5
Starts=Exponential Platform Nexus 1.3.0.x (Platform v5) with the Exponential 6 kernel through Legacy Bridge 5; the 2.x branch starts Nexus 6
BestFor=A finished Symfony website with Exponential Platform Layouts and demo content, to try or to build on
Stack=Symfony 7.4 LTS with Exponential Platform Layouts, Tags, the site API and the Exponential 6 kernel; SQLite by default (var/data_dev.db included), MySQL, MariaDB or PostgreSQL by DATABASE_URL; Composer vendor directory included
PHP=8.4 or later (tested on 8.5)
Run=Clone the repository: the vendor directory and the SQLite database are in it, so the README's Composer and install steps are done. Build the assets with Node.js 22 and Yarn and create the REST key as the README's steps 6 to 12 say, then start the Symfony server
Commands[]
Commands[]=git clone https://github.com/se7enxweb/exponential-platform-nexus-starter.git
Commands[]=cd exponential-platform-nexus-starter
Commands[]=symfony server:start
Learning=Symfony and Twig, Node.js for the assets
Links[]
Links[]=source;https://github.com/se7enxweb/exponential-platform-nexus-starter
Links[]=guide;exphelp/viewer/features/6.0/platform-nexus-starter.md
Links[]=product;platform/nexus

# se7enxweb/cjw-exponential-platform-nexus-starter, tag 1.0.0.8 (2026-11-04): composer.json se7enxweb/cjw-exponential-platform-nexus,
# app/config/parameters.yml pdo_sqlite data_dev.db, var/data_dev.db and data_prod.db, ezpublish_legacy/, vendor/, web/ (doc/apache2
# vhost.template DocumentRoot web); help center DISTRIBUTIONS.md: "a ready-to-run copy tuned for SQLite. Install it with git clone."
[Starter_cjw_nexus_starter]
Name=CJW Exponential Platform Nexus Starter
Version=1.0.0.11
Kind=distribution
Product=platform/nexus
Partner=cjw_nexus
Text=Tuned for SQLite: the CJW example site with the Composer vendor directory and the SQLite databases in the repository, so it runs without Composer or an install step.
What=CJW Exponential Platform Nexus with its CJW example site, as a ready-to-run installation
Starts=Exponential Platform Nexus 1.0.0.x (the eZ Platform 2.5 generation) with the Exponential 6 kernel through the legacy bridge
BestFor=Trying the CJW example site, and Symfony based Exponential Platform (Legacy) applications that start from it
Stack=Symfony 3.4 with the Exponential 6 kernel; SQLite (var/data_dev.db and var/data_prod.db included); Composer vendor directory included
PHP=8.0 to 8.6 (composer.json from 7.1.3)
Run=Install it with git clone and point a web server at its web/ folder; the repository carries the Apache and Nginx configurations in doc/apache2 and doc/nginx
Commands[]
Commands[]=git clone https://github.com/se7enxweb/cjw-exponential-platform-nexus-starter.git
Learning=Two kernels: Symfony and Twig, and Exponential's templates for the legacy side
Links[]
Links[]=source;https://github.com/se7enxweb/cjw-exponential-platform-nexus-starter
Links[]=product;platform/nexus

# se7enxweb/exponential-platform-dxp-starter, tag 1.0.0.3 (2026-12-20; 2.x: 2.0.0.1, DXP ~6.0.0.1, PHP 8.4 to 8.7): composer.json se7enxweb/exponential-platform-dxp-skeleton,
# PHP >=8.3, .env DATABASE_URL sqlite, var/data_dev.db, vendor/
[Starter_platform_dxp_starter]
Name=Exponential Platform DXP Starter Distribution (EPDSD)
Version=1.0.0.3
Kind=distribution
Product=platform/dxp
Text=Exponential Platform DXP v5 as a ready-to-run repository: the skeleton with the Composer vendor directory and the SQLite database var/data_dev.db included. The 2.x line (newest 2.0.0.1) is the same for DXP v3.0 on Symfony 8 and PHP 8.4 to 8.7.
What=The Platform v5 skeleton of Exponential Platform DXP, with no legacy bridge and no Exponential 6 kernel
Starts=Exponential Platform DXP, Platform v5
BestFor=Trying the Symfony-only platform, and new Symfony projects
Stack=Symfony 7.4 LTS, Symfony only; SQLite by default (var/data_dev.db included), MySQL, MariaDB or PostgreSQL by DATABASE_URL; Composer vendor directory included
PHP=8.3 or later
Run=Clone the repository: the vendor directory and the SQLite database are in it, so the README's Composer and install steps are done. For SQLite set MESSENGER_TRANSPORT_DSN=sync:// in .env.local, build the assets with Node.js 20 and Yarn and create the REST key as the README's steps 5 to 8 say, then start the Symfony server
Commands[]
Commands[]=git clone https://github.com/se7enxweb/exponential-platform-dxp-starter.git
Commands[]=cd exponential-platform-dxp-starter
Commands[]=symfony server:start
Learning=Symfony only
Links[]
Links[]=source;https://github.com/se7enxweb/exponential-platform-dxp-starter
Links[]=product;platform/dxp

# se7enxweb/exponential-static-site-starter, a template repository without tags: its README and the help center's guide
# guides/host-static-sites-on-github-pages.md
[Starter_static_site_starter]
Name=Exponential static site starter
Version=
Kind=template
Product=exponential
Text=Not a product but a GitHub template repository for static publishing: it builds a static copy of an Exponential site with GitHub Actions and hosts it free on GitHub Pages.
What=A template that publishes plain HTML pages and files, with no PHP and no database on the public side, while editors keep working in Exponential
Starts=Exponential with static publishing, new in 6.0.15; until that release the workflow installs the main branch
BestFor=Site owners who want a free, fast, static public copy of an Exponential site
Stack=GitHub Actions and GitHub Pages; the build installs Exponential with Composer on SQLite and makes the copy with exp:static:build
PHP=8.3 in the workflow; 8.0 or later to build on your own computer
Run=Click Use this template, set Settings > Pages > Source to GitHub Actions, add your site (or leave data/ empty for the default site package) and push to main. On your own computer the README's two commands build the copy and serve it
Commands[]
Commands[]=bash scripts/build-static-site.sh
Commands[]=php -S 127.0.0.1:8090 -t build/site
Learning=GitHub Actions and Pages; the help center's guide walks through every step
Links[]
Links[]=source;https://github.com/se7enxweb/exponential-static-site-starter
Links[]=guide;exphelp/viewer/guides/host-static-sites-on-github-pages.md
Links[]=product;exponential

# Readers' comments on the pages (Modern: parts/doc_page_comments.tpl; the view doc/comment, classes/expdoccomment.php).
# A new comment is held and hidden by the kernel's review hold (settings/siteaccess/site/content.ini.append.php) until
# a moderator releases it in Dashboard > Recent content.
[CommentSettings]
# The class of the comments, and the page classes that take them
Class=comment
PageClasses[]
PageClasses[]=exp_doc_page
PageClasses[]=exp_doc_section
PageClasses[]=exp_doc_tutorial
PageClasses[]=exp_doc_faq
PageClasses[]=exp_doc_extension
# At most RateLimit comments from one address per RateWindow seconds
RateLimit=5
RateWindow=600
# The longest name, subject and message (characters)
NameLength=100
SubjectLength=150
MessageLength=5000
# The notice of a comment that waits: to Recipient (empty: [DocSettings] FeedbackRecipient, then site.ini
# [MailSettings] AdminEmail), from Sender
Recipient=
Sender=support@se7enx.com
# The notice's "Release or delete" button: the administration's Recent content, held items only, below this
# installation's address (an absolute https address here replaces it)
HeldPath=admin/moderation/recent/(held)/yes
# How deep the readers' replies are drawn (the historical comments are drawn to any depth)
MaxDepth=6
# From this level on, a phone keeps the indent of the level above and a historical reply says whom it answers
IndentDepth=4

*/ ?>
