<?php

namespace Alnaggar\PhpTranslationFiles\Formats\Php;

use Alnaggar\PhpTranslationFiles\Abstracts\TranslationFileDumper;

class PhpFileDumper extends TranslationFileDumper
{
    /**
     * Formats translations into a storable PHP representation.
     *
     * @param array $translations
     * @return string
     */
    public function format(array $translations): string
    {
        return "<?php\n\nreturn ".$this->formatArray($translations, 1).";\n";
    }

    /**
     * Recursively formats an array into the short PHP array syntax.
     *
     * @param array $array
     * @param int $indentLevel
     * @return string
     */
    protected function formatArray(array $array, int $indentLevel): string
    {
        $output = "[\n";
        $indent = str_repeat("\t", $indentLevel);

        foreach ($array as $key => $value) {
            $formattedKey = $this->formatArrayPair($key);
            $formattedValue = is_array($value)
                ? $this->formatArray($value, $indentLevel + 1)
                : $this->formatArrayPair(is_null($value) ? null : (string) $value);

            $output .= "{$indent}{$formattedKey} => {$formattedValue},\n";
        }

        $output .= str_repeat("\t", $indentLevel - 1).']';

        return $output;
    }

    /**
     * Formats an array key or value as a PHP string literal.
     *
     * @param string|null $pair
     * @return string
     */
    protected function formatArrayPair(?string $pair): string
    {
        if (is_null($pair)) {
            return 'null';
        }

        $formatedPair = str_replace(
            ["\r\n", "\r", "\n"],
            ['\'."\r\n".\'', '\'."\r".\'', '\'."\n".\''],
            var_export($pair, true)
        );

        if (strncmp($formatedPair, "''.", 3) === 0) {
            $formatedPair = substr($formatedPair, 3);
        }

        if (substr($formatedPair, -3) === ".''") {
            $formatedPair = substr($formatedPair, 0, -3);
        }

        return $formatedPair;
    }
}
