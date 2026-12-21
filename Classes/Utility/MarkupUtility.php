<?php

declare(strict_types=1);

namespace WapplerSystems\A21glossary\Utility;

/**
 * Helpers to build the markup that wraps glossary terms in the page body.
 *
 * Every value of a glossary record that ends up in that markup goes through
 * one of these methods: element names are limited to the types offered in
 * the record form, language codes must look like a language tag, text and
 * attribute values are HTML-encoded.
 *
 * The markup is used as replacement string of preg_replace(), so
 * record values are additionally protected against being read as
 * back references ($1, \1).
 */
final class MarkupUtility
{
    /**
     * Element names that can be selected in the field "shorttype".
     */
    public const ALLOWED_ELEMENTS = ['span', 'dfn', 'acronym', 'abbr'];

    /**
     * Used when the record has no or an unknown type.
     */
    public const DEFAULT_ELEMENT = 'span';

    private const LANGUAGE_PATTERN = '/^[a-zA-Z]{2,3}(-[a-zA-Z0-9]{2,8})*$/';

    /**
     * Returns the element name to wrap a term in.
     */
    public static function element(mixed $type): string
    {
        $type = strtolower(trim((string)$type));
        return \in_array($type, self::ALLOWED_ELEMENTS, true) ? $type : self::DEFAULT_ELEMENT;
    }

    /**
     * Returns the language code if it is a valid language tag, otherwise ''.
     */
    public static function language(mixed $language): string
    {
        $language = trim((string)$language);
        return preg_match(self::LANGUAGE_PATTERN, $language) === 1 ? $language : '';
    }

    /**
     * Encodes a record value for use as element content.
     */
    public static function text(mixed $value): string
    {
        return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    /**
     * Encodes a record value for use inside a double quoted attribute.
     * Tags are removed first, as before.
     */
    public static function attribute(mixed $value): string
    {
        return trim(htmlspecialchars(strip_tags((string)$value), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'));
    }

    /**
     * Protects a string that becomes part of a preg_replace() replacement,
     * so that "$1" or "\1" in a record value is output literally.
     */
    public static function quoteReplacement(string $value): string
    {
        return str_replace(['\\', '$'], ['\\\\', '\\$'], $value);
    }
}
