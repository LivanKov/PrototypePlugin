<?php declare(strict_types=1);

namespace MyPlugin\Storefront\Controller;

use Shopware\Core\Framework\Routing\Annotation\RouteScope;
use Shopware\Core\System\SalesChannel\SalesChannelContext;
use Shopware\Storefront\Controller\StorefrontController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

/**
 * @Route(defaults={"_routeScope"={"storefront"}})
 */

//Page: Controller, Page Loader, Page Class
class MyController extends StorefrontController
{
    /**
     * @Route("/example", name="frontend.jobs", methods={"GET"})
     */
    public function showExample(): Response
    {
        return $this -> renderStorefront('@MyPlugin/storefront/page/example.html.twig', [
            'example' => 'test'
        ]);
    }
}