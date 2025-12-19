<?php

namespace App\Services;

use Carbon\Carbon;

class FinanciamientoService
{
    public static function saldoBase(float $precioTerreno, float $montoReserva, float $entrada): float
    {
        $saldo = round($precioTerreno - $montoReserva - $entrada, 2);
        return $saldo < 0 ? 0 : $saldo;
    }

    public static function cronogramaCredito(float $saldo, int $plazoAnios, float $tasaAnual, ?string $fechaInicio = null): array
    {
        $n = $plazoAnios * 12;
        $r = $tasaAnual / 12;

        $cuota = 0;
        if ($saldo > 0 && $n > 0) {
            $cuota = $saldo * $r / (1 - pow(1 + $r, -$n));
        }
        $cuota = round($cuota, 2);

        $saldoTmp = $saldo;
        $baseDate = $fechaInicio ? Carbon::parse($fechaInicio) : Carbon::now();
        $items = [];

        for ($i = 1; $i <= $n; $i++) {
            $interes = round($saldoTmp * $r, 2);
            $capital = round($cuota - $interes, 2);

            if ($i === $n) {
                $capital = round($saldoTmp, 2);
                $montoTotal = round($capital + $interes, 2);
                $saldoTmp = 0;
            } else {
                $saldoTmp = round($saldoTmp - $capital, 2);
                if ($saldoTmp < 0) $saldoTmp = 0;
                $montoTotal = $cuota;
            }

            $items[] = [
                'n_cuota' => $i,
                'capital' => $capital,
                'interes' => $interes,
                'monto_total' => $montoTotal,
                'fecha_vencimiento' => $baseDate->copy()->addMonths($i)->toDateString(),
                'saldo_restante' => $saldoTmp,
                'estado_cuota' => 'Pendiente',
            ];
        }

        return ['cuota' => $cuota, 'items' => $items, 'n' => $n];
    }
}
