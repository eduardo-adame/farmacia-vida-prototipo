@extends('layouts.app')
@section('title', 'Panel de Inicio')

@section('content')
<div class="mb-4">
    <h4 class="mb-1" style="font-family: 'Outfit', sans-serif; font-weight: normal;">
        ¡Hola, <span class="fw-bold">{{ auth()->user()->nombre_completo }}</span>!
    </h4>
    <p style="font-size:13px;color:var(--color-text-muted);margin:0;text-transform:capitalize;">
        {{ now()->isoFormat('dddd, D [de] MMMM [de] YYYY') }}
    </p>
</div>

<div class="row g-3 mb-4">
    @if(in_array(auth()->user()->rol, ['dueno', 'vendedor']))
    <div class="col-sm-6 col-xl-3">
        <div class="card p-4">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div style="font-size:11px;text-transform:uppercase;letter-spacing:0.07em;color:var(--color-text-muted);font-weight:600;margin-bottom:6px;">Ventas hoy</div>
                    <div style="font-size:26px;font-weight:700;font-family:'Outfit',sans-serif;line-height:1;">${{ number_format($ventasHoy, 2) }}</div>
                    <div style="font-size:11px;color:var(--color-text-muted);margin-top:4px;">{{ $totalVentasHoy }} {{ $totalVentasHoy === 1 ? 'venta' : 'ventas' }}</div>
                </div>
                <div style="width:40px;height:40px;background:#F0FDFA;border-radius:10px;display:flex;align-items:center;justify-content:center;">
                    <i data-lucide="dollar-sign" style="width:20px;height:20px;color:var(--color-accent);"></i>
                </div>
            </div>
        </div>
    </div>
    @else
    <div class="col-sm-6 col-xl-3">
        <div class="card p-4">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div style="font-size:11px;text-transform:uppercase;letter-spacing:0.07em;color:var(--color-text-muted);font-weight:600;margin-bottom:6px;">Categorías</div>
                    <div style="font-size:26px;font-weight:700;font-family:'Outfit',sans-serif;line-height:1;">{{ $totalCategorias }}</div>
                </div>
                <div style="width:40px;height:40px;background:#EFF6FF;border-radius:10px;display:flex;align-items:center;justify-content:center;">
                    <i data-lucide="tags" style="width:20px;height:20px;color:#2563EB;"></i>
                </div>
            </div>
        </div>
    </div>
    @endif

    <div class="col-sm-6 col-xl-3">
        <div class="card p-4">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div style="font-size:11px;text-transform:uppercase;letter-spacing:0.07em;color:var(--color-text-muted);font-weight:600;margin-bottom:6px;">Productos activos</div>
                    <div style="font-size:26px;font-weight:700;font-family:'Outfit',sans-serif;line-height:1;">{{ $totalProductos }}</div>
                </div>
                <div style="width:40px;height:40px;background:#F0FDFA;border-radius:10px;display:flex;align-items:center;justify-content:center;">
                    <i data-lucide="package" style="width:20px;height:20px;color:var(--color-accent);"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card p-4">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div style="font-size:11px;text-transform:uppercase;letter-spacing:0.07em;color:var(--color-text-muted);font-weight:600;margin-bottom:6px;">Stock crítico</div>
                    <div style="font-size:26px;font-weight:700;font-family:'Outfit',sans-serif;line-height:1;color:var(--color-danger);">{{ $totalStockCritico }}</div>
                </div>
                <div style="width:40px;height:40px;background:#FFF1F2;border-radius:10px;display:flex;align-items:center;justify-content:center;">
                    <i data-lucide="alert-triangle" style="width:20px;height:20px;color:var(--color-danger);"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-3">
        <div class="card p-4">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div style="font-size:11px;text-transform:uppercase;letter-spacing:0.07em;color:var(--color-text-muted);font-weight:600;margin-bottom:6px;">Lotes por vencer</div>
                    <div style="font-size:26px;font-weight:700;font-family:'Outfit',sans-serif;line-height:1;color:var(--color-warning);">{{ $totalLotesPorVencer }}</div>
                </div>
                <div style="width:40px;height:40px;background:#FFFBEB;border-radius:10px;display:flex;align-items:center;justify-content:center;">
                    <i data-lucide="calendar-clock" style="width:20px;height:20px;color:var(--color-warning);"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="d-flex gap-2 flex-wrap mb-4">
    @if(in_array(auth()->user()->rol, ['dueno', 'vendedor']))
    <a href="{{ route('ventas.index') }}" class="btn btn-accent d-inline-flex align-items-center gap-2"
       style="font-size:13px;font-weight:600;border-radius:8px;padding:9px 16px;">
        <i data-lucide="shopping-cart" style="width:16px;height:16px;"></i>
        Nueva venta
    </a>
    @endif
    <a href="{{ route('productos.index') }}" class="btn btn-outline-secondary d-inline-flex align-items-center gap-2"
       style="font-size:13px;font-weight:600;border-radius:8px;padding:9px 16px;">
        <i data-lucide="package-search" style="width:16px;height:16px;"></i>
        Ver inventario
    </a>
    @if(auth()->user()->rol === 'dueno')
    <a href="{{ route('productos.create') }}" class="btn btn-outline-secondary d-inline-flex align-items-center gap-2"
       style="font-size:13px;font-weight:600;border-radius:8px;padding:9px 16px;">
        <i data-lucide="plus" style="width:16px;height:16px;"></i>
        Nuevo producto
    </a>
    @endif
    <a href="{{ route('categorias.index') }}" class="btn btn-outline-secondary d-inline-flex align-items-center gap-2"
       style="font-size:13px;font-weight:600;border-radius:8px;padding:9px 16px;">
        <i data-lucide="tags" style="width:16px;height:16px;"></i>
        Categorías
    </a>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-6">
        <div class="card p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <div style="font-size:15px;font-weight:700;font-family:'Outfit',sans-serif;">Stock crítico</div>
                    <div style="font-size:12px;color:var(--color-text-muted);">Productos en o por debajo del mínimo</div>
                </div>
                <i data-lucide="alert-circle" style="width:18px;height:18px;color:var(--color-danger);"></i>
            </div>

            @if($stockCritico->isEmpty())
                <p style="font-size:13px;color:var(--color-text-muted);margin:0;">No hay productos en stock crítico.</p>
            @else
                <div class="d-flex flex-column gap-2">
                    @foreach($stockCritico as $producto)
                    <a href="{{ route('productos.show', $producto->id) }}"
                       class="d-flex justify-content-between align-items-center text-decoration-none p-2 rounded"
                       style="background:#FAFAFA;color:inherit;">
                        <div>
                            <div style="font-size:13.5px;font-weight:600;">{{ $producto->nombre }}</div>
                            <div style="font-size:12px;color:var(--color-text-muted);">{{ $producto->categoria->nombre ?? 'Sin categoría' }}</div>
                        </div>
                        <span class="badge" style="background:#FFF1F2;color:var(--color-danger);font-size:12px;">
                            {{ $producto->stock_total }} / mín. {{ $producto->stock_minimo }}
                        </span>
                    </a>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <div style="font-size:15px;font-weight:700;font-family:'Outfit',sans-serif;">Próximos vencimientos</div>
                    <div style="font-size:12px;color:var(--color-text-muted);">Lotes con existencias en los próximos 30 días</div>
                </div>
                <i data-lucide="calendar-clock" style="width:18px;height:18px;color:var(--color-warning);"></i>
            </div>

            @if($lotesProximosAVencer->isEmpty())
                <p style="font-size:13px;color:var(--color-text-muted);margin:0;">No hay lotes próximos a vencer.</p>
            @else
                <div class="d-flex flex-column gap-2">
                    @foreach($lotesProximosAVencer as $lote)
                    <a href="{{ route('productos.show', $lote->producto_id) }}"
                       class="d-flex justify-content-between align-items-center text-decoration-none p-2 rounded"
                       style="background:#FAFAFA;color:inherit;">
                        <div>
                            <div style="font-size:13.5px;font-weight:600;">{{ $lote->producto->nombre ?? 'Producto' }}</div>
                            <div style="font-size:12px;color:var(--color-text-muted);">Lote {{ $lote->numero_lote }} · {{ $lote->cantidad }} unidades</div>
                        </div>
                        <span class="badge" style="background:#FFFBEB;color:#B45309;font-size:12px;">
                            {{ $lote->fecha_vencimiento->format('d/m/Y') }}
                        </span>
                    </a>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>

@if(in_array(auth()->user()->rol, ['dueno', 'vendedor']))
<div class="card p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <div style="font-size:15px;font-weight:700;font-family:'Outfit',sans-serif;">Últimas ventas</div>
            <div style="font-size:12px;color:var(--color-text-muted);">Movimientos recientes del punto de venta</div>
        </div>
        <a href="{{ route('ventas.historial') }}" class="btn btn-sm btn-outline-secondary">Ver historial</a>
    </div>

    @if($ultimasVentas->isEmpty())
        <p style="font-size:13px;color:var(--color-text-muted);margin:0;">Todavía no hay ventas registradas.</p>
    @else
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>Folio</th>
                        <th>Fecha</th>
                        <th>Vendedor</th>
                        <th class="text-end">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($ultimasVentas as $venta)
                    <tr>
                        <td><a href="{{ route('ventas.show', $venta->id) }}" style="color:var(--color-accent);font-weight:600;">{{ $venta->folio }}</a></td>
                        <td>{{ $venta->fecha_hora->format('d/m/Y H:i') }}</td>
                        <td>{{ $venta->vendedor->nombre_completo ?? '—' }}</td>
                        <td class="text-end">${{ number_format($venta->total, 2) }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endif
@endsection
