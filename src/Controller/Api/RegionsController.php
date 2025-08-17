<?php

namespace App\Controller\Api;

use App\Repository\AreaRepository;
use App\Repository\ProvinceRepository;
use App\Repository\RegionRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\Response;

#[Route('/api')]
class RegionsController extends AbstractController
{
    #[Route('/regions', methods: ['GET'])]
    /**
     * @OA\Get(
     *     path="/api/regions",
     *     summary="List all regions",
     *     @OA\Response(
     *         response=200,
     *         description="List of regions",
     *         @OA\JsonContent(type="array", @OA\Items(ref="#/components/schemas/Area"))
     *     )
     * )
     */
    public function getRegions(RegionRepository $repo): JsonResponse
    {
        return $this->json($repo->findAll(), Response::HTTP_OK, [], ['groups' => 'region:list']);
    }

    #[Route('/regions/{id}/provinces', methods: ['GET'])]
    /**
     * @OA\Get(
     *     path="/api/regions/{id}/provinces",
     *     summary="List provinces in an region",
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(
     *        response=200,
     *        description="Province list in a region",
     *        @OA\JsonContent(
     *            type="array",
     *            @OA\Items(ref="#/components/schemas/Province")
     *        )
     *    )
     * )
     */
    public function getProvincesByRegion(int $id, ProvinceRepository $repo): JsonResponse
    {
        return $this->json($repo->findBy(['region' => $id]), Response::HTTP_OK, [], ['groups' => 'province:list']);
    }
}
