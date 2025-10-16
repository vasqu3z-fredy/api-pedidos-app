<?php

namespace Database\Seeders;

use App\Models\Usuario;
use App\Models\Pedido;
use Illuminate\Database\Seeder;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        // Creamos 5 usuarios específicos para IDs estables y pruebas
        $usuarios = collect([
            ['nombre' => 'Rosa Martínez',  'correo' => 'rosa@example.com',    'telefono' => '2555-1002'],
            ['nombre' => 'Ana Torres',     'correo' => 'ana@example.com',     'telefono' => '2555-1003'],
            ['nombre' => 'Pedro García',   'correo' => 'pedro@example.com',   'telefono' => '2555-1004'],
            ['nombre' => 'Raúl Hernández', 'correo' => 'raul@example.com',    'telefono' => '2555-1005'],
            ['nombre' => 'Ricardo López',  'correo' => 'ricardo@example.com', 'telefono' => '2555-1001'],
        ])->map(fn ($u) => Usuario::create($u));

        // Pedidos manuales (≥5) referenciando usuarios existentes
        $dataPedidos = [
            ['producto' => 'Laptop',    'cantidad' => 1, 'total' => 1200.00, 'id_usuario' => $usuarios[0]->id], // Ricardo
            ['producto' => 'Mouse',     'cantidad' => 2, 'total' =>  60.00,  'id_usuario' => $usuarios[1]->id], // Rosa
            ['producto' => 'Monitor',   'cantidad' => 1, 'total' => 220.00,  'id_usuario' => $usuarios[2]->id], // Ana
            ['producto' => 'Teclado',   'cantidad' => 1, 'total' => 110.00,  'id_usuario' => $usuarios[3]->id], // Pedro
            ['producto' => 'Audífonos', 'cantidad' => 3, 'total' => 210.00,  'id_usuario' => $usuarios[4]->id], // Raúl
            // extra
            ['producto' => 'Mouse',     'cantidad' => 1, 'total' =>  30.00,  'id_usuario' => $usuarios[4]->id], // barato
        ];
        foreach ($dataPedidos as $p) {
            Pedido::create($p);
        }

    
    }
}
