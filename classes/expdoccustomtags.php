<?php
/**
 * The public custom tag gallery and roadmap of the documentation site (views doc/customtags and doc/customtagroadmap).
 *
 * Everything comes from the installation itself, so a tag added to the kernel's library appears here with the next
 * update of the site, with nothing to edit:
 *
 * - the tags, their attributes, outputs, aliases and flags from the kernel's custom tag registry
 *   (expCustomTagRegistry, Exponential 6.0.15 and later; without it the views say the library is not installed);
 * - the example of each tag: the first ```xml block below "## Stored form" (or "## Example") of the tag's page in the
 *   help center (doc/eng-us/customtags/ or doc/eng-us/reference/custom-tags/, or one folder below either), or, for a
 *   tag without a page, an example built from its definition (each attribute's default, or a valid value of its type);
 * - each output rendered live from that example through the kernel's XHTML output handler, in the context web,
 *   email, print and feed, and the structured form the REST and GraphQL APIs give;
 * - the roadmap from share/customtags/roadmap.json (the planned tags, public fields only), its status worked out
 *   against the registry: available, planned for the next release, or planned.
 *
 * @copyright Copyright (C) 1998 - 2026 Exponential Foundation and 7x; All rights reserved.
 * @license GNU General Public License v2.0 (or any later version)
 * @package exp_doc
 */

class expDocCustomTags
{
    /** The root element of a rich text, as the kernel stores it */
    const ROOT = '<?xml version="1.0" encoding="utf-8"?><section xmlns:image="http://ez.no/namespaces/ezpublish3/image/" xmlns:xhtml="http://ez.no/namespaces/ezpublish3/xhtml/" xmlns:custom="http://ez.no/namespaces/ezpublish3/custom/">';

    /** The outputs rendered on a tag's page, besides the API structure */
    const CONTEXTS = array( 'web', 'email', 'print', 'feed' );

    /** @var array|null family => English label, from exp_doc.ini [CustomTagGallerySettings] FamilyLabels[] */
    protected static $familyLabels = null;

    /** @var array|null the roadmap file, decoded */
    protected static $roadmap = null;

    /** @return bool whether the kernel has the custom tag library (Exponential 6.0.15 and later) */
    public static function isAvailable()
    {
        return class_exists( 'expCustomTagRegistry' ) && method_exists( 'expCustomTagRegistry', 'instance' );
    }

    /**
     * Every library tag of the installation, sorted by family then label.
     *
     * @return expCustomTagDefinition[] by name
     */
    public static function definitions()
    {
        if ( !self::isAvailable() )
            return array();
        $definitions = expCustomTagRegistry::instance()->libraryDefinitions();
        uasort( $definitions, function ( $a, $b ) {
            $order = strcmp( self::familyKey( $a ), self::familyKey( $b ) );
            return $order !== 0 ? $order : strcasecmp( $a->label(), $b->label() );
        } );
        return $definitions;
    }

    /**
     * @param expCustomTagDefinition $definition
     * @return string the family of a tag, lower case ("general" when it names none)
     */
    public static function familyKey( $definition )
    {
        $family = strtolower( trim( (string)$definition->get( 'family', '' ) ) );
        return preg_match( '/^[a-z][a-z0-9_]*$/', $family ) ? $family : 'general';
    }

    /**
     * @param string $family
     * @return string the translated label of a family
     */
    public static function familyLabel( $family )
    {
        if ( self::$familyLabels === null )
        {
            $ini = eZINI::instance( 'exp_doc.ini' );
            self::$familyLabels = $ini->hasVariable( 'CustomTagGallerySettings', 'FamilyLabels' )
                ? (array)$ini->variable( 'CustomTagGallerySettings', 'FamilyLabels' ) : array();
        }
        $label = isset( self::$familyLabels[$family] ) ? self::$familyLabels[$family] : ucfirst( str_replace( '_', ' ', $family ) );
        return ezpI18n::tr( 'design/exp_doc/customtags', $label );
    }

