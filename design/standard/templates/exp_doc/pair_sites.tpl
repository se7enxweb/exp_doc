{* The documentation sites paired with this one (owner 2026-11-26: the docs of a brand live at doc.<brand domain>), as one
   line with every site's name and host: exp_doc.ini [ModernSettings] PairSelf and PairSites[] ("<url>;<name>"). Nothing
   when PairSites[] is empty. Used by parts/doc_footer.tpl and parts/doc_landing.tpl. Param: $class (the paragraph's). *}
{def $pair_sites = ezini( 'ModernSettings', 'PairSites', 'exp_doc.ini' )
     $pair_all = array()
     $pair_p = array()
     $pair_h = array()}
{if $pair_sites|count}
{if ezini( 'ModernSettings', 'PairSelf', 'exp_doc.ini' )|ne( '' )}{set $pair_all = array( ezini( 'ModernSettings', 'PairSelf', 'exp_doc.ini' ) )}{/if}
{set $pair_all = $pair_all|merge( $pair_sites )}
<p class="{first_set( $class, 'a4-meta' )|wash}">{'Documentation lives at doc.<brand domain>:'|i18n( 'design/exp_doc' )|wash} {foreach $pair_all as $pair_i => $pair_s}{set $pair_p = $pair_s|explode( ';' ) $pair_h = $pair_p[0]|explode( '/' )}{if $pair_i|gt( 0 )} &middot; {/if}<a href="{$pair_p[0]|wash}">{if is_set( $pair_p[1] )}{$pair_p[1]|wash} {/if}{if is_set( $pair_h[2] )}{$pair_h[2]|wash}{/if}</a>{/foreach}</p>
{/if}
{undef $pair_sites $pair_all $pair_p $pair_h}
