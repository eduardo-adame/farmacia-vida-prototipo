<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Lote;
use App\Models\Producto;
use App\Models\Venta;

// Controlador que prepara los indicadores del panel principal.
class PanelController extends Controller
{
    public function index()
    {
        // Productos activos con existencias en o por debajo del mínimo.
        $stockCritico = Producto::stockCritico()
            ->with('categoria')
            ->orderBy('stock_total')
            ->limit(5)
            ->get();

        // Lotes con existencias que vencen dentro de los próximos 30 días.
        $lotesProximosAVencer = Lote::proximosAVencer(30)
            ->with('producto')
            ->orderBy('fecha_vencimiento')
            ->limit(5)
            ->get();

        // Ventas completadas del día.
        $ventasHoy = Venta::whereDate('fecha_hora', today())
            ->where('estado', 'completada')
            ->sum('total');
        $totalVentasHoy = Venta::whereDate('fecha_hora', today())
            ->where('estado', 'completada')
            ->count();
        $ultimasVentas = Venta::with('vendedor')
            ->orderByDesc('fecha_hora')
            ->limit(5)
            ->get();

        $totalProductos       = Producto::activos()->count();
        $totalCategorias      = Categoria::count();
        $totalStockCritico    = Producto::stockCritico()->count();
        $totalLotesPorVencer  = Lote::proximosAVencer(30)->count();
        $totalAlertas         = $totalStockCritico + $totalLotesPorVencer;

        return view('dashboard', compact(
            'stockCritico',
            'lotesProximosAVencer',
            'ventasHoy',
            'totalVentasHoy',
            'ultimasVentas',
            'totalProductos',
            'totalCategorias',
            'totalStockCritico',
            'totalLotesPorVencer',
            'totalAlertas'
        ));
    }
}
