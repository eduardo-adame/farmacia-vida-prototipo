<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Lote;
use App\Models\Producto;

// Controlador que prepara los indicadores del panel de inventario.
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

        $totalProductos       = Producto::activos()->count();
        $totalCategorias      = Categoria::count();
        $totalStockCritico    = Producto::stockCritico()->count();
        $totalLotesPorVencer  = Lote::proximosAVencer(30)->count();
        $totalAlertas         = $totalStockCritico + $totalLotesPorVencer;

        return view('dashboard', compact(
            'stockCritico',
            'lotesProximosAVencer',
            'totalProductos',
            'totalCategorias',
            'totalStockCritico',
            'totalLotesPorVencer',
            'totalAlertas'
        ));
    }
}