    /**
     * The families with their tag counts, in the order of the labels setting, then by name.
     *
     * @param expCustomTagDefinition[] $definitions
     * @return array list of array( key, label, count )
     */
    public static function families( array $definitions )
    {
        $counts = array();
        foreach ( $definitions as $definition )
        {
            $key = self::familyKey( $definition );
            $counts[$key] = isset( $counts[$key] ) ? $counts[$key] + 1 : 1;
        }
        self::familyLabel( 'general' );
        $order = array_flip( array_keys( self::$familyLabels ) );
        uksort( $counts, function ( $a, $b ) use ( $order ) {
            $oa = isset( $order[$a] ) ? $order[$a] : 1000;
            $ob = isset( $order[$b] ) ? $order[$b] : 1000;
            return $oa !== $ob ? $oa - $ob : strcmp( $a, $b );
        } );
        $out = array();
        foreach ( $counts as $key => $count )
            $out[] = array( 'key' => $key, 'label' => self::familyLabel( $key ), 'count' => $count );
        return $out;
    }

    /**
     * The tags that match a family and a search text (in the id, the label or the description, any case).
     *
     * @param expCustomTagDefinition[] $definitions
     * @param string $family '' for every family
     * @param string $search '' for no search
     * @return expCustomTagDefinition[]
     */
    public static function filter( array $definitions, $family, $search )
    {
        $search = mb_strtolower( trim( (string)$search ) );
        return array_filter( $definitions, function ( $definition ) use ( $family, $search ) {
            if ( $family !== '' && self::familyKey( $definition ) !== $family )
                return false;
            if ( $search === '' )
                return true;
            $haystack = mb_strtolower( $definition->name() . ' ' . $definition->label() . ' ' . $definition->get( 'description', '' )
                                       . ' ' . self::translated( $definition->label() ) . ' ' . self::translated( (string)$definition->get( 'description', '' ) ) );
            return strpos( $haystack, $search ) !== false;
        } );
    }

    /**
     * @param string $text an English label or description of a tag
     * @return string its translation (context content/customtags, the kernel's catalogue)
     */
    public static function translated( $text )
    {
        return $text === '' ? '' : ezpI18n::tr( 'content/customtags', $text );
    }

    /**
     * What a list shows of a tag: no rendering.
     *
     * @param expCustomTagDefinition $definition
     * @return array
     */
    public static function summary( $definition )
    {
        $family = self::familyKey( $definition );
        return array( 'name' => $definition->name(), 'label' => self::translated( $definition->label() ),
                      'description' => self::translated( (string)$definition->get( 'description', '' ) ),
                      'family' => $family, 'family_label' => self::familyLabel( $family ),
                      'since' => (string)$definition->get( 'since', '' ),
                      'inline' => (bool)$definition->inline(), 'interactive' => $definition->isInteractive(),
                      'consent' => (string)$definition->get( 'consent', '' ),
                      'default_set' => (bool)$definition->get( 'in_default_set', false ) );
    }

    /**
     * Everything a tag's card or page shows, with the example rendered live.
     *
     * @param expCustomTagDefinition $definition
     * @param string[] $contexts the outputs to render (CONTEXTS or a part of it)
     * @param array $emitted the style sheets and scripts already linked on the page (expCustomTagAssets::html())
     * @return array
     */
    public static function detail( $definition, array $contexts, array &$emitted )
    {
        $tag = self::summary( $definition );
        $example = self::example( $definition );
        $tag['example'] = $example['xml'];
        $tag['example_source'] = $example['source'];
        $tag['doc_url'] = $example['doc_url'];
        $tag['contains'] = (string)$definition->get( 'contains', 'any' );
        $tag['allowed_children'] = (array)$definition->get( 'allowed_children', array() );
        $tag['trusted'] = $definition->isTrusted();
        $tag['schema_type'] = (string)$definition->get( 'schema_type', '' );
        $tag['outputs'] = array_values( (array)$definition->get( 'outputs', array() ) );
        $tag['aliases'] = self::aliasesOf( $definition->name() );
        $tag['attributes'] = array();
        foreach ( $definition->attributes() as $name => $attribute )
        {
            $tag['attributes'][] = array( 'name' => $name, 'label' => ezpI18n::tr( 'content/customtags', $attribute->label ),
                                          'type' => $attribute->type, 'required' => $attribute->required,
                                          'default' => $attribute->default === null ? '' : $attribute->default,
                                          'min' => $attribute->min, 'max' => $attribute->max, 'options' => $attribute->options,
                                          'schemes' => $attribute->schemes, 'pattern' => $attribute->pattern,
                                          'range' => self::range( $attribute ) );
        }
        $tag['renders'] = array();
        foreach ( $contexts as $context )
        {
            if ( in_array( $context, self::CONTEXTS, true ) )
                $tag['renders'][$context] = self::render( $example['body'], $context, $emitted );
        }
        $tag['api'] = in_array( 'api', $contexts, true ) ? self::api( $example['body'] ) : '';
        return $tag;
    }

