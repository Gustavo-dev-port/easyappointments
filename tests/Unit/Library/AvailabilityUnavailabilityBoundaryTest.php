<?php

namespace Tests\Unit\Library;

use Availability;
use DateTime;
use ReflectionClass;
use Tests\TestCase;

/**
 * Valor limite de Availability::remove_unavailability_events (experimento E10, mutation testing).
 *
 * Regra: o tempo livre de um periodo, apos remover um evento de indisponibilidade, e a diferenca de conjuntos
 * (periodo menos evento). Fatias de comprimento zero ou invertidas nao sao tempo livre e sao ignoradas pelo oraculo.
 * Estes testes matam dois mutantes que a suite anterior nao detectava (linhas 310 e 313 do Availability.php).
 */
class AvailabilityUnavailabilityBoundaryTest extends TestCase
{
    private const DAY = '2026-08-26';

    private function availability(): Availability
    {
        require_once APPPATH . 'libraries/Availability.php';

        return (new ReflectionClass(Availability::class))->newInstanceWithoutConstructor();
    }

    private function period(string $start, string $end): array
    {
        return ['start' => new DateTime(self::DAY . ' ' . $start), 'end' => new DateTime(self::DAY . ' ' . $end)];
    }

    private function event(string $start, string $end): array
    {
        return ['start_datetime' => self::DAY . ' ' . $start . ':00', 'end_datetime' => self::DAY . ' ' . $end . ':00'];
    }

    /** Tempo livre efetivo: descarta fatias vazias/invertidas e ordena por inicio. */
    private function free(array $periods): array
    {
        $free = [];
        foreach ($periods as $p) {
            if ($p['start'] < $p['end']) {
                $free[] = $p['start']->format('H:i') . '-' . $p['end']->format('H:i');
            }
        }
        sort($free);

        return $free;
    }

    public static function boundaryProvider(): array
    {
        return [
            'evento termina exatamente no inicio do periodo (so encosta)' => ['08:00', '09:00', ['09:00-17:00']],
            'evento comeca exatamente no fim do periodo (so encosta)' => ['17:00', '18:00', ['09:00-17:00']],
            'evento comeca exatamente no inicio e termina dentro' => ['09:00', '10:00', ['10:00-17:00']],
            'evento comeca dentro e termina exatamente no fim' => ['16:00', '17:00', ['09:00-16:00']],
            'evento igual ao periodo' => ['09:00', '17:00', []],
            'evento maior que o periodo' => ['08:00', '18:00', []],
            'evento totalmente antes do periodo' => ['06:00', '07:00', ['09:00-17:00']],
            'evento totalmente depois do periodo' => ['18:00', '19:00', ['09:00-17:00']],
            'evento estritamente dentro' => ['12:00', '13:00', ['09:00-12:00', '13:00-17:00']],
            'evento de 1 minuto no inicio' => ['09:00', '09:01', ['09:01-17:00']],
            'evento de 1 minuto no fim' => ['16:59', '17:00', ['09:00-16:59']],
            'evento comeca 1 minuto antes do periodo' => ['08:59', '09:30', ['09:30-17:00']],
            'evento termina 1 minuto depois do periodo' => ['16:30', '17:01', ['09:00-16:30']],
        ];
    }

    #[\PHPUnit\Framework\Attributes\DataProvider('boundaryProvider')]
    public function testFreeTimeAfterRemovingOneEvent(string $start, string $end, array $expected): void
    {
        $result = $this->availability()->remove_unavailability_events(
            [$this->period('09:00', '17:00')],
            [$this->event($start, $end)],
        );

        $this->assertSame($expected, $this->free($result));
    }

    public function testEventSpanningTwoPeriodsTrimsBoth(): void
    {
        $periods = [$this->period('09:00', '12:00'), $this->period('13:00', '17:00')];

        $result = $this->availability()->remove_unavailability_events($periods, [$this->event('11:00', '14:00')]);

        $this->assertSame(['09:00-11:00', '14:00-17:00'], $this->free($result));
    }

    public function testTwoEventsInTheSamePeriodAreBothRemoved(): void
    {
        $events = [$this->event('10:00', '11:00'), $this->event('13:00', '14:00')];

        $result = $this->availability()->remove_unavailability_events([$this->period('09:00', '17:00')], $events);

        $this->assertSame(['09:00-10:00', '11:00-13:00', '14:00-17:00'], $this->free($result));
    }

    public function testEmptyEventListKeepsPeriodsUntouched(): void
    {
        $result = $this->availability()->remove_unavailability_events([$this->period('09:00', '17:00')], []);

        $this->assertSame(['09:00-17:00'], $this->free($result));
    }
}
