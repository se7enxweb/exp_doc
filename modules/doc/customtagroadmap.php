<?php
/**
 * doc/customtagroadmap: the public roadmap of the custom tag library (expDocCustomTags::roadmap()), in the site's design
 * (design:doc/customtagroadmap.tpl): every planned tag with its status worked out against the kernel's registry, so a
 * tag that lands is shown as available with the next update of the site. The filter form posts; the view answers
 * with a redirect to the list with the filters as view parameters.
 *
 * @copyright Copyright (C) 1998 - 2026 Exponential Foundation and 7x; All rights reserved.
 * @license GNU General Public License v2.0 (or any later version)
 * @package exp_doc
 */

$Module = $Params['Module'];
$ini = eZINI::instance( 'exp_doc.ini' );
$limit = max( 1, (int)$ini->variable( 'CustomTagGallerySettings', 'RoadmapLimit' ) );
$statuses = array( 'available', 'next', 'planned' );
$familyOf = function ( $value ) { $value = trim( (string)$value ); return preg_match( '/^[a-z][a-z0-9_]{0,63}$/', $value ) ? $value : ''; };
$statusOf = function ( $value ) use ( $statuses ) { return in_array( (string)$value, $statuses, true ) ? (string)$value : ''; };

if ( $Module->isCurrentAction( 'Filter' ) )
{
    return $Module->redirectTo( '/' . expDocCustomTags::uri( array(
        'family' => $Module->hasActionParameter( 'Family' ) ? $familyOf( $Module->actionParameter( 'Family' ) ) : '',
        'status' => $Module->hasActionParameter( 'Status' ) ? $statusOf( $Module->actionParameter( 'Status' ) ) : '' ), 'RoadmapPath' ) );
}

$family = isset( $Params['Family'] ) && $Params['Family'] !== false ? $familyOf( $Params['Family'] ) : '';
$status = isset( $Params['Status'] ) && $Params['Status'] !== false ? $statusOf( $Params['Status'] ) : '';
$offset = isset( $Params['Offset'] ) && ctype_digit( (string)$Params['Offset'] ) ? (int)$Params['Offset'] : 0;

$all = expDocCustomTags::roadmap();
$families = array();
foreach ( $all as $tag )
{
    if ( $tag['family'] !== '' )
        $families[$tag['family']] = $tag['family_label'];
}
$matches = array_values( array_filter( $all, function ( $tag ) use ( $family, $status ) {
    return ( $family === '' || $tag['family'] === $family ) && ( $status === '' || $tag['status'] === $status );
} ) );
$file = expDocCustomTags::roadmapFile();
$title = ezpI18n::tr( 'design/exp_doc/customtags', 'Custom tag roadmap' );

$tpl = eZTemplate::factory();
$tpl->setVariable( 'tags', array_slice( $matches, $offset, $limit ) );
$tpl->setVariable( 'count', count( $matches ) );
$tpl->setVariable( 'counts', expDocCustomTags::roadmapCounts( $all ) );
$tpl->setVariable( 'families', $families );
$tpl->setVariable( 'family', $family );
$tpl->setVariable( 'status', $status );
$tpl->setVariable( 'generated', (string)$file['generated'] );
$tpl->setVariable( 'next_release', isset( $file['next_release'] ) ? (string)$file['next_release'] : '' );
$tpl->setVariable( 'offset', $offset );
$tpl->setVariable( 'limit', $limit );
$tpl->setVariable( 'page_uri', expDocCustomTags::uri( array( 'family' => $family, 'status' => $status ), 'RoadmapPath' ) );
$tpl->setVariable( 'base_uri', expDocCustomTags::uri( array(), 'RoadmapPath' ) );
$tpl->setVariable( 'gallery_uri', expDocCustomTags::uri() );
$tpl->setVariable( 'view_parameters', array( 'offset' => $offset ) );

$Result = array();
$Result['content'] = $tpl->fetch( 'design:doc/customtagroadmap.tpl' );
$Result['path'] = array( array( 'text' => ezpI18n::tr( 'design/exp_doc/customtags', 'Custom tag gallery' ), 'url' => expDocCustomTags::uri() ),
                         array( 'text' => $title, 'url' => false ) );
$Result['title_path'] = $Result['path'];
