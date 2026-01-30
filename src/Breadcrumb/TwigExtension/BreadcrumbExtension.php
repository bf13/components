<?php
namespace BF13\Component\Breadcrumb\TwigExtension;

use Twig\Extension\AbstractExtension;
use Twig\TwigFunction;
use BF13\Component\Breadcrumb\Breadcrumb;

class BreadcrumbExtension extends AbstractExtension
{
    protected $breadcrumb;

    public function __construct(Breadcrumb $breadcrumb)
    {
        $this->breadcrumb = $breadcrumb;
    }

    public function getFunctions(): array
    {
        return array(
            new TwigFunction('BreadcrumbOptions', [$this, 'BreadcrumbOptionsFunction']),
            new TwigFunction('rootBreadcrumb', [$this, 'rootBreadcrumbFunction']),
            new TwigFunction('childsBreadcrumb', [$this, 'childsBreadcrumbFunction']),
            new TwigFunction('activePathBreadcrumb', [$this, 'activePathBreadcrumbFunction']),
            new TwigFunction('activeSearchPathBreadcrumb', [$this, 'activeSearchPathBreadcrumbFunction']),
        );
    }

    /**
     * afficher le titre
     */
    public function BreadcrumbOptionsFunction()
    {
    	return $this->breadcrumb->options;
    }

    /**
     * retourner la liste des principales catégories
     */
    public function rootBreadcrumbFunction($menu)
    {
        return $this->breadcrumb->getRoots($menu);
    }

    /**
     * retourner le fil d'ariane
     *
     */
    public function activePathBreadcrumbFunction()
    {
        return $this->breadcrumb->getActivePath();
    }

    /**
     * retourner le chemin de recherche
     *
     */
    public function activeSearchPathBreadcrumbFunction()
    {
        return $this->breadcrumb->getActiveSearchPath();
    }

    /**
     * retourner la liste des actions pour un RootNode donné
     * Le RootNode actif sera utilisé par défaut
     *
     * @param unknown_type $root
     */
    public function childsBreadcrumbFunction($rootNode = null)
    {
        return $this->breadcrumb->getChilds($rootNode);
    }

    public function getName()
    {
        return 'breadcrumb_extension';
    }
}