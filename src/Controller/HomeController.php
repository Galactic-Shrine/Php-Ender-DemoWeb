<?php
declare(strict_types=1);
namespace App\Controller;

use App\Service\HomeContent;
use GalacticShrine\Ender\FrameworkBundle\Controller\AbstractController;
use GalacticShrine\Ender\HttpFoundation\{Request, Response};

final class HomeController extends AbstractController
{
    public function __construct(private readonly HomeContent $Content) {}
    public function Index(Request $Request): Response
    {
        $Locale = in_array($Request->QueryParameter('lang'), ['fr', 'en'], true) ? $Request->QueryParameter('lang') : 'fr';
        return $this->Render('home/index.odyssey', ['locale' => $Locale, 'features' => $this->Content->Features()]);
    }
}
