<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class CountryService
{
    private string $baseUrl = 'https://countries.dev';

    /**
     * Busca e formata a lista de países.
     *
     * @throws RuntimeException
     */
    public function getAllCountries(): Collection
    {
        try {
            $response = Http::timeout(30)
                ->get("{$this->baseUrl}/countries", [
                    'sort'   => 'name',
                    'fields' => 'name,alpha2Code,alpha3Code,callingCodes,flag',
                ])
                ->throw();

            $countries = $response->json();

            if (!is_array($countries)) {
                throw new RuntimeException('A API de países retornou uma resposta inválida.');
            }

            return $this->formatCountries($countries);
        } catch (ConnectionException $e) {
            Log::error('Falha de conexão com a API de países.', [
                'exception' => $e,
            ]);

            throw $this->serviceUnavailableException($e);
        } catch (RequestException $e) {
            Log::error('A API de países respondeu com erro.', [
                'status'    => $e->response->status(),
                'exception' => $e,
            ]);

            throw $this->serviceUnavailableException($e);
        } catch (RuntimeException $e) {
            Log::error('A resposta da API de países é inválida.', [
                'exception' => $e,
            ]);

            throw $this->serviceUnavailableException($e);
        }
    }

    private function serviceUnavailableException(\Throwable $previous): RuntimeException
    {
        return new RuntimeException(
            'O serviço de países está indisponível. Tente novamente mais tarde.',
            previous: $previous
        );
    }

    /**
     * Formata o array bruto da API para o padrão da aplicação.
     */
    private function formatCountries(array $countries): Collection
    {
        return collect($countries)
            ->map(fn(array $country) => $this->formatCountry($country))
            ->values();
    }

    /**
     * Formata um único país.
     */
    private function formatCountry(array $country): array
    {
        $callingCodes = $country['callingCodes'] ?? [];

        return [
            'name'        => $country['name'] ?? null,
            'code'        => $country['alpha2Code'] ?? null,
            'iso3'        => $country['alpha3Code'] ?? null,
            'flag'        => $country['flag'] ?? null,
            'phone_code'  => isset($callingCodes[0]) ? '+' . $callingCodes[0] : null,
            'phone_codes' => collect($callingCodes)
                ->map(fn($code) => '+' . $code)
                ->values(),
        ];
    }
}
