<?php

namespace Tests\Unit;

use App\Services\CountryService;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;
use Tests\TestCase;

class CountryServiceTest extends TestCase
{
    public function test_it_returns_the_formatted_countries(): void
    {
        Http::fake([
            'https://countries.dev/countries*' => Http::response([
                [
                    'name' => 'Angola',
                    'alpha2Code' => 'AO',
                    'alpha3Code' => 'AGO',
                    'callingCodes' => ['244'],
                    'flag' => 'https://example.test/ao.svg',
                ],
            ]),
        ]);

        $countries = (new CountryService())->getAllCountries();

        $this->assertSame('Angola', $countries->first()['name']);
        $this->assertSame('+244', $countries->first()['phone_code']);
    }

    public function test_it_hides_connection_errors_from_the_user(): void
    {
        Http::fake([
            'https://countries.dev/countries*' => function () {
                throw new ConnectionException('cURL error 60: SSL certificate problem');
            },
        ]);
        Log::spy();

        try {
            (new CountryService())->getAllCountries();
            $this->fail('A RuntimeException era esperada.');
        } catch (RuntimeException $exception) {
            $this->assertSame(
                'O serviço de países está indisponível. Tente novamente mais tarde.',
                $exception->getMessage()
            );
            $this->assertInstanceOf(ConnectionException::class, $exception->getPrevious());
        }

        Log::shouldHaveReceived('error')->once();
    }

    public function test_it_hides_http_errors_from_the_user(): void
    {
        Http::fake([
            'https://countries.dev/countries*' => Http::response([], 500),
        ]);
        Log::spy();

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage(
            'O serviço de países está indisponível. Tente novamente mais tarde.'
        );

        try {
            (new CountryService())->getAllCountries();
        } finally {
            Log::shouldHaveReceived('error')->once();
        }
    }

    public function test_it_rejects_an_invalid_json_response(): void
    {
        Http::fake([
            'https://countries.dev/countries*' => Http::response('invalid', 200),
        ]);
        Log::spy();

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage(
            'O serviço de países está indisponível. Tente novamente mais tarde.'
        );

        try {
            (new CountryService())->getAllCountries();
        } finally {
            Log::shouldHaveReceived('error')->once();
        }
    }
}
