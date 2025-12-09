<?php


namespace Lab3;

use DOMDocument;
use InvalidArgumentException;

class XmlParser
{
    public function parseSimple(string $xmlString): array
    {
        // Проверка на пустую строку
        if (empty(trim($xmlString))) {
            throw new InvalidArgumentException('Пустая XML строка');
        }
        

        libxml_use_internal_errors(true);
        
        $dom = new DOMDocument();
       
        if (!$dom->loadXML($xmlString)) {
            $errors = libxml_get_errors();
            libxml_clear_errors();
            throw new InvalidArgumentException('Некорректный XML');
        }
        
        $result = [];
        $root = $dom->documentElement;
        
        foreach ($root->childNodes as $node) {
            if ($node->nodeType === XML_ELEMENT_NODE) {
                $result[$node->nodeName] = $node->nodeValue;
            }
        }
        
        return $result;
    }
}