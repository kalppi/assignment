<?php

namespace MegaCorp3000\Xml;

use MegaCorp3000\Validation\Validator;

require_once __DIR__ . '/Validator.php';

final class XmlElement
{
    private function __construct(private \DOMElement $element)
    {
    }

    public static function fromString(string $xml): self
    {
        $document = new \DOMDocument();
        if ($xml === '' || !@$document->loadXML($xml, LIBXML_NONET) || $document->documentElement === null) {
            throw new \InvalidArgumentException('Invalid XML.');
        }

        return new self($document->documentElement);
    }

    public function name(): string
    {
        return $this->element->localName;
    }

    public function child(string $name): self
    {
        $match = null;
        foreach ($this->element->childNodes as $child) {
            if ($child instanceof \DOMElement && $child->localName === $name) {
                if ($match !== null) {
                    throw new \InvalidArgumentException("Expected exactly one {$name} element.");
                }
                $match = $child;
            }
        }

        if ($match === null) {
            throw new \InvalidArgumentException("Expected exactly one {$name} element.");
        }

        return new self($match);
    }

    public function text(): string
    {
        return \trim($this->element->textContent);
    }

    public function requiredText(): string
    {
        return Validator::required($this->text(), $this->name() . ' must not be empty.');
    }

    public function attribute(string $name): string
    {
        return $this->element->getAttribute($name);
    }
}
