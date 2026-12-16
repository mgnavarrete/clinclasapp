<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Sesiones hechas que no se cobran en el pago del mes:
 * 'realizada-pagada' (pagada por adelantado) y 'realizada-sin-costo'.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE `EstadosSesiones` MODIFY COLUMN `estado` ENUM('pendiente','cancelada','realizada','no avisó','realizada-pagada','realizada-sin-costo') NOT NULL");
    }

    public function down(): void
    {
        DB::statement("UPDATE `EstadosSesiones` SET `estado` = 'realizada' WHERE `estado` IN ('realizada-pagada','realizada-sin-costo')");
        DB::statement("ALTER TABLE `EstadosSesiones` MODIFY COLUMN `estado` ENUM('pendiente','cancelada','realizada','no avisó') NOT NULL");
    }
};
