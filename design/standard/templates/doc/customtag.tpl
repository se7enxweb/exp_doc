{* One tag of the custom tag gallery (doc/customtags/(tag)/<id>, modules/doc/customtags.php): its facts, the stored
   ezxml of its example (from its reference page, else built from its definition), the attributes, and the example
   rendered live in every output (web, e-mail, print, feed) with the HTML each gives, and the form the REST and GraphQL
   APIs give. Variables: tag (expDocCustomTags::detail()), family_uri, base_uri, roadmap_uri, assets. *}
{ezcss_require( array( 'components.css', 'exp-doc-customtags.css' ) )}
{def $doc_outputs = hash( 'web', 'Web'|i18n( 'design/exp_doc/customtags' ),
                          'email', 'E-mail'|i18n( 'design/exp_doc/customtags' ),
                          'print', 'Print'|i18n( 'design/exp_doc/customtags' ),
                          'feed', 'Feeds'|i18n( 'design/exp_doc/customtags' ) )
     $doc_contains = hash( 'any', 'Anything'|i18n( 'design/exp_doc/customtags' ),
                           'block', 'Paragraphs, lists, tables and block tags'|i18n( 'design/exp_doc/customtags' ),
                           'inline', 'Text and inline tags'|i18n( 'design/exp_doc/customtags' ),
                           'text', 'Text only'|i18n( 'design/exp_doc/customtags' ),
                           'none', 'Nothing (an empty tag)'|i18n( 'design/exp_doc/customtags' ) )}
