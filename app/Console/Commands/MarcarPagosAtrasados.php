<?php

namespace App\Console\Commands;

use App\Models\Pago;
use Illuminate\Console\Command;

class MarcarPagosAtrasados extends Command
{
    protected $signature = 'pagos:marcar-atrasados';

    protected $description = 'Marca como atrasados los pagos pendientes de hace dos meses o más';

    public function handle(): int
    {
        $n = Pago::marcarAtrasados();
        $this->info("Pagos marcados como atrasados: {$n}");

        return self::SUCCESS;
    }
}
