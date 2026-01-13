<?php

namespace Alnaggar\PhpTranslationFiles\Formats\Json;

use Alnaggar\PhpTranslationFiles\Abstracts\TranslationFileLoader;
use Alnaggar\PhpTranslationFiles\Exceptions\FileParsingException;

class JsonFileLoader extends TranslationFileLoader
{
    /**
     * Parse a valid JSON file into translations.
     *
     * @param \SplFileObject $file
     * @throws \Alnaggar\PhpTranslationFiles\Exceptions\FileParsingException
     * @return array
     */
    protected function parse($file): array
    {
        try {
            $content = $file->fread($file->getSize());

            return json_decode($content, true, 512, JSON_THROW_ON_ERROR);
        } catch (\JsonException $e) {
            throw new FileParsingException("Failed to parse JSON file at [{$file->getRealPath()}]: {$e->getMessage()}", $e->getCode(), $e);
        }
    }
}