    /**
     * The limits of an attribute in words: a range of numbers or dates, or a length of text.
     *
     * @param expCustomTagAttribute $attribute
     * @return string '' when it has none
     */
    public static function range( $attribute )
    {
        $min = $attribute->min === null ? null : rtrim( rtrim( number_format( $attribute->min, 4, '.', '' ), '0' ), '.' );
        $max = $attribute->max === null ? null : rtrim( rtrim( number_format( $attribute->max, 4, '.', '' ), '0' ), '.' );
        if ( $min === null && $max === null )
            return '';
        $text = in_array( $attribute->type, array( 'text', 'textarea' ), true );
        if ( $min !== null && $max !== null )
            return $text ? ezpI18n::tr( 'design/exp_doc/customtags', '%min to %max characters', null, array( '%min' => $min, '%max' => $max ) )
                         : ezpI18n::tr( 'design/exp_doc/customtags', 'From %min to %max', null, array( '%min' => $min, '%max' => $max ) );
        if ( $max !== null )
            return $text ? ezpI18n::tr( 'design/exp_doc/customtags', 'At most %max characters', null, array( '%max' => $max ) )
                         : ezpI18n::tr( 'design/exp_doc/customtags', 'At most %max', null, array( '%max' => $max ) );
        return $text ? ezpI18n::tr( 'design/exp_doc/customtags', 'At least %min characters', null, array( '%min' => $min ) )
                     : ezpI18n::tr( 'design/exp_doc/customtags', 'At least %min', null, array( '%min' => $min ) );
    }

    /**
     * The aliases (old ids) that stored content may use for a tag.
     *
     * @param string $name
     * @return string[]
     */
    public static function aliasesOf( $name )
    {
        $out = array();
        foreach ( (array)expCustomTagRegistry::instance()->aliases() as $alias => $target )
        {
            if ( $target === $name )
                $out[] = (string)$alias;
        }
        sort( $out );
        return $out;
    }

    /**
     * The example of a tag: from its reference page, else built from its definition.
     *
     * @param expCustomTagDefinition $definition
     * @return array array( xml (as written), body (the rich text body to render), source (page|built), doc_url )
     */
    public static function example( $definition )
    {
        $page = self::referencePage( $definition->name() );
        if ( $page && preg_match( '/^##\s+(?:Stored form|Example)\b.*?^```xml\s*\n(.*?)^```/ms', $page['text'], $m ) )
        {
            $xml = trim( $m[1] );
            $body = self::body( $xml );
            if ( $body !== null )
                return array( 'xml' => $xml, 'body' => $body, 'source' => 'page', 'doc_url' => $page['url'] );
        }
        $xml = self::builtExample( $definition );
        return array( 'xml' => $xml, 'body' => $xml, 'source' => 'built', 'doc_url' => $page ? $page['url'] : '' );
    }

    /**
     * The page of a tag in the kernel's help: doc/eng-us/customtags/<name>.md or doc/eng-us/reference/custom-tags/<name>.md,
     * or one folder below either, as the families file them.
     *
     * @param string $name
     * @return array|null array( text, url )
     */
    public static function referencePage( $name )
    {
        if ( !preg_match( '/^[a-z][a-z0-9_]*$/', $name ) )
            return null;
        $files = array();
        foreach ( array( 'doc/eng-us/customtags', 'doc/eng-us/reference/custom-tags' ) as $base )
            $files = array_merge( $files, array( $base . '/' . $name . '.md' ), (array)glob( $base . '/*/' . $name . '.md' ) );
        foreach ( $files as $file )
        {
            if ( is_file( $file ) )
            {
                $id = substr( $file, strlen( 'doc/eng-us/' ) );
                $url = class_exists( 'expDocFetch' ) && class_exists( 'expHelp' ) ? expDocFetch::helpViewerUrl( $id ) : '';
                return array( 'text' => (string)file_get_contents( $file ), 'url' => $url );
            }
        }
        return null;
    }

