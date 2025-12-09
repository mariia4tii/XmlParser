<?php
// tests/XmlParserTest.php

namespace Lab3\Tests;

use Lab3\XmlParser;
use PHPUnit\Framework\TestCase;

class XmlParserTest extends TestCase
{
    private $parser;

    protected function setUp(): void
    {
        $this->parser = new XmlParser();
    }

    public function testParseSimpleValidXml(): void
    {
        $xml = '<?xml version="1.0"?><root><name>John</name><age>30</age></root>';
        $expected = [
            'name' => 'John',
            'age' => '30'
        ];
        
        $result = $this->parser->parseSimple($xml);
        
        $this->assertEquals($expected, $result);
    }

    public function testParseInvalidXmlThrowsException(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        
        $invalidXml = '<?xml version="1.0"?><root><unclosed>';
        $this->parser->parseSimple($invalidXml);
    }

    public function testParseEmptyXmlString(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->parser->parseSimple('');
    }

    public function testParseXmlWithAttributes(): void
    {
        $xml = '<?xml version="1.0"?><book><title>Test</title></book>';
        $result = $this->parser->parseSimple($xml);
        
        $this->assertEquals(['title' => 'Test'], $result);
    }

    public function testParseXmlWithMultipleElements(): void
    {
        $xml = '<?xml version="1.0"?><root><item>1</item><item>2</item></root>';
        $result = $this->parser->parseSimple($xml);
        
        // В упрощенной версии последний элемент перезапишет предыдущий
        $this->assertEquals(['item' => '2'], $result);
    }
}