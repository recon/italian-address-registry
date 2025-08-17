<?php

namespace App\Controller\Api;

use App\Repository\AreaRepository;
use App\Repository\CityRepository;
use App\Repository\ProvinceRepository;
use App\Repository\RegionRepository;
use App\Repository\StreetRepository;
use App\Repository\ZipCodeRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\Response;

#[Route('/api')]
class CityController extends AbstractController
{

    #[Route(
        '/cities/{id}',
        name: 'city_by_id',
        requirements: ['id' => '\d+'],
        methods: ['GET']
    )]
    /**
     * @OA\Get(
     *     path="/api/cities/{id}",
     *     summary="Get city",
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(
     *          response=200,
     *          description="City object",
     *          @OA\JsonContent(ref="#/components/schemas/City")
     *      ),
     *      @OA\Response(
     *          response=404,
     *          description="City not found"
     *      )
     * )
     */
    public function getCityById(int $id, CityRepository $repo): JsonResponse
    {
        $city = $repo->findOneBy(['id' => $id]);


        if (!$city) {
            return $this->json([], Response::HTTP_NOT_FOUND);
        }

        return $this->json(
            $city,
            Response::HTTP_OK,
            [],
            ['groups' => ['city:list', 'zipcode:list']]
        );
    }

    #[Route(
        '/cities/{cadastralCode}',
        name: 'city_by_cadastral',
        requirements: ['cadastralCode' => '[A-Z]{1}[0-9]{3}'],
        methods: ['GET']
    )]
    /**
     * @OA\Get(
     *     path="/api/cities/{cadastralCode}",
     *     summary="Get city by cadastral code",
     *     @OA\Parameter(
     *         name="cadastralCode",
     *         in="path",
     *         required=true,
     *         description="Cadastral code (format: A123)",
     *         @OA\Schema(
     *             type="string",
     *             pattern="^[A-Z]{1}[0-9]{3}$",
     *             example="A123"
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="City object",
     *         @OA\JsonContent(ref="#/components/schemas/City")
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="City not found"
     *     )
     * )
     */
    public function getCityByCadastralCode(string $cadastralCode, CityRepository $repo): JsonResponse
    {
        $city = $repo->findOneBy(['cadastralCode' => $cadastralCode]);

        if (!$city) {
            return $this->json(['error' => 'City not found'], 404);
        }

        return $this->json(
            $city,
            Response::HTTP_OK,
            [],
            ['groups' => ['city:list', 'zipcode:list']]
        );
    }

    #[Route('/cities/{id}/streets', methods: ['GET'])]
    /**
     * @OA\Get(
     *     path="/api/cities/{id}/streets",
     *     summary="List streets in a city",
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(
     *        response=200,
     *        description="Street list in a city",
     *        @OA\JsonContent(
     *            type="array",
     *            @OA\Items(ref="#/components/schemas/Street")
     *        )
     *    )
     * )
     */
    public function getStreetsByCity(int $id, StreetRepository $repo): JsonResponse
    {
        return $this->json(
            $repo->findBy(['city' => $id]),
            Response::HTTP_OK,
            [],
            ['groups' => ['street:list', 'streetqualifier:list']]
        );
    }


    #[Route('/cities/{id}/zipcodes', methods: ['GET'])]
    /**
     * @OA\Get(
     *     path="/api/cities/{id}/zipcodes",
     *     summary="List zipcodes for a city",
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(
     *        response=200,
     *        description="Zip code list for a city",
     *        @OA\JsonContent(
     *            type="array",
     *            @OA\Items(ref="#/components/schemas/ZipCode")
     *        )
     *    )
     * )
     */
    public function getZipCodesByCity(int $id, CityRepository $cityRepo): JsonResponse
    {
        $city = $cityRepo->findOneBy(['id' => $id]);

        if (!$city) {
            return $this->json([], Response::HTTP_NOT_FOUND);
        }

        return $this->json(
            $city->getZipCodes(),
            Response::HTTP_OK,
            [],
            ['groups' => ['zipcode:list']]
        );
    }
}
