<?php

namespace App\Filesystem;

use Illuminate\Filesystem\Filesystem;
use RuntimeException;

/**
 * En Windows, rename() del temporal al destino en vistas Blade compiladas suele fallar
 * (Defender, indexación, condiciones de carrera). Escribimos el destino con bloqueo exclusivo.
 */
class WindowsCompatibleFilesystem extends Filesystem
{
    public function replace($path, $content, $mode = null): void
    {
        if (PHP_OS_FAMILY !== 'Windows') {
            parent::replace($path, $content, $mode);

            return;
        }

        clearstatcache(true, $path);

        $directory = dirname($path);
        if (! is_dir($directory)) {
            if (! $this->makeDirectory($directory, 0755, true)) {
                throw new RuntimeException("Unable to create directory [{$directory}].");
            }
        }

        $written = @file_put_contents($path, $content, LOCK_EX);
        if ($written === false) {
            throw new RuntimeException("Unable to write file [{$path}].");
        }

        if ($mode !== null) {
            @chmod($path, $mode);
        }
    }
}
