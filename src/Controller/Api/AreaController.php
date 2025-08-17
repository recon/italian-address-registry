<?php

namespace App\Controller\Api;

use App\Repository\AreaRepository;
use App\Repository\RegionRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\Response;

#[Route('/api')]
class AreaController extends AbstractController
{
    #[Route('/areas', methods: ['GET'])]
    /**
     * @OA\Get(
     *     path="/api/areas",
     *     summary="List all areas",
     *     @OA\Response(
     *         response=200,
     *         description="List of areas",
     *         @OA\JsonContent(type="array", @OA\Items(ref="#/components/schemas/Area"))
     *     )
     * )
     */
    public function getAreas(AreaRepository $repo): JsonResponse
    {
        return $this->json($repo->findAll(), Response::HTTP_OK, [], ['groups' => 'area:list']);
    }

    #[Route('/areas/{id}/regions', methods: ['GET'])]
    /**
     * @OA\Get(
     *     path="/api/areas/{id}/regions",
     *     summary="List regions in an area",
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(
     *         response=200,
     *         description="Regions list in an area",
     *         @OA\JsonContent(
     *             type="array",
     *             @OA\Items(ref="#/components/schemas/Region")
     *         )
     *     )
     * )
     */
    public function getRegionsByArea(int $id, RegionRepository $repo): JsonResponse
    {
        return $this->json($repo->findBy(['area' => $id]), Response::HTTP_OK, [], ['groups' => 'region:list']);
    }
}
