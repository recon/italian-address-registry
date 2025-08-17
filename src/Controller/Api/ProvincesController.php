<?php

namespace App\Controller\Api;

use App\Repository\AreaRepository;
use App\Repository\CityRepository;
use App\Repository\ProvinceRepository;
use App\Repository\RegionRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\Response;

#[Route('/api')]
class ProvincesController extends AbstractController
{
    #[Route('/provinces', methods: ['GET'])]
    /**
     * @OA\Get(
     *     path="/api/provinces",
     *     summary="List all provinces",
     *     @OA\Response(
     *         response=200,
     *         description="List of provinces",
     *         @OA\JsonContent(type="array", @OA\Items(ref="#/components/schemas/Area"))
     *     )
     * )
     */
    public function getProvinces(ProvinceRepository $repo): JsonResponse
    {
        return $this->json($repo->findAll(), Response::HTTP_OK, [], ['groups' => 'province:list']);
    }

    #[Route('/provinces/{id}/cities', methods: ['GET'])]
    /**
     * @OA\Get(
     *     path="/api/provinces/{id}/cities",
     *     summary="List cities in a province",
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *      @OA\Response(
     *         response=200,
     *         description="City list in a province",
     *         @OA\JsonContent(
     *             type="array",
     *             @OA\Items(ref="#/components/schemas/City")
     *         )
     *     )
     * )
     */
    public function getCitiesByProvince(int $id, CityRepository $repo): JsonResponse
    {
        return $this->json($repo->findBy(['province' => $id]), Response::HTTP_OK, [], ['groups' => ['city:list', 'zipcode:list']]);
    }
}
