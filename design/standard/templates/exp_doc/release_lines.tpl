{* exp_doc/release_lines: "Release lines and documentation", one table per product: every release line from v2 to v6
   (the platform generation), its newest release, the PHP versions, the framework, its status, and the documentation
   entry points of that line (manuals, API and reference pages). One source for the page of every product, the page
   of every choice and the products' landing pages, so they always agree. Styles: components.css (.a4-table,
   .a4-badge) and exp-doc-choose.css (.exp-doc-lines-*); no inline CSS or script.

   The data is exp_doc.ini: [ReleaseLineSettings] Products[] (the ProductList paths, in this order) and one group per
   product, [ReleaseLines_<path, "_" for "/">]: Text (one line under the product's name) and
   Lines[]=<generation>;<release line>;<newest release>;<PHP>;<framework>;<status>;<links>, the links
   "<label>><address>" separated by "|" (an address with :// is external, anything else a path of this site). A status
   of [ModernSettings] SupportedStatuses[] gets the Supported badge with its name (Current, Maintained); "manuals" a
   neutral Manuals badge. The names come from [ModernSettings] ProductList[]. Every text goes through the translation
   (design/exp_doc).

   Variables: lines_paths (optional, the ProductList paths to show; unset or empty: [ReleaseLineSettings] Products[]),
   lines_of (optional, a product landing page's ProductList path: its own lines, or for a family the lines of its
   members, [ReleaseLineSettings] Members[<path>]=<path>;<path>...),
   heading (optional, false: no section heading), heading_id (optional, the id of the heading, default
   exp-doc-lines-title), framed (optional, true: in its own .a4-help-frame), frame_class (optional, more classes of
   that frame). *}
{if ezini( 'ReleaseLineSettings', 'Enabled', 'exp_doc.ini' )|eq( 'enabled' )}
{def $doc_lines_paths = ezini( 'ReleaseLineSettings', 'Products', 'exp_doc.ini' )
     $doc_lines_names = hash()
     $doc_lines_entry = array()
     $doc_lines_group = ''
     $doc_lines_row = array()
     $doc_lines_link = array()
     $doc_lines_supported = ezini( 'ModernSettings', 'SupportedStatuses', 'exp_doc.ini' )
     $doc_lines_shown = array()
     $doc_lines_heading_id = 'exp-doc-lines-title'
     $doc_lines_status_names = hash( 'current', 'Current'|i18n( 'design/exp_doc' ),
                                     'maintained', 'Maintained'|i18n( 'design/exp_doc' ),
                                     'manuals', 'Manuals'|i18n( 'design/exp_doc' ) )}
{if is_set( $lines_paths )}{if $lines_paths|count|gt( 0 )}{set $doc_lines_paths = $lines_paths}{/if}{/if}
{if is_set( $lines_of )}
    {set $doc_lines_paths = array( $lines_of )}
    {def $doc_lines_members = ezini( 'ReleaseLineSettings', 'Members', 'exp_doc.ini' )}
    {if is_set( $doc_lines_members[$lines_of] )}{set $doc_lines_paths = $doc_lines_members[$lines_of]|explode( ';' )}{/if}
    {undef $doc_lines_members}
{/if}
{if is_set( $heading_id )}{set $doc_lines_heading_id = $heading_id}{/if}
{foreach ezini( 'ModernSettings', 'ProductList', 'exp_doc.ini' ) as $doc_lines_item}
    {set $doc_lines_entry = $doc_lines_item|explode( ';' )
         $doc_lines_names = $doc_lines_names|merge( hash( $doc_lines_entry.0, $doc_lines_entry.1 ) )}
{/foreach}
{foreach $doc_lines_paths as $doc_lines_path}
    {set $doc_lines_group = concat( 'ReleaseLines_', $doc_lines_path|explode( '/' )|implode( '_' ) )}
    {if and( is_set( $doc_lines_names[$doc_lines_path] ), ezini_hasvariable( $doc_lines_group, 'Lines', 'exp_doc.ini' ) )}
        {set $doc_lines_shown = $doc_lines_shown|append( hash( 'path', $doc_lines_path, 'name', $doc_lines_names[$doc_lines_path], 'group', $doc_lines_group ) )}
    {/if}
{/foreach}
{if $doc_lines_shown|count}
{if and( is_set( $framed ), $framed )}<div class="{if and( is_set( $frame_class ), $frame_class )}{$frame_class|wash} {/if}a4-help-frame exp-doc-lines-frame">{/if}
<section class="exp-doc-landing-section exp-doc-lines"{if or( is_set( $heading )|not, $heading )} aria-labelledby="{$doc_lines_heading_id|wash}"{else} aria-label="{'Release lines and documentation'|i18n( 'design/exp_doc' )}"{/if}>
    {if or( is_set( $heading )|not, $heading )}
    <h2 id="{$doc_lines_heading_id|wash}" class="a4-h2">{'Release lines and documentation'|i18n( 'design/exp_doc' )}</h2>
    <p class="exp-doc-lines-lead">{'Every stable release line from v2 to v6 with its newest release, the PHP versions it supports and the documentation of that line: the manuals, the API and the reference pages.'|i18n( 'design/exp_doc' )}{if ezini_hasvariable( 'ReleaseLineSettings', 'Checked', 'exp_doc.ini' )} <span class="a4-meta">{'Versions as of %date.'|i18n( 'design/exp_doc', '', hash( '%date', ezini( 'ReleaseLineSettings', 'Checked', 'exp_doc.ini' ) ) )|wash}</span>{/if}</p>
    {/if}
    {foreach $doc_lines_shown as $doc_lines_product}
    <div class="exp-doc-lines-product" id="exp-doc-lines-{$doc_lines_product.path|explode( '/' )|implode( '-' )|wash}">
        <h3 class="exp-doc-lines-name"><a href={$doc_lines_product.path|ezurl}>{$doc_lines_product.name|wash}</a></h3>
        {if ezini_hasvariable( $doc_lines_product.group, 'Text', 'exp_doc.ini' )}<p class="exp-doc-lines-text">{ezini( $doc_lines_product.group, 'Text', 'exp_doc.ini' )|i18n( 'design/exp_doc' )|wash}</p>{/if}
        <div class="a4-table-wrap" role="region" aria-label="{'Release lines of %product'|i18n( 'design/exp_doc', '', hash( '%product', $doc_lines_product.name ) )|wash}" tabindex="0">
        <table class="a4-table exp-doc-lines-table">
            <thead>
                <tr>
                    <th scope="col">{'Generation'|i18n( 'design/exp_doc' )}</th>
                    <th scope="col">{'Release line'|i18n( 'design/exp_doc' )}</th>
                    <th scope="col">{'Newest release'|i18n( 'design/exp_doc' )}</th>
                    <th scope="col">{'PHP'|i18n( 'design/exp_doc' )}</th>
                    <th scope="col">{'Framework'|i18n( 'design/exp_doc' )}</th>
                    <th scope="col">{'Status'|i18n( 'design/exp_doc' )}</th>
                    <th scope="col">{'Manuals, API and reference'|i18n( 'design/exp_doc' )}</th>
                </tr>
            </thead>
            <tbody>
            {foreach ezini( $doc_lines_product.group, 'Lines', 'exp_doc.ini' ) as $doc_lines_line}
                {set $doc_lines_row = $doc_lines_line|explode( ';' )}
                {if $doc_lines_row|count|ge( 7 )}
                <tr>
                    <th scope="row" class="exp-doc-lines-generation">{$doc_lines_row.0|wash}</th>
                    <td data-label="{'Release line'|i18n( 'design/exp_doc' )|wash}">{$doc_lines_row.1|i18n( 'design/exp_doc' )|wash}</td>
                    <td class="exp-doc-lines-version" data-label="{'Newest release'|i18n( 'design/exp_doc' )|wash}">{$doc_lines_row.2|i18n( 'design/exp_doc' )|wash}</td>
                    <td data-label="{'PHP'|i18n( 'design/exp_doc' )|wash}">{$doc_lines_row.3|i18n( 'design/exp_doc' )|wash}</td>
                    <td data-label="{'Framework'|i18n( 'design/exp_doc' )|wash}">{$doc_lines_row.4|i18n( 'design/exp_doc' )|wash}</td>
                    <td data-label="{'Status'|i18n( 'design/exp_doc' )|wash}">{if $doc_lines_supported|contains( $doc_lines_row.5 )}<span class="a4-badge is-ok">{if is_set( $doc_lines_status_names[$doc_lines_row.5] )}{$doc_lines_status_names[$doc_lines_row.5]|wash}{else}{'Supported'|i18n( 'design/exp_doc' )}{/if}</span>{elseif is_set( $doc_lines_status_names[$doc_lines_row.5] )}<span class="a4-badge">{$doc_lines_status_names[$doc_lines_row.5]|wash}</span>{/if}</td>
                    <td data-label="{'Manuals, API and reference'|i18n( 'design/exp_doc' )|wash}">
                        <ul class="a4-plain exp-doc-lines-links">
                        {foreach $doc_lines_row.6|explode( '|' ) as $doc_lines_pair}
                            {set $doc_lines_link = $doc_lines_pair|explode( '>' )}
                            {if $doc_lines_link|count|ge( 2 )}
                            <li><a href={if $doc_lines_link.1|contains( '://' )}"{$doc_lines_link.1|wash}" rel="noopener noreferrer"{else}{$doc_lines_link.1|ezurl}{/if}>{$doc_lines_link.0|i18n( 'design/exp_doc' )|wash}</a></li>
                            {/if}
                        {/foreach}
                        </ul>
                    </td>
                </tr>
                {/if}
            {/foreach}
            </tbody>
        </table>
        </div>
    </div>
    {/foreach}
</section>
{if and( is_set( $framed ), $framed )}</div>{/if}
{/if}
{undef $doc_lines_paths $doc_lines_names $doc_lines_entry $doc_lines_group $doc_lines_row $doc_lines_link $doc_lines_supported $doc_lines_shown $doc_lines_heading_id $doc_lines_status_names}
{/if}
