<?php
namespace BF13\Component\Form\Loader;

use Symfony\Component\HttpKernel\KernelInterface;

class NamespaceResolver
{
    private array $composerData;

    public function __construct(KernelInterface $kernel)
    {
        $composerFile = $kernel->getProjectDir() . '/vendor/composer/autoload_psr4.php';
        $this->composerData = require $composerFile;
    }

    public function getPathFromNamespace(string $namespace): ?string
    {
        // Normaliser le namespace (ajouter \ à la fin)
        $namespace = rtrim($namespace, '\\') . '\\';

        // Chercher dans les mappings PSR-4
        foreach ($this->composerData as $prefix => $paths) {
            if (str_starts_with($namespace, $prefix)) {
                $relativePath = substr($namespace, strlen($prefix));
                $relativePath = str_replace('\\', '/', $relativePath);

                $basePath = is_array($paths) ? $paths[0] : $paths;
                return rtrim($basePath, '/') . '/' . $relativePath;
            }
        }

        return null;
    }
}