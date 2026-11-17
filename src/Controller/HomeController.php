<?php
declare(strict_types=1);
namespace App\Controller;

use GalacticShrine\Ender\HttpFoundation\Request;
use GalacticShrine\Ender\HttpFoundation\Response;
use GalacticShrine\Ender\TextManager\TextManager;
use GalacticShrine\Ender\WebAppBundle\WebApplication;

final readonly class HomeController
{
    public function __construct(private WebApplication $Web, private \App\Service\HomeContent $Content) {}
    public function Index(Request $Request): Response
    {
        $Locale = in_array($Request->QueryParameter('lang'), ['fr', 'en'], true) ? $Request->QueryParameter('lang') : 'fr';
        return $this->Web->View('home/index.odyssey', ['locale' => $Locale, 'features' => $this->Content->Features()]);
    }
}
