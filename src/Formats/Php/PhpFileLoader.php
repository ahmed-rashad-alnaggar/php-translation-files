<?php

namespace Alnaggar\PhpTranslationFiles\Formats\Php;

use Alnaggar\PhpTranslationFiles\Abstracts\TranslationFileLoader;
use Alnaggar\PhpTranslationFiles\Exceptions\FileParsingException;

class PhpFileLoader extends TranslationFileLoader
{
    /**
     * Parse a PHP file into translations.
     *
     * @param \SplFileObject $file
     * @throws \Alnaggar\PhpTranslationFiles\Exceptions\FileParsingException
     * @return array
     */
    protected function parse($file): array
    {
        $filepath = $file->getRealPath();
        $translations = require $filepath;

        if (! is_array($translations)) {
            throw new FileParsingException("The PHP file at [{$filepath}] did not return an array of translations.");
        }

        return $translations;
    }
}
