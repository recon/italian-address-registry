<?php

namespace App\Controller\Api;

use OpenApi\Annotations as OA;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\ResponseHeaderBag;
use Symfony\Component\Routing\Annotation\Route;

/**
 * @OA\Info(title="Italian Address Registry", version="1.0.0")
 */
class OpenApiDefinitionController extends AbstractController
{
    /**
     * Exposing openapi definition via route so the cors policy would apply at app level, instead of reverse proxy config
     * @return Response
     */
    #[Route('/openapi.json', name: 'openapi')]
    public function openapi(): Response
    {
        return $this->file($this->getParameter('kernel.project_dir') . '/openapi.json', null, ResponseHeaderBag::DISPOSITION_INLINE);
    }
}

