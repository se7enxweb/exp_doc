<?php
/**
 * doc/customtags: the public custom tag gallery (expDocCustomTags), in the site's design (design:doc/customtags.tpl for
 * the list, design:doc/customtag.tpl for one tag). Everything is read from the kernel's registry, so a new library
 * tag appears with the next update of the site. The search form posts; the view answers with a redirect to the list
 * with the search as view parameters, so every list has an address of its own and no query string.
 *
 * @copyright Copyright (C) 1998 - 2026 Exponential Foundation and 7x; All rights reserved.
 * @license GNU General Public License v2.0 (or any later version)
 * @package exp_doc
 */

$Module = $Params['Module'];
$ini = eZINI::instance( 'exp_doc.ini' );
$limit = max( 1, (int)$ini->variable( 'CustomTagGallerySettings', 'Limit' ) );
$title = ezpI18n::tr( 'design/exp_doc/customtags', 'Custom tag gallery' );

$clean = function ( $value, $pattern ) {
    $value = trim( (string)$value );
    return preg_match( $pattern, $value ) ? $value : '';
};

if ( $Module->isCurrentAction( 'Search' ) )
{
    $family = $Module->hasActionParameter( 'Family' ) ? $clean( $Module->actionParameter( 'Family' ), '/^[a-z][a-z0-9_]{0,63}$/' ) : '';
    $search = $Module->hasActionParameter( 'Search' ) ? mb_substr( trim( preg_replace( '/[\x00-\x1f\/()]+/', ' ', (string)$Module->actionParameter( 'Search' ) ) ), 0, 80 ) : '';
    return $Module->redirectTo( '/' . expDocCustomTags::uri( array( 'family' => $family, 'search' => $search ) ) );
}

$tpl = eZTemplate::factory();
$tpl->setVariable( 'available', expDocCustomTags::isAvailable() );
$tpl->setVariable( 'roadmap_uri', expDocCustomTags::uri( array(), 'RoadmapPath' ) );
$tpl->setVariable( 'base_uri', expDocCustomTags::uri() );
$path = array( array( 'text' => $title, 'url' => false ) );
$emitted = array();

$name = isset( $Params['Tag'] ) && $Params['Tag'] !== false ? $clean( $Params['Tag'], '/^[A-Za-z][A-Za-z0-9_]{0,63}$/' ) : '';
if ( $name !== '' && expDocCustomTags::isAvailable() )
{
    $registry = expCustomTagRegistry::instance();
    $canonical = $registry->canonicalName( $name );
    $definition = $canonical !== null ? $registry->definition( $canonical ) : null;
    if ( !$definition || !$definition->isLibrary() )
        return $Module->handleError( eZError::KERNEL_NOT_AVAILABLE, 'kernel' );
    if ( $canonical !== $name )
        return $Module->redirectTo( '/' . expDocCustomTags::uri( array( 'tag' => $canonical ) ) );
    $tag = expDocCustomTags::detail( $definition, array_merge( expDocCustomTags::CONTEXTS, array( 'api' ) ), $emitted );
    $tpl->setVariable( 'tag', $tag );
    $tpl->setVariable( 'family_uri', expDocCustomTags::uri( array( 'family' => $tag['family'] ) ) );
    $tpl->setVariable( 'assets', expDocCustomTags::assets( $emitted ) );
    $Result = array();
    $Result['content'] = $tpl->fetch( 'design:doc/customtag.tpl' );
    $Result['path'] = array( array( 'text' => $title, 'url' => expDocCustomTags::uri() ),
                             array( 'text' => $tag['family_label'], 'url' => expDocCustomTags::uri( array( 'family' => $tag['family'] ) ) ),
                             array( 'text' => $tag['label'], 'url' => false ) );
    $Result['title_path'] = $Result['path'];
    return $Result;
}

$definitions = expDocCustomTags::definitions();
$family = isset( $Params['Family'] ) && $Params['Family'] !== false ? $clean( $Params['Family'], '/^[a-z][a-z0-9_]{0,63}$/' ) : '';
$search = isset( $Params['Search'] ) && $Params['Search'] !== false ? mb_substr( trim( (string)$Params['Search'] ), 0, 80 ) : '';
$offset = isset( $Params['Offset'] ) && ctype_digit( (string)$Params['Offset'] ) ? (int)$Params['Offset'] : 0;
$matches = expDocCustomTags::filter( $definitions, $family, $search );
$tags = array();
// a family or a search shows the examples rendered; the full list only names the tags
$rendered = $family !== '' || $search !== '';
foreach ( array_slice( $matches, $offset, $limit, true ) as $definition )
    $tags[] = $rendered ? expDocCustomTags::detail( $definition, array( 'web' ), $emitted ) : expDocCustomTags::summary( $definition );

$tpl->setVariable( 'tags', $tags );
$tpl->setVariable( 'rendered', $rendered );
$tpl->setVariable( 'count', count( $matches ) );
$tpl->setVariable( 'total', count( $definitions ) );
$tpl->setVariable( 'families', expDocCustomTags::families( $definitions ) );
$tpl->setVariable( 'family', $family );
$tpl->setVariable( 'family_label', $family !== '' ? expDocCustomTags::familyLabel( $family ) : '' );
$tpl->setVariable( 'search', $search );
$tpl->setVariable( 'offset', $offset );
$tpl->setVariable( 'limit', $limit );
$tpl->setVariable( 'page_uri', expDocCustomTags::uri( array( 'family' => $family, 'search' => $search ) ) );
$tpl->setVariable( 'view_parameters', array( 'offset' => $offset ) );
$tpl->setVariable( 'assets', expDocCustomTags::assets( $emitted ) );

$Result = array();
$Result['content'] = $tpl->fetch( 'design:doc/customtags.tpl' );
if ( $family !== '' )
    $path = array( array( 'text' => $title, 'url' => expDocCustomTags::uri() ), array( 'text' => expDocCustomTags::familyLabel( $family ), 'url' => false ) );
$Result['path'] = $path;
$Result['title_path'] = $Result['path'];
