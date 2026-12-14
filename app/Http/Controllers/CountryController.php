<?php

namespace App\Http\Controllers;

use App\Services\CountryService;
use Illuminate\Http\JsonResponse;
use RuntimeException;

class CountryController extends Controller
{
    public function __construct(
        private readonly CountryService $countryService
    ) {}

    public function index(): JsonResponse
    {
        try {
            $countries = $this->countryService->getAllCountries();
            return response()->json([
                'success' => true,
                'data'    => $countries,
            ]);
        } catch (RuntimeException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}