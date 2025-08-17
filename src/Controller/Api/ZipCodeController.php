<?php

namespace App\Controller\Api;

use App\Repository\AreaRepository;
use App\Repository\CityRepository;
use App\Repository\ProvinceRepository;
use App\Repository\RegionRepository;
use App\Repository\ZipCodeRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\Response;

#[Route('/api')]
class ZipCodeController extends AbstractController
{
    #[Route('/zipcodes/{code}/cities', methods: ['GET'])]
    /**
     * @OA\Get(
     *     path="/api/zipcodes/{code}/cities",
     *     summary="List cities by zipcode",
     *     @OA\Parameter(name="code", in="path", required=true, @OA\Schema(type="string")),
     *      @OA\Response(
     *         response=200,
     *         description="City list for a zipcode",
     *         @OA\JsonContent(
     *             type="array",
     *             @OA\Items(ref="#/components/schemas/City")
     *         )
     *     )
     * )
     */
    public function getCitiesByZipCode(string $code, ZipCodeRepository $repo): JsonResponse
    {
        $zipCode = $repo->findOneBy(['zipcode' => $code]);

        if (!$zipCode) {
            return $this->json([], Response::HTTP_NOT_FOUND);
        }

        return $this->json($zipCode->getCities(), Response::HTTP_OK, [], ['groups' => ['city:list', 'zipcode:list']]);
    }
}
