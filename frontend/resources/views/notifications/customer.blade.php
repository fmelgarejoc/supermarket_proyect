@extends('layouts.app')

@section('title', 'Notificaciones del Cliente')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="fas fa-bell me-2"></i>Notificaciones de {{ $customer['full_name'] ?? $customer['name'] . ' ' . $customer['last_name'] }}</h1>
    <a href="/notifications" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-1"></i>Volver
    </a>
</div>

<div class="card">
    <div class="card-body">
        @if(isset($notifications) && count($notifications) > 0)
            <div class="list-group">
                @foreach($notifications as $notification)
                    <div class="list-group-item">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h5 class="mb-1">
                                    <span class="badge {{ $notification['notification_type'] == 'email' ? 'bg-primary' : 'bg-success' }}">
                                        {{ $notification['notification_type'] }}
                                    </span>
                                    {{ $notification['subject'] }}
                                </h5>
                                <p class="mb-1">{{ $notification['content'] }}</p>
                                <small class="text-muted">
                                    <i class="fas fa-calendar me-1"></i>
                                    {{ \Carbon\Carbon::parse($notification['created_at'])->format('d/m/Y H:i') }}
                                </small>
                            </div>
                            <span class="badge {{ $notification['status'] == 'sent' ? 'bg-success' : 'bg-warning' }}">
                                {{ $notification['status'] }}
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-center text-muted py-4">
                <i class="fas fa-bell fa-3x d-block mb-2"></i>
                No hay notificaciones para este cliente
            </p>
        @endif
    </div>
</div>
@endsection