<article class="exp-doc-article exp-doc-tags exp-doc-tag">
    <header class="exp-doc-tags-head">
        <h1 class="exp-doc-title">{$tag.label|wash} <code class="exp-doc-tags-id">{$tag.name|wash}</code></h1>
        {if $tag.description}<p class="exp-doc-tags-lead">{$tag.description|wash}</p>{/if}
        <p class="exp-doc-tags-links">
            <a class="a4-btn" href={$family_uri|ezurl}>{$tag.family_label|wash}</a>
            {if $tag.doc_url}<a class="a4-btn" href={$tag.doc_url|ezurl}>{'Reference page'|i18n( 'design/exp_doc/customtags' )}</a>{/if}
            <a class="a4-btn" href={$roadmap_uri|ezurl}>{'Roadmap'|i18n( 'design/exp_doc/customtags' )}</a>
        </p>
    </header>

    <table class="a4-table exp-doc-tags-facts-table">
        <caption class="a4-sr-only">{'Facts'|i18n( 'design/exp_doc/customtags' )}</caption>
        <tbody>
            <tr><th scope="row">{'Kind'|i18n( 'design/exp_doc/customtags' )}</th><td>{cond( $tag.inline, 'Inline (inside a paragraph)'|i18n( 'design/exp_doc/customtags' ), 'Block'|i18n( 'design/exp_doc/customtags' ) )}</td></tr>
            <tr><th scope="row">{'Contains'|i18n( 'design/exp_doc/customtags' )}</th><td>{first_set( $doc_contains[$tag.contains], $tag.contains )|wash}{if $tag.allowed_children|count}: {foreach $tag.allowed_children as $doc_child}<a href={concat( $base_uri, '/(tag)/', $doc_child )|ezurl}><code>{$doc_child|wash}</code></a>{delimiter}, {/delimiter}{/foreach}{/if}</td></tr>
            {if $tag.since}<tr><th scope="row">{'Since'|i18n( 'design/exp_doc/customtags' )}</th><td>Exponential {$tag.since|wash}</td></tr>{/if}
            <tr><th scope="row">{'Default set'|i18n( 'design/exp_doc/customtags' )}</th><td>{cond( $tag.default_set, 'Yes'|i18n( 'design/exp_doc/customtags' ), 'No: switch it on with EnabledLibraryTags[]'|i18n( 'design/exp_doc/customtags' ) )}</td></tr>
            <tr><th scope="row">{'JavaScript'|i18n( 'design/exp_doc/customtags' )}</th><td>{cond( $tag.interactive, 'Yes: e-mail and print get a static form'|i18n( 'design/exp_doc/customtags' ), 'None'|i18n( 'design/exp_doc/customtags' ) )}</td></tr>
            {if $tag.consent}<tr><th scope="row">{'Consent facade'|i18n( 'design/exp_doc/customtags' )}</th><td>{'Nothing loads from the service before the reader agrees'|i18n( 'design/exp_doc/customtags' )} ({$tag.consent|wash})</td></tr>{/if}
            {if $tag.schema_type}<tr><th scope="row">schema.org</th><td><code>{$tag.schema_type|wash}</code></td></tr>{/if}
            {if $tag.trusted}<tr><th scope="row">{'Trusted'|i18n( 'design/exp_doc/customtags' )}</th><td>{'Writes raw HTML; storing it needs the policy customtag/trusted'|i18n( 'design/exp_doc/customtags' )}</td></tr>{/if}
            {if $tag.aliases|count}<tr><th scope="row">{'Aliases'|i18n( 'design/exp_doc/customtags' )}</th><td>{foreach $tag.aliases as $doc_alias}<code>{$doc_alias|wash}</code>{delimiter}, {/delimiter}{/foreach}</td></tr>{/if}
        </tbody>
    </table>

    <section class="exp-doc-tags-section" aria-labelledby="exp-doc-tag-stored">
        <h2 id="exp-doc-tag-stored" class="a4-h2">{'Stored form (ezxml)'|i18n( 'design/exp_doc/customtags' )}</h2>
        <p>{'Type it by hand in the source view, an import, a script or the REST and content APIs exactly like this; the editors write the same.'|i18n( 'design/exp_doc/customtags' )}{if eq( $tag.example_source, 'built' )} {'This example is built from the definition: each attribute shows its default or a valid value.'|i18n( 'design/exp_doc/customtags' )}{/if}</p>
        <pre class="exp-doc-tags-code"><code>{$tag.example|wash}</code></pre>
    </section>

    <section class="exp-doc-tags-section" aria-labelledby="exp-doc-tag-attributes">
        <h2 id="exp-doc-tag-attributes" class="a4-h2">{'Attributes'|i18n( 'design/exp_doc/customtags' )}</h2>
    {if $tag.attributes|count}
        <div class="exp-doc-tags-table-wrap">
        <table class="a4-table">
            <thead><tr><th scope="col">{'Attribute'|i18n( 'design/exp_doc/customtags' )}</th><th scope="col">{'Field'|i18n( 'design/exp_doc/customtags' )}</th><th scope="col">{'Type'|i18n( 'design/exp_doc/customtags' )}</th><th scope="col">{'Required'|i18n( 'design/exp_doc/customtags' )}</th><th scope="col">{'Default'|i18n( 'design/exp_doc/customtags' )}</th><th scope="col">{'Rules'|i18n( 'design/exp_doc/customtags' )}</th></tr></thead>
            <tbody>
            {foreach $tag.attributes as $doc_a}
                <tr>
                    <td><code>custom:{$doc_a.name|wash}</code></td>
                    <td>{$doc_a.label|wash}</td>
                    <td>{$doc_a.type|wash}</td>
                    <td>{cond( $doc_a.required, 'Yes'|i18n( 'design/exp_doc/customtags' ), 'No'|i18n( 'design/exp_doc/customtags' ) )}</td>
                    <td>{if ne( $doc_a.default, '' )}<code>{$doc_a.default|wash}</code>{/if}</td>
                    <td>{if $doc_a.options|count}{'One of'|i18n( 'design/exp_doc/customtags' )} {foreach $doc_a.options as $doc_o}<code>{$doc_o|wash}</code>{delimiter}, {/delimiter}{/foreach}{/if}{if $doc_a.range} {$doc_a.range|wash}{/if}{if $doc_a.schemes|count} {'Schemes'|i18n( 'design/exp_doc/customtags' )} {$doc_a.schemes|implode( ', ' )|wash}{/if}</td>
                </tr>
            {/foreach}
            </tbody>
        </table>
        </div>
    {else}
        <p>{'This tag has no attributes.'|i18n( 'design/exp_doc/customtags' )}</p>
    {/if}
    </section>

    <section class="exp-doc-tags-section" aria-labelledby="exp-doc-tag-outputs">
        <h2 id="exp-doc-tag-outputs" class="a4-h2">{'Outputs'|i18n( 'design/exp_doc/customtags' )}</h2>
        <p>{'The example above, rendered live by this site in each output.'|i18n( 'design/exp_doc/customtags' )}</p>
    {foreach $doc_outputs as $doc_key => $doc_label}
        {if is_set( $tag.renders[$doc_key] )}
        <div class="a4-card exp-doc-tags-output">
            <h3 class="exp-doc-tags-output-title">{$doc_label|wash}</h3>
            {if eq( $doc_key, 'web' )}<div class="exp-doc-tags-preview" role="group" aria-label="{'Rendered example'|i18n( 'design/exp_doc/customtags' )|wash}">{$tag.renders.web}</div>{/if}
            <details class="exp-doc-tags-source"{if ne( $doc_key, 'web' )} open{/if}>
                <summary>{'HTML'|i18n( 'design/exp_doc/customtags' )}</summary>
                <pre class="exp-doc-tags-code"><code>{$tag.renders[$doc_key]|wash}</code></pre>
            </details>
        </div>
        {/if}
    {/foreach}
        <div class="a4-card exp-doc-tags-output">
            <h3 class="exp-doc-tags-output-title">{'REST and GraphQL'|i18n( 'design/exp_doc/customtags' )}</h3>
            <pre class="exp-doc-tags-code"><code>{$tag.api|wash}</code></pre>
        </div>
    </section>
</article>
{$assets}
{undef $doc_outputs $doc_contains}
