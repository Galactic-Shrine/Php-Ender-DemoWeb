<?php
declare(strict_types=1);
namespace App\Controller;

use GalacticShrine\Ender\FrameworkBundle\Controller\AbstractController;
use GalacticShrine\Ender\HttpFoundation\{Request, Response};

final class ControllerDemoController extends AbstractController
{
    public function Index(): Response
    {
        return $this->Render('controllers/index.odyssey', [
            'locale' => 'fr', 'messages' => $this->GetFlashes('success'),
            'token' => $this->GenerateCsrfToken('controllers.flash'),
            'submit_url' => $this->GenerateUrl('controllers_flash'), 'json_url' => $this->GenerateUrl('controllers_json'),
        ]);
    }

    public function Flash(Request $Request): Response
    {
        if (!$this->ConsumeCsrfToken('controllers.flash', $Request->FormParameter('_csrf_token'))) {
            throw $this->CreateAccessDeniedException('Invalid or already consumed form token.');
        }
        $this->AddFlash('success', 'Le message flash a survécu à la redirection. Il ne sera affiché qu’une fois.');
        return $this->RedirectToRoute('controllers', [], 303);
    }

    public function Data(): Response
    {
        return $this->Json(['framework' => $this->GetParameter('framework.name'), 'controller' => 'AbstractController', 'renderer' => 'OdysseyTE']);
    }
}
