<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Columnas de 10 caracteres en las que la conversación guarda respuestas
     * más largas (por ejemplo "Para una conocida", "Identificar las violencias"
     * o "Salir Sección"). Con MySQL en modo estricto el update falla con
     * "Data too long for column" y la conversación se queda atorada.
     */
    private array $columnas = [
        'orientacionNecesitas',
        'QuieresSaberSituacionRiesgo',
        'QuieresSabernecesitarServicioEmergencia',
        'AquiTengoOpcionesParaTi',
        'AlgunaVezHanEmpujadoGolpeadoAgreFisicamente',
        'HasSentidoMiedoSobreTuSeguridad',
        'HasTenidoLesionesFisicas',
        'TuParejaFamiliarAlguienCercanoObligadoEnganadoConsumas',
        'AlguienCercanoCriticaMenospreciaBurla',
        'SientesAlguienTuVidaLimitaTusDesiciones',
    ];

    public function up(): void
    {
        Schema::table('chats', function (Blueprint $table) {
            foreach ($this->columnas as $columna) {
                $table->string($columna)->nullable()->change();
            }

            // Respuestas que la conversación ya guarda pero que no tenían columna.
            $table->string('QuieresSaberCasoHeridaLesion', 20)->nullable()->after('QuieresSabernecesitarServicioEmergencia');
            $table->string('QuieresSaberqueHacerHeridaLesion', 20)->nullable()->after('TuParejaFamiliarAlguienCercanoObligadoEnganadoConsumas');
        });
    }

    public function down(): void
    {
        Schema::table('chats', function (Blueprint $table) {
            $table->dropColumn(['QuieresSaberCasoHeridaLesion', 'QuieresSaberqueHacerHeridaLesion']);

            foreach ($this->columnas as $columna) {
                $table->string($columna, 10)->nullable()->change();
            }
        });
    }
};
