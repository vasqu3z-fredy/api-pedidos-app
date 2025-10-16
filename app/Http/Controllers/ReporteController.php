<?php

namespace App\Http\Controllers;

use App\Models\Pedido;
use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReporteController extends Controller
{
    /**
     * 1) Insertar 5+ registros
     * Ya lo hace el seeder. Este endpoint vuelve a correr el seeder si lo necesitas.
     */
    public function seedAgain()
    {
        // warning: esto borra y recrea la BD
        \Artisan::call('migrate:fresh', ['--seed' => true]);
        return response()->json(['ok' => true, 'message' => 'Base de datos reiniciada y sembrada.']);
    }

    /**
     * 2) Recupera todos los pedidos del usuario con ID 2.
     */
    public function pedidosUsuario2()
    {
        $pedidos = Pedido::where('id_usuario', 2)->get();
        return response()->json($pedidos);
    }

    /**
     * 3) Información detallada de pedidos con nombre y correo del usuario.
     * Incluimos relación para evitar N+1 (eager loading).
     */
    public function pedidosConUsuario()
    {
        $pedidos = Pedido::with(['usuario:id,nombre,correo'])
            ->get()
            ->map(function ($p) {
                return [
                    'pedido_id' => $p->id,
                    'producto'  => $p->producto,
                    'cantidad'  => $p->cantidad,
                    'total'     => $p->total,
                    'usuario'   => [
                        'id'     => $p->usuario->id,
                        'nombre' => $p->usuario->nombre,
                        'correo' => $p->usuario->correo,
                    ],
                ];
            });

        return response()->json($pedidos);
    }

    /**
     * 4) Pedidos con total entre $100 y $250.
     */
    public function pedidosEntre100y250()
    {
        $pedidos = Pedido::whereBetween('total', [100, 250])->get();
        return response()->json($pedidos);
    }

    /**
     * 5) Usuarios cuyos nombres comienzan con "R".
     */
    public function usuariosEmpiezanConR()
    {
        $usuarios = Usuario::where('nombre', 'like', 'R%')->get();
        return response()->json($usuarios);
    }

    /**
     * 6) Total de registros en pedidos para el usuario con ID 5.
     */
    public function totalPedidosUsuario5()
    {
        $total = Pedido::where('id_usuario', 5)->count();
        return response()->json(['usuario_id' => 5, 'total_pedidos' => $total]);
    }

    /**
     * 7) Pedidos + info de usuario, ordenados por total DESC.
     */
    public function pedidosOrdenadosPorTotalDesc()
    {
        $rows = Pedido::with('usuario:id,nombre,correo')
            ->orderByDesc('total')
            ->get();

        return response()->json($rows->map(fn ($p) => [
            'pedido_id' => $p->id,
            'producto'  => $p->producto,
            'cantidad'  => $p->cantidad,
            'total'     => $p->total,
            'usuario'   => [
                'id'     => $p->usuario->id,
                'nombre' => $p->usuario->nombre,
                'correo' => $p->usuario->correo,
            ],
        ]));
    }

    /**
     * 8) Suma total del campo "total" en pedidos.
     */
    public function sumaTotalPedidos()
    {
        $suma = Pedido::sum('total');
        return response()->json(['suma_total' => $suma]);
    }

    /**
     * 9) Pedido más económico con el nombre del usuario.
     */
    public function pedidoMasBarato()
    {
        $pedido = Pedido::with('usuario:id,nombre')
            ->orderBy('total', 'asc')
            ->first();

        if (!$pedido) {
            return response()->json(['message' => 'No hay pedidos'], 404);
        }

        return response()->json([
            'pedido_id'   => $pedido->id,
            'producto'    => $pedido->producto,
            'cantidad'    => $pedido->cantidad,
            'total'       => $pedido->total,
            'usuario_id'  => $pedido->usuario->id,
            'usuario_nom' => $pedido->usuario->nombre,
        ]);
    }

    /**
     * 10) Producto, cantidad y total de cada pedido, agrupados por usuario.
     * Devolvemos una estructura agrupada (clave = usuario_id).
     */
    public function pedidosAgrupadosPorUsuario()
    {
        $pedidos = Pedido::with('usuario:id,nombre')
            ->get()
            ->groupBy('id_usuario')
            ->map(function ($group) {
                return [
                    'usuario' => [
                        'id'     => $group->first()->usuario->id,
                        'nombre' => $group->first()->usuario->nombre,
                    ],
                    'pedidos' => $group->map(fn ($p) => [
                        'producto' => $p->producto,
                        'cantidad' => $p->cantidad,
                        'total'    => $p->total,
                    ])->values(),
                ];
            })
            ->values();

        return response()->json($pedidos);
    }
}
