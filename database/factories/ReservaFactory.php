<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Reserva;
use App\Models\User;
use App\Models\Pista;
use Carbon\Carbon;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Reserva>
 */
class ReservaFactory extends Factory
{

	protected $model = Reserva::class;
    
	/**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // Selecciono un usuario random existente o creo uno nuevo si no hay usuarios
        $user = User::inRandomOrder()->first() ?? User::factory()->create();

        // Selecciono una pista random existente o crea una nueva si no hay pistas
        $pista = Pista::inRandomOrder()->first() ?? Pista::factory()->create();

		// Obtengo los horarios de apertura y cierre de la pista
		$horario = $pista->horarios()->inRandomOrder()->first();

		// Si no hay horarios, creo uno nuevo aleatorio
		if (!$horario) {
			$horario = $pista->horarios()->create([
				'hora_apertura' => Carbon::now()->startOfDay()->addHours($this->faker->numberBetween(5, 10))->format('H:i'),
				'hora_cierre' => Carbon::now()->startOfDay()->addHours($this->faker->numberBetween(18, 23))->format('H:i'),
				'dia_semana' => $this->faker->numberBetween(0, 6),
			]);

		}
		
		// Si hay fechas de cierre, la reserva no puede ser en un día cerrado
		if ($pista->cierres()->exists()) {
			$fechasCierre = $pista->cierres()->pluck('fecha_cierre')->toArray();
		}else {
			$fechasCierre = [];
		}

		// Genero una fecha de reserva aleatoria
		// y me aseguro de que no sea un día cerrado
		// también debe ser el día de la semana correspondiente al horario
		$diaSemanaDB       = $horario->dia_semana;
		$diaSemanaCarbon   = ($diaSemanaDB + 1) % 7;  

		$fechasPermitidas = [];
		$inicio = Carbon::create(2025, 1, 1);
		$fin    = Carbon::create(2025, 12, 31);

		for ($d = $inicio->copy(); $d->lte($fin); $d->addDay()) {
			if ($d->dayOfWeek === $diaSemanaCarbon
				&& ! in_array($d->toDateString(), $fechasCierre)
			) {
				$fechasPermitidas[] = $d->toDateString();
			}
		}

		if (empty($fechasPermitidas)) {
			throw new \Exception("No hay fechas disponibles para el día de la semana $diaSemanaDB");
		}

		$fechaAleatoria = $this->faker->randomElement($fechasPermitidas);
		$fechaReserva   = Carbon::createFromFormat('Y-m-d', $fechaAleatoria);

		//Usando el primer tramo de horario disponible de la pista
		// Obtengo la hora de apertura y cierre
		$apertura = Carbon::parse($horario->hora_apertura);
		$cierre = Carbon::parse($horario->hora_cierre);

		// Calculo el total de minutos entre apertura y cierre
		$totalMinutos = $apertura->diffInMinutes($cierre);

        // Cuántos slots completos caben en el total de minutos
        $slots = intdiv($totalMinutos, $pista->duracion_reserva);

        // Elige un slot al azar
        $n = $this->faker->numberBetween(0, $slots - 1);

        // Calcula hora de inicio y fin
        $horaInicio = $apertura->copy()->addMinutes($n * $pista->duracion_reserva);
        $horaFin    = $horaInicio->copy()->addMinutes($pista->duracion_reserva);

        return [
            'user_id' => $user->id,
            'pista_id' => $pista->id,
            'fecha_reserva' => $fechaReserva->format('Y-m-d'),
            'hora_inicio' => $horaInicio->format('H:i:s'),
            'hora_fin' => $horaFin->format('H:i:s'),
            'tipo_partido' => $this->faker->randomElement(['individual', 'dobles']),
			'cancelada' => 0,
        ];
    }
}
