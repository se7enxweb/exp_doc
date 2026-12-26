<?php
/**
 * The custom tag gallery and roadmap (classes/expdoccustomtags.php): examples taken from a reference page are checked
 * before they are rendered, built examples are valid for their definition, and the public roadmap file carries public
 * fields only. Run inside an installation; the tests that need the kernel's custom tag registry (Exponential 6.0.15
 * and later) are skipped without it.
 *
 * @copyright Copyright (C) 1998 - 2026 Exponential Foundation and 7x; All rights reserved.
 * @license GNU General Public License v2.0 (or any later version)
 * @package exp_doc
 */

require_once dirname( __DIR__ ) . '/classes/expdoccustomtags.php';

class ExpDocCustomTagGalleryTest extends \PHPUnit\Framework\TestCase
{
    public function testAnExampleFromAPageIsCheckedBeforeItIsRendered()
    {
        $this->assertSame( '<paragraph><custom name="note">x</custom></paragraph>', expDocCustomTags::body( '<custom name="note">x</custom>' ) );
        $this->assertSame( '<paragraph><custom name="note">x</custom></paragraph>', expDocCustomTags::body( '<paragraph><custom name="note">x</custom></paragraph>' ) );
        $this->assertNull( expDocCustomTags::body( '<paragraph>no tag</paragraph>' ), 'an example without a custom tag' );
        $this->assertNull( expDocCustomTags::body( '<custom name="note">x</paragraph>' ), 'not well-formed' );
        $this->assertNull( expDocCustomTags::body( '<!DOCTYPE x [<!ENTITY e SYSTEM "file:///etc/passwd">]><custom name="n">&e;</custom>' ), 'a document type' );
        $this->assertNull( expDocCustomTags::body( '<?xml-stylesheet href="x"?><custom name="n"/>' ), 'a processing instruction' );
    }

    public function testABuiltExampleIsValidForItsDefinition()
    {
        if ( !class_exists( 'expCustomTagRegistry' ) )
            $this->markTestSkipped( 'The kernel has no custom tag registry (Exponential 6.0.15 and later)' );
        $registry = expCustomTagRegistry::fromBlocks( array(
            'CustomTagSettings' => array( 'AvailableCustomTags' => array( 'gallery_probe' ) ),
            'gallery_probe' => array( 'Label' => 'Probe', 'Description' => 'A probe.', 'Family' => 'layout', 'Since' => '6.0.15',
                                      'CustomAttributes' => array( 'title', 'count', 'kind', 'link', 'note' ),
                                      'AttributeType' => array( 'title' => 'text', 'count' => 'number', 'kind' => 'select', 'link' => 'url', 'note' => 'text' ),
                                      'AttributeRequired' => array( 'title' => 'true', 'count' => 'true', 'kind' => 'true', 'link' => 'true' ),
                                      'AttributeMin' => array( 'count' => '3' ),
                                      'AttributeOptions' => array( 'kind' => 'one;two' ),
                                      'Contains' => 'block' ) ) );
        $definition = $registry->definition( 'gallery_probe' );
        $this->assertTrue( $definition->isLibrary() );
        $xml = expDocCustomTags::builtExample( $definition );
        $this->assertNotNull( expDocCustomTags::body( $xml ) );
        $dom = new DOMDocument();
        $this->assertTrue( $dom->loadXML( expDocCustomTags::ROOT . $xml . '</section>' ) );
        $element = $dom->getElementsByTagName( 'custom' )->item( 0 );
        $this->assertSame( 'gallery_probe', $element->getAttribute( 'name' ) );
        $this->assertSame( '', $element->getAttributeNS( 'http://ez.no/namespaces/ezpublish3/custom/', 'note' ), 'an optional attribute without a default is left out' );
        foreach ( $definition->attributes() as $name => $attribute )
        {
            if ( $name !== 'note' )
                $this->assertNull( $attribute->validate( $element->getAttributeNS( 'http://ez.no/namespaces/ezpublish3/custom/', $name ) ), "$name is valid" );
        }
        $this->assertSame( 'From 3 to 9', strtr( expDocCustomTags::range( new expCustomTagAttribute( 'n', array( 'type' => 'number', 'min' => 3, 'max' => 9 ) ) ), array() ) );
    }

    public function testTheRoadmapFileCarriesPublicFieldsOnly()
    {
        $file = json_decode( (string)file_get_contents( dirname( __DIR__ ) . '/share/customtags/roadmap.json' ), true );
        $this->assertIsArray( $file );
        $this->assertNotEmpty( $file['tags'] );
        $fields = array( 'id', 'label', 'purpose', 'family', 'placement', 'next_release', 'interactive', 'third_party', 'schema_org', 'kits' );
        $ids = array();
        foreach ( $file['tags'] as $tag )
        {
            $this->assertSame( $fields, array_keys( $tag ), 'fields of ' . $tag['id'] );
            $this->assertMatchesRegularExpression( '/^[a-z][a-z0-9_]{1,63}$/', $tag['id'] );
            $this->assertArrayHasKey( $tag['family'], $file['families'] + array( 'other' => '' ) );
            $this->assertArrayNotHasKey( $tag['id'], $ids, 'duplicate ' . $tag['id'] );
            $ids[$tag['id']] = true;
        }
    }
}
