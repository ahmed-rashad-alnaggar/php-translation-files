<?php

namespace Alnaggar\PhpTranslationFiles\Formats\Xliff;

use Alnaggar\PhpTranslationFiles\Exceptions\FileParsingException;
use Alnaggar\PhpTranslationFiles\Abstracts\TranslationFileLoader;

class XliffFileLoader extends TranslationFileLoader
{
    /**
     * Parse a valid Xliff file into translations.
     *
     * @param \SplFileObject $file
     * @throws \Alnaggar\PhpTranslationFiles\Exceptions\FileParsingException
     * @return array
     */
    protected function parse($file): array
    {
        $translations = [];

        try {
            $xml = @new \SimpleXMLElement($file->getRealPath(), LIBXML_NONET | LIBXML_COMPACT, true);
        } catch (\Exception $e) {
            throw new FileParsingException("Failed to parse XLIFF file at [{$file->getRealPath()}]: {$e->getMessage()}", $e->getCode(), $e);
        }

        $namespace = $xml->getNamespaces(true)['']; // Get the main namespace for a valid Xliff structure.
        $xml->registerXPathNamespace('xliff', $namespace);

        // Handle both standard and legacy Xliff using a smart XPath query.
        foreach ($xml->xpath('//xliff:unit/xliff:segment | //xliff:trans-unit') as $unit) {
            $key = (string) $unit->source ?? '';
            $value = (string) $unit->target ?? '';

            if ($key !== '') {
                $translations[$key] = $value;
            }
        }

        return $translations;
    }
}