    /**
     * The rich text body of an example as written on a page: a custom element alone is put into a paragraph. Null
     * when it is not well-formed XML, has a document type or names no custom tag.
     *
     * @param string $xml
     * @return string|null
     */
    public static function body( $xml )
    {
        if ( $xml === '' || strpos( $xml, '<!' ) !== false || strpos( $xml, '<?' ) !== false || strpos( $xml, '<custom' ) === false )
            return null;
        $body = strpos( $xml, '<custom' ) === 0 ? '<paragraph>' . $xml . '</paragraph>' : $xml;
        $dom = new DOMDocument();
        if ( !@$dom->loadXML( self::ROOT . $body . '</section>', LIBXML_NONET ) )
            return null;
        return $body;
    }

    /**
     * An example built from the definition: each attribute's default, or a valid value of its type.
     *
     * @param expCustomTagDefinition $definition
     * @return string
     */
    public static function builtExample( $definition )
    {
        $attributes = '';
        foreach ( $definition->attributes() as $name => $attribute )
        {
            $value = $attribute->default;
            if ( $value === null || $value === '' )
            {
                if ( !$attribute->required )
                    continue;
                switch ( $attribute->type )
                {
                    case 'number': $value = $attribute->min !== null ? (string)$attribute->min : '1'; break;
                    case 'url': $value = 'https://www.example.com/'; break;
                    case 'color': $value = 'accent'; break;
                    case 'node': case 'image': $value = '2'; break;
                    case 'select': $value = $attribute->options ? $attribute->options[0] : ''; break;
                    case 'boolean': $value = 'true'; break;
                    case 'date': $value = date( 'Y-m-d' ); break;
                    default: $value = $attribute->label;
                }
            }
            $attributes .= ' custom:' . $name . '="' . htmlspecialchars( (string)$value, ENT_QUOTES | ENT_XML1 ) . '"';
        }
        $contains = (string)$definition->get( 'contains', 'any' );
        if ( $contains === 'none' )
            $inside = '';
        else if ( $definition->inline() || $contains === 'text' || $contains === 'inline' )
            $inside = 'Text';
        else
            $inside = '<paragraph>Text</paragraph>';
        $tag = '<custom name="' . $definition->name() . '"' . $attributes . '>' . $inside . '</custom>';
        return $definition->inline() ? '<paragraph>Text with ' . $tag . ' inside.</paragraph>' : '<paragraph>' . $tag . '</paragraph>';
    }

    /**
     * An example rendered in one output, as the site's content views render rich text. On the web the style sheets
     * and scripts are taken out of the markup (the page links each once, see assets()).
     *
     * @param string $body
     * @param string $context
     * @param array $emitted
     * @return string HTML
     */
    public static function render( $body, $context, array &$emitted )
    {
        $html = expCustomTagContext::run( $context, function () use ( $body ) {
            $handler = new eZXHTMLXMLOutput( self::ROOT . $body . '</section>', false );
            return (string)$handler->outputText();
        } );
        if ( $context === 'web' )
        {
            $html = preg_replace_callback( '#<link rel="stylesheet" href="([^"]+)" />|<script type="module" src="([^"]+)"></script>#',
                function ( $m ) use ( &$emitted ) {
                    $key = $m[1] !== '' ? 'css:' . $m[1] : 'js:' . $m[2];
                    if ( !isset( $emitted['page'][$key] ) )
                        $emitted['page'][$key] = $m[0];
                    return '';
                }, $html );
        }
        return trim( $html );
    }

    /**
     * The links the rendered examples of a page need, once each: style sheets first.
     *
     * @param array $emitted
     * @return string HTML
     */
    public static function assets( array $emitted )
    {
        if ( empty( $emitted['page'] ) )
            return '';
        $css = $js = '';
        foreach ( $emitted['page'] as $key => $html )
        {
            if ( strpos( $key, 'css:' ) === 0 )
                $css .= $html;
            else
                $js .= $html;
        }
        return $css . $js;
    }

