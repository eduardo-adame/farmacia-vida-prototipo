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

<div class="card p-4" style="max-width: 720px;">
    <div class="d-flex align-items-center gap-3 mb-3">
        <div style="width:44px;height:44px;background:#F0FDFA;border-radius:12px;display:flex;align-items:center;justify-content:center;">
            <i data-lucide="shield-check" style="width:22px;height:22px;color:var(--color-accent);"></i>
        </div>
        <div>
            <div style="font-size:15px;font-weight:700;font-family:'Outfit',sans-serif;">Acceso al sistema</div>
            <div style="font-size:13px;color:var(--color-text-muted);">Sesión iniciada correctamente</div>
        </div>
    </div>

    <p style="font-size:13.5px;color:var(--color-text-muted);margin-bottom:12px;">
        Has iniciado sesión como <strong style="color:var(--color-text-main);">{{ ucfirst(auth()->user()->rol) }}</strong>.
        Desde este panel puedes administrar usuarios y cambiar tu contraseña.
    </p>

    @if(auth()->user()->rol === 'dueno')
    <a href="{{ route('usuarios.index') }}" class="btn btn-accent d-inline-flex align-items-center gap-2"
       style="font-size:13px;font-weight:600;border-radius:8px;padding:9px 16px;">
        <i data-lucide="users" style="width:16px;height:16px;"></i>
        Gestionar usuarios
    </a>
    @endif
</div>
@endsection
