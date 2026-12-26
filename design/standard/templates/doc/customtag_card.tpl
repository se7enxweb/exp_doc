{* One tag in a list of the custom tag gallery (doc/customtags.tpl): its name linked to its page, the description and
   facts, and, when $tag.renders is set, the example rendered live on the web with its stored ezxml.
   Variables: tag (expDocCustomTags::summary() or detail()), base_uri. *}
<li class="a4-card exp-doc-tags-card">
    <h3 class="exp-doc-tags-card-title"><a href={concat( $base_uri, '/(tag)/', $tag.name )|ezurl}>{$tag.label|wash}</a> <code class="exp-doc-tags-id">{$tag.name|wash}</code></h3>
    {if $tag.description}<p class="exp-doc-tags-description">{$tag.description|wash}</p>{/if}
    <p class="a4-meta exp-doc-tags-facts">
        <span class="a4-tag">{cond( $tag.inline, 'Inline'|i18n( 'design/exp_doc/customtags' ), 'Block'|i18n( 'design/exp_doc/customtags' ) )}</span>
        {if $tag.interactive}<span class="a4-tag">{'JavaScript'|i18n( 'design/exp_doc/customtags' )}</span>{/if}
        {if $tag.consent}<span class="a4-tag">{'Consent facade'|i18n( 'design/exp_doc/customtags' )}</span>{/if}
        {if $tag.default_set}<span class="a4-tag">{'Default set'|i18n( 'design/exp_doc/customtags' )}</span>{/if}
        {if $tag.since}<span>{'Since %version'|i18n( 'design/exp_doc/customtags', '', hash( '%version', $tag.since ) )|wash}</span>{/if}
    </p>
{if is_set( $tag.renders )}
    <div class="exp-doc-tags-preview" aria-label="{'Rendered example'|i18n( 'design/exp_doc/customtags' )|wash}" role="group">{$tag.renders.web}</div>
    <details class="exp-doc-tags-source">
        <summary>{'Stored form (ezxml)'|i18n( 'design/exp_doc/customtags' )}</summary>
        <pre class="exp-doc-tags-code"><code>{$tag.example|wash}</code></pre>
    </details>
{/if}
</li>
