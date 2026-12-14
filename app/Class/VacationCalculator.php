<?php

namespace App\Class;

use Carbon\Carbon;
use Carbon\CarbonInterface;
use InvalidArgumentException;

class VacationCalculator
{
    /** @var string[] Lista de feriados no formato Y-m-d */
    private array $holidays = [];

    /**
     * Calcula a data de fim de férias contando apenas dias úteis.
     *
     * @param  CarbonInterface|string  $start      Data de início
     * @param  int                     $needed     Nº de dias úteis necessários
     * @param  array<int,string|CarbonInterface>  $holidays  Feriados (Y-m-d ou Carbon)
     * @param  bool                    $skipWeekends  Se true, salta sábados/domingos
     *
     * @throws InvalidArgumentException
     */
    public static function end(
        CarbonInterface|string $start,
        int $needed,
        array $holidays = [],
        bool $skipWeekends = true
    ): Carbon {
        if ($needed < 1) {
            throw new InvalidArgumentException("O número de dias de férias deve ser >= 1 (recebido: {$needed}).");
        }

        $start = $start instanceof CarbonInterface
            ? Carbon::instance($start)
            : Carbon::parse($start);

        $holidaysSet = self::normalizeHolidays($holidays);

        $end   = $start->copy();
        $count = 0;

        while ($count < $needed) {
            $end->addDay();

            if ($skipWeekends && $end->isWeekend()) {
                continue;
            }
            if (isset($holidaysSet[$end->toDateString()])) {
                continue;
            }
            $count++;
        }

        // Ajuste defensivo: só relevante se $needed = 0 (que já é rejeitado acima),
        // mas mantido para compatibilidade caso a regra mude.
        if ($skipWeekends && $end->isWeekend()) {
            $end->next(CarbonInterface::MONDAY);
        }

        return $end;
    }

    /**
     * Extrai o número de dias a partir de uma string tipo "22 dias úteis".
     * Aceita também inteiros diretamente.
     */
    public static function parseNeededDays(int|string $vacationType): int
    {
        if (is_int($vacationType)) {
            $needed = $vacationType;
        } else {
            if (!preg_match('/\d+/', $vacationType, $m)) {
                throw new InvalidArgumentException(
                    "Não foi possível extrair o número de dias de: \"{$vacationType}\"."
                );
            }
            $needed = (int) $m[0];
        }

        if ($needed < 1) {
            throw new InvalidArgumentException("O número de dias deve ser >= 1 (recebido: {$needed}).");
        }

        return $needed;
    }

    /**
     * Normaliza feriados para um array associativo [Y-m-d => true] (lookup O(1)).
     *
     * @param  array<int,string|CarbonInterface>  $holidays
     * @return array<string,bool>
     */
    private static function normalizeHolidays(array $holidays): array
    {
        $set = [];
        foreach ($holidays as $h) {
            if ($h === null || $h === '') {
                continue;
            }
            $date = $h instanceof CarbonInterface
                ? $h->toDateString()
                : Carbon::parse($h)->toDateString();
            $set[$date] = true;
        }
        return $set;
    }
}