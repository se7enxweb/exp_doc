{* The custom tag gallery (doc/customtags, modules/doc/customtags.php): the families with their counts, the search
   form (it posts, the view redirects to the list with the search as a view parameter), then the tags. A family or a
   search shows each tag's example rendered live; the full list names the tags only. Everything comes from the
   kernel's custom tag registry, so a new tag appears with the next update of the site.
   Variables: available, tags, rendered, count, total, families, family, family_label, search, offset, limit,
   page_uri, base_uri, roadmap_uri, view_parameters, assets. *}
{ezcss_require( array( 'components.css', 'exp-doc-customtags.css' ) )}
<article class="exp-doc-article exp-doc-tags">
    <header class="exp-doc-tags-head">
        <h1 class="exp-doc-title">{if $family_label}{$family_label|wash}{else}{'Custom tag gallery'|i18n( 'design/exp_doc/customtags' )}{/if}</h1>
        <p class="exp-doc-tags-lead">{'Every custom tag of the Exponential library, rendered live from its stored form, with its attributes and outputs. New tags appear here as soon as they are part of the kernel.'|i18n( 'design/exp_doc/customtags' )}</p>
        <p class="exp-doc-tags-links"><a class="a4-btn" href={$roadmap_uri|ezurl}>{'Roadmap'|i18n( 'design/exp_doc/customtags' )}</a></p>
    </header>
{if $available|not}
    <p class="a4-card exp-doc-tags-empty">{'The custom tag library is in development. This site shows it as soon as its kernel has it.'|i18n( 'design/exp_doc/customtags' )}</p>
{else}
    <nav class="exp-doc-tags-families" aria-label="{'Families'|i18n( 'design/exp_doc/customtags' )|wash}">
        <ul class="a4-plain exp-doc-tags-family-list">
            <li><a class="a4-btn{if eq( $family, '' )} a4-btn-primary{/if}" href={$base_uri|ezurl}{if eq( $family, '' )} aria-current="page"{/if}>{'All'|i18n( 'design/exp_doc/customtags' )} <span class="exp-doc-tags-count">{$total}</span></a></li>
        {foreach $families as $doc_family}
            <li><a class="a4-btn{if eq( $family, $doc_family.key )} a4-btn-primary{/if}" href={concat( $base_uri, '/(family)/', $doc_family.key )|ezurl}{if eq( $family, $doc_family.key )} aria-current="page"{/if}>{$doc_family.label|wash} <span class="exp-doc-tags-count">{$doc_family.count}</span></a></li>
        {/foreach}
        </ul>
    </nav>

    <form class="a4-filterbar exp-doc-tags-search" method="post" action={'doc/customtags'|ezurl} role="search">
        <input type="hidden" name="Family" value="{$family|wash}" />
        <div class="a4-field">
            <label for="exp-doc-tags-search">{'Search the tags'|i18n( 'design/exp_doc/customtags' )}</label>
            <input type="search" id="exp-doc-tags-search" name="SearchText" value="{$search|wash}" maxlength="80" />
        </div>
        <div class="exp-doc-tags-actions">
            <button type="submit" class="a4-btn a4-btn-primary" name="SearchButton">{'Search'|i18n( 'design/exp_doc/customtags' )}</button>
            {if $search}<a class="a4-btn" href={cond( $family, concat( $base_uri, '/(family)/', $family ), $base_uri )|ezurl}>{'Clear the search'|i18n( 'design/exp_doc/customtags' )}</a>{/if}
        </div>
        <p class="a4-filter-count" role="status">{'%count tags'|i18n( 'design/exp_doc/customtags', '', hash( '%count', $count ) )}</p>
    </form>

    {if $tags|count}
    <ol class="a4-plain exp-doc-tags-list{if $rendered} exp-doc-tags-list--rendered{/if}">
    {foreach $tags as $doc_tag}
        {include uri='design:doc/customtag_card.tpl' tag=$doc_tag base_uri=$base_uri}
    {/foreach}
    </ol>
    {include uri='design:navigator/google.tpl' page_uri=$page_uri item_count=$count view_parameters=$view_parameters item_limit=$limit}
    {else}
    <p class="a4-card exp-doc-tags-empty">{'No tag matches the search.'|i18n( 'design/exp_doc/customtags' )}</p>
    {/if}
{/if}
</article>
{$assets}
