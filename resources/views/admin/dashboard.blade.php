@extends('admin.layouts.app')

@section('content')
<div class="content-card">
    <h1 class="page-title">Selamat Datang, {{ auth()->user()->name }}</h1>
    <p class="page-subtitle">Panel Pengelolaan Konten Resmi Balai K3 Medan</p>

    <div style="background-color: var(--color-slate-light); border-left: 4px solid var(--color-primary); padding: 1rem 1.25rem; border-radius: 4px; margin-top: 1rem;">
        <p style="font-size: 0.9rem; color: var(--color-slate-dark); line-height: 1.5;">
            Anda masuk sebagai <strong>{{ auth()->user()->role }}</strong>. Fondasi autentikasi dan otorisasi peran CMS telah aktif.
        </p>
    </div>
</div>
@endsection
