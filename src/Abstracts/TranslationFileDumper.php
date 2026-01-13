<?php

namespace Alnaggar\PhpTranslationFiles\Abstracts;

use Alnaggar\PhpTranslationFiles\Exceptions\DirectoryNotFoundException;
use Alnaggar\PhpTranslationFiles\Exceptions\FileDumpException;

abstract class TranslationFileDumper
{
    /**
     * Dump translations into the file at the specified path.
     * 
     * @param array $translations
     * @param string $path
     * @return static
     */
    public function dump(array $translations, string $path)
    {
        $this->ensureDirectoryExists($path);

        $content = $this->format($translations, ...array_slice(func_get_args(), 2));

        $this->dumpFile($content, $path);

        return $this;
    }

    /**
     * Ensure that the directory of the specified file to dump the translations into exists.
     * 
     * @param string $path
     * @throws \Alnaggar\PhpTranslationFiles\Exceptions\DirectoryNotFoundException
     * @return void
     */
    protected function ensureDirectoryExists(string $path): void
    {
        $directory = dirname($path);

        $isDirExists = false;
        $eMessage = "Unable to create or write to directory [{$directory}]";
        $ePrevious = null;

        try {
            $isDirExists = is_dir($directory) || @mkdir($directory, 0777, true);
        } catch (\Exception $e) {
            $ePrevious = $e;
            $eMessage .= ": {$e->getMessage()}";
        } finally {
            if (! $isDirExists) {
                throw new DirectoryNotFoundException($eMessage, $ePrevious->getCode() ?? 0, $ePrevious);
            }
        }
    }

    /**
     * Formats the translations into their storable format.
     * 
     * @param array $translations
     * @return string
     */
    abstract public function format(array $translations): string;

    /**
     * Dump translations formated string into the specified file.
     * 
     * @param string $content
     * @param string $path
     * @throws \Alnaggar\PhpTranslationFiles\Exceptions\FileDumpException
     * @return void
     */
    protected function dumpFile(string $content, string $path): void
    {
        $isDumped = false;
        $eMessage = "Cannot write to the file located at [{$path}]";
        $ePrevious = null;

        try {
            $isDumped = file_put_contents($path, $content);
        } catch (\Exception $e) {
            $ePrevious = $e;
            $eMessage .= ": {$e->getMessage()}";
        } finally {
            if ($isDumped === false) {
                throw new FileDumpException($eMessage, $ePrevious->getCode() ?? 0, $ePrevious);
            }
        }
    }
}
