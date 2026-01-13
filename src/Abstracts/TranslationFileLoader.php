<?php

namespace Alnaggar\PhpTranslationFiles\Abstracts;

use Alnaggar\PhpTranslationFiles\Exceptions\FileLoadException;
use Alnaggar\PhpTranslationFiles\Exceptions\FileNotFoundException;

abstract class TranslationFileLoader
{
    /**
     * The callback that is responsible for handling missing translation values.
     * 
     * @var callable|null
     */
    protected $handleMissingTranslationValueCallback;

    /**
     * Load translations from the file at the specified path.
     * 
     * @param string $path
     * @return array
     */
    public function load(string $path): array
    {
        $file = $this->loadFile($path);

        $translations = $this->parse($file);

        $this->handleMissingTranslationsValues($translations, $path);

        return $translations;
    }

    /**
     * Load file into suitable format.
     * 
     * @param string $path
     * @throws \Alnaggar\PhpTranslationFiles\Exceptions\FileLoadException
     * @throws \Alnaggar\PhpTranslationFiles\Exceptions\FileNotFoundException
     * @return \SplFileObject
     */
    protected function loadFile(string $path)
    {
        if (! is_file($path)) {
            throw new FileNotFoundException("File does not exist at path [{$path}].");
        }

        try {
            return new \SplFileObject($path, 'r');
        } catch (\RuntimeException $e) {
            throw new FileLoadException("Cannot open/read the file at [{$path}]: {$e->getMessage()}.", $e->getCode(), $e);
        }
    }

    /**
     * Parse the file content into translations.
     * 
     * @param \SplFileObject $file
     * @return array
     */
    abstract protected function parse($file): array;

    /**
     * Handle missing translation values.
     * 
     * @param array $translations
     * @param string $path
     * @return void
     */
    protected function handleMissingTranslationsValues(array &$translations, string $path): void
    {
        array_walk_recursive($translations, function (&$value, string $key) use ($path): void {
            if ($value === '' || is_null($value)) {
                if (is_null($this->handleMissingTranslationValueCallback)) {
                    $value = $key;
                } else {
                    $value = call_user_func($this->handleMissingTranslationValueCallback, $key, $path);
                }
            }
        });
    }

    /**
     * Set the callback that is responsible for handling missing translation values.
     * 
     * @param callable|null $callback
     * @return static
     */
    public function setMissingTranslationValueCallback(?callable $callback)
    {
        $this->handleMissingTranslationValueCallback = $callback;

        return $this;
    }
}
