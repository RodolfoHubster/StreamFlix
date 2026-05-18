<?php

namespace App\Console\Commands;

use App\Services\TVMazeService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;

class BenchmarkTVMaze extends Command
{
    protected $signature = 'tvmaze:benchmark {--iterations=5 : Cantidad de iteraciones}';

    protected $description = 'Mide el rendimiento de TVMazeService comparando sin caché vs con caché.';

    public function handle(TVMazeService $service): int
    {
        $iterations = (int) $this->option('iterations');

        $this->info("=== Benchmark TVMaze API ===");
        $this->info("Iteraciones: {$iterations}");
        $this->newLine();

        // ── SIN CACHÉ ──
        $this->comment('Fase 1: SIN caché (limpiando antes de cada llamada)');
        $sinCacheTimes = [];
        for ($i = 1; $i <= $iterations; $i++) {
            Cache::flush();
            $start = microtime(true);
            $service->getPopular(1);
            $elapsed = (microtime(true) - $start) * 1000;
            $sinCacheTimes[] = $elapsed;
            $this->line(sprintf('  Iteración %d: %.2f ms', $i, $elapsed));
        }

        $this->newLine();

        // ── CON CACHÉ ──
        $this->comment('Fase 2: CON caché (precalentado)');
        Cache::flush();
        $service->getPopular(1); // pre-calentar
        $conCacheTimes = [];
        for ($i = 1; $i <= $iterations; $i++) {
            $start = microtime(true);
            $service->getPopular(1);
            $elapsed = (microtime(true) - $start) * 1000;
            $conCacheTimes[] = $elapsed;
            $this->line(sprintf('  Iteración %d: %.2f ms', $i, $elapsed));
        }

        $this->newLine();

        // ── RESULTADOS ──
        $avgSin = array_sum($sinCacheTimes) / count($sinCacheTimes);
        $avgCon = array_sum($conCacheTimes) / count($conCacheTimes);
        $mejora = $avgSin > 0 ? (($avgSin - $avgCon) / $avgSin) * 100 : 0;
        $factor = $avgCon > 0 ? $avgSin / $avgCon : 0;

        $this->info('=== Resultados ===');
        $this->table(
            ['Métrica', 'Sin caché', 'Con caché', 'Mejora'],
            [
                ['Promedio (ms)',
                    number_format($avgSin, 2),
                    number_format($avgCon, 2),
                    sprintf('%.1f%% (x%.1f más rápido)', $mejora, $factor),
                ],
                ['Mínimo (ms)',
                    number_format(min($sinCacheTimes), 2),
                    number_format(min($conCacheTimes), 2),
                    '—',
                ],
                ['Máximo (ms)',
                    number_format(max($sinCacheTimes), 2),
                    number_format(max($conCacheTimes), 2),
                    '—',
                ],
            ]
        );

        return self::SUCCESS;
    }
}
