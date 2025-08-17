<?php

namespace App\Controller\Api;

use App\Repository\AreaRepository;
use App\Repository\CityRepository;
use App\Repository\ProvinceRepository;
use App\Repository\RegionRepository;
use App\Repository\StreetNumberRepository;
use App\Repository\StreetRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\Response;

#[Route('/api')]
class StreetController extends AbstractController
{

    #[Route('/streets/{id}/numbers', methods: ['GET'])]
    /**
     * @OA\Get(
     *     path="/api/streets/{id}/numbers",
     *     summary="List all street numbers for a city",
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(
     *         response=200,
     *         description="Street numbers list for a Street",
     *         @OA\JsonContent(
     *             type="array",
     *             @OA\Items(ref="#/components/schemas/StreetNumber")
     *         )
     *     )
     * )
     */
    public function getStreetsByCities(int $id, StreetNumberRepository $repo): JsonResponse
    {
        return $this->json(
            $repo->findBy(['street' => $id]),
            Response::HTTP_OK,
            [],
            ['groups' => ['streetnumber:list']]
        );
    }
}