    /**
     * The API form of an example (REST and GraphQL), pretty-printed.
     *
     * @param string $body
     * @return string JSON
     */
    public static function api( $body )
    {
        $structure = expCustomTagRegistry::instance()->apiStructure( self::ROOT . $body . '</section>' );
        return (string)json_encode( $structure, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE );
    }

    /**
     * The address of a gallery list or page, as view parameters from the alias ([CustomTagGallerySettings] Path).
     *
     * @param array $parameters family, tag, search, offset
     * @param string $setting Path or RoadmapPath
     * @return string
     */
    public static function uri( array $parameters = array(), $setting = 'Path' )
    {
        $uri = (string)eZINI::instance( 'exp_doc.ini' )->variable( 'CustomTagGallerySettings', $setting );
        foreach ( $parameters as $key => $value )
        {
            if ( $value !== '' && $value !== null && $value !== false && !( $key === 'offset' && (int)$value === 0 ) )
                $uri .= '/(' . $key . ')/' . rawurlencode( (string)$value );
        }
        return $uri;
    }

    /**
     * The roadmap: every planned tag of share/customtags/roadmap.json and every library tag of the installation that
     * the file does not list, each with its status.
     *
     * @return array list of array( id, label, purpose, family, family_label, placement, status, interactive,
     *               third_party, schema_org, existing, kits )
     */
    public static function roadmap()
    {
        $data = self::roadmapFile();
        $available = array();
        foreach ( self::definitions() as $name => $definition )
            $available[$name] = $definition;
        $out = array();
        foreach ( $data['tags'] as $tag )
        {
            $id = (string)$tag['id'];
            if ( isset( $available[$id] ) )
            {
                $status = 'available';
                unset( $available[$id] );
            }
            else
                $status = !empty( $tag['next_release'] ) ? 'next' : 'planned';
            $out[] = array( 'id' => $id, 'label' => (string)$tag['label'], 'purpose' => (string)$tag['purpose'],
                            'family' => (string)$tag['family'], 'family_label' => self::roadmapFamilyLabel( (string)$tag['family'] ),
                            'placement' => (string)$tag['placement'], 'status' => $status,
                            'interactive' => !empty( $tag['interactive'] ), 'third_party' => !empty( $tag['third_party'] ),
                            'schema_org' => (string)$tag['schema_org'], 'kits' => (array)$tag['kits'] );
        }
        foreach ( $available as $name => $definition )
        {
            $summary = self::summary( $definition );
            $out[] = array( 'id' => $name, 'label' => $definition->label(), 'purpose' => (string)$definition->get( 'description', '' ),
                            'family' => '', 'family_label' => $summary['family_label'], 'placement' => $summary['inline'] ? 'inline' : 'block',
                            'status' => 'available', 'interactive' => $summary['interactive'], 'third_party' => $summary['consent'] !== '',
                            'schema_org' => (string)$definition->get( 'schema_type', '' ), 'kits' => array() );
        }
        return $out;
    }

    /** @return array the roadmap file: array( generated, families, tags ) */
    public static function roadmapFile()
    {
        if ( self::$roadmap === null )
        {
            $file = __DIR__ . '/../share/customtags/roadmap.json';
            $data = is_file( $file ) ? json_decode( (string)file_get_contents( $file ), true ) : null;
            self::$roadmap = is_array( $data ) && isset( $data['tags'] ) && is_array( $data['tags'] )
                ? $data + array( 'generated' => '', 'families' => array() )
                : array( 'generated' => '', 'families' => array(), 'tags' => array() );
        }
        return self::$roadmap;
    }

    /**
     * @param string $family a family of the roadmap file
     * @return string its translated label
     */
    public static function roadmapFamilyLabel( $family )
    {
        $data = self::roadmapFile();
        $label = isset( $data['families'][$family] ) ? (string)$data['families'][$family] : ucfirst( str_replace( '_', ' ', $family ) );
        return ezpI18n::tr( 'design/exp_doc/customtags', $label );
    }

    /**
     * Counts of a roadmap list by status.
     *
     * @param array $tags roadmap()
     * @return array status => count, and total
     */
    public static function roadmapCounts( array $tags )
    {
        $counts = array( 'available' => 0, 'next' => 0, 'planned' => 0, 'total' => count( $tags ) );
        foreach ( $tags as $tag )
            $counts[$tag['status']]++;
        return $counts;
    }
}
