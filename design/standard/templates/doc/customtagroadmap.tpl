{* The custom tag roadmap (doc/customtagroadmap, modules/doc/customtagroadmap.php): the counts by status, the filter
   form (it posts, the view redirects to the list with the filters as view parameters), then the planned tags with
   their status, worked out against the kernel's custom tag registry. An available tag links to its gallery page.
   Variables: tags, count, counts, families, family, status, generated, next_release, offset, limit, page_uri, base_uri,
   gallery_uri, view_parameters. *}
{ezcss_require( array( 'exp-doc-customtags.css' ) )}
{def $doc_statuses = hash( 'available', 'Available'|i18n( 'design/exp_doc/customtags' ),
                           'next', 'Coming in %version'|i18n( 'design/exp_doc/customtags', '', hash( '%version', $next_release ) ),
                           'planned', 'Planned'|i18n( 'design/exp_doc/customtags' ) )}
<article class="exp-doc-article exp-doc-tags exp-doc-tags-roadmap">
    <header class="exp-doc-tags-head">
        <h1 class="exp-doc-title">{'Custom tag roadmap'|i18n( 'design/exp_doc/customtags' )}</h1>
        <p class="exp-doc-tags-lead">{'The custom tags planned for the Exponential library: one tag for each purpose, drawn from a survey of other systems, schema.org and industry kits. A tag shows as available as soon as it is part of the kernel.'|i18n( 'design/exp_doc/customtags' )}</p>
        <p class="exp-doc-tags-links"><a class="a4-btn" href={$gallery_uri|ezurl}>{'Custom tag gallery'|i18n( 'design/exp_doc/customtags' )}</a></p>
    </header>

    <ul class="a4-plain exp-doc-tags-counts">
        <li class="a4-card"><strong>{$counts.available}</strong> {$doc_statuses.available|wash}</li>
        <li class="a4-card"><strong>{$counts.next}</strong> {$doc_statuses.next|wash}</li>
        <li class="a4-card"><strong>{$counts.planned}</strong> {$doc_statuses.planned|wash}</li>
    </ul>

    <form class="a4-filterbar exp-doc-tags-search" method="post" action={'doc/customtagroadmap'|ezurl}>
        <div class="a4-field">
            <label for="exp-doc-roadmap-family">{'Family'|i18n( 'design/exp_doc/customtags' )}</label>
            <select id="exp-doc-roadmap-family" name="Family">
                <option value="">{'All families'|i18n( 'design/exp_doc/customtags' )}</option>
            {foreach $families as $doc_key => $doc_label}
                <option value="{$doc_key|wash}"{if eq( $family, $doc_key )} selected{/if}>{$doc_label|wash}</option>
            {/foreach}
            </select>
        </div>
        <div class="a4-field">
            <label for="exp-doc-roadmap-status">{'Status'|i18n( 'design/exp_doc/customtags' )}</label>
            <select id="exp-doc-roadmap-status" name="Status">
                <option value="">{'Any status'|i18n( 'design/exp_doc/customtags' )}</option>
            {foreach $doc_statuses as $doc_key => $doc_label}
                <option value="{$doc_key}"{if eq( $status, $doc_key )} selected{/if}>{$doc_label|wash}</option>
            {/foreach}
            </select>
        </div>
        <div class="exp-doc-tags-actions">
            <button type="submit" class="a4-btn a4-btn-primary" name="FilterButton">{'Show'|i18n( 'design/exp_doc/customtags' )}</button>
            {if or( $family, $status )}<a class="a4-btn" href={$base_uri|ezurl}>{'Clear the filters'|i18n( 'design/exp_doc/customtags' )}</a>{/if}
        </div>
        <p class="a4-filter-count" role="status">{'%count tags'|i18n( 'design/exp_doc/customtags', '', hash( '%count', $count ) )}</p>
    </form>

{if $tags|count}
    <div class="exp-doc-tags-table-wrap">
    <table class="a4-table exp-doc-tags-roadmap-table">
        <thead><tr><th scope="col">{'Tag'|i18n( 'design/exp_doc/customtags' )}</th><th scope="col">{'Purpose'|i18n( 'design/exp_doc/customtags' )}</th><th scope="col">{'Family'|i18n( 'design/exp_doc/customtags' )}</th><th scope="col">{'Status'|i18n( 'design/exp_doc/customtags' )}</th></tr></thead>
        <tbody>
        {foreach $tags as $doc_tag}
            <tr>
                <td>{if eq( $doc_tag.status, 'available' )}<a href={concat( $gallery_uri, '/(tag)/', $doc_tag.id )|ezurl}>{$doc_tag.label|wash}</a>{else}{$doc_tag.label|wash}{/if}<br /><code class="exp-doc-tags-id">{$doc_tag.id|wash}</code></td>
                <td>{$doc_tag.purpose|wash}{if or( $doc_tag.interactive, $doc_tag.third_party, $doc_tag.schema_org )}<br /><span class="a4-meta">{if $doc_tag.third_party}{'Consent facade'|i18n( 'design/exp_doc/customtags' )} {/if}{if $doc_tag.interactive}{'JavaScript'|i18n( 'design/exp_doc/customtags' )} {/if}{if $doc_tag.schema_org}schema.org {$doc_tag.schema_org|wash}{/if}</span>{/if}</td>
                <td>{$doc_tag.family_label|wash}</td>
                <td><span class="a4-tag exp-doc-tags-status exp-doc-tags-status--{$doc_tag.status}">{$doc_statuses[$doc_tag.status]|wash}</span></td>
            </tr>
        {/foreach}
        </tbody>
    </table>
    </div>
    {include uri='design:navigator/google.tpl' page_uri=$page_uri item_count=$count view_parameters=$view_parameters item_limit=$limit}
{else}
    <p class="a4-card exp-doc-tags-empty">{'No tag with these filters.'|i18n( 'design/exp_doc/customtags' )}</p>
{/if}
    {if $generated}<p class="a4-meta">{'Plan of %date.'|i18n( 'design/exp_doc/customtags', '', hash( '%date', $generated ) )|wash}</p>{/if}
</article>
{undef $doc_statuses}
