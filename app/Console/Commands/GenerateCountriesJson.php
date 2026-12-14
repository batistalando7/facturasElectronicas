<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class GenerateCountriesJson extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'countries:generate';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Gera o ficheiro JSON de países';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->info('Buscando países da API...');

        $response = Http::get('https://restcountries.com/v2/all', [
            'fields' => 'name,alpha2Code,callingCodes'
        ]);

        if (! $response->successful()) {
            $this->error('Erro ao buscar dados da API.');
            return;
        }

        $countries = collect($response->json())
            ->map(function ($data) {
                return [
                    'name'  => $data['name'] ?? null,
                    'code'  => $data['alpha2Code'] ?? null,
                    'phone' => collect($data['callingCodes'] ?? [])
                        ->filter()
                        ->first(),
                ];
            })
            ->sortBy('name')
            ->values()
            ->all();

        Storage::put('countries.json', json_encode($countries, JSON_PRETTY_PRINT));

        $this->info('✅ countries.json gerado com sucesso!');
    }
}
