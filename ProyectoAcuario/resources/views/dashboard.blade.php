@extends('layouts.app')
@section('title', 'Mi Panel')
@section('content')
<div class="container py-5">
    <h2 class="fw-bold mb-4">Panel de Usuario</h2>
    <div class="alert alert-info">Aquí irán tus reservas, historial y configuración. Protegido por <code>auth</code> middleware.</div>
    <a href="{{ route('home') }}" class="btn btn-primary">← Volver al inicio</a>
</div>
@endsection