@extends('layouts.app')

@section('title', 'Notificaciones')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1><i class="fas fa-bell me-2"></i>Notificaciones</h1>
    <div>
        <a href="/notifications?status=pending" class="btn btn-warning">
            <i class="fas fa-clock me-1"></i>Pendientes
        </a>
        <a href="/notifications?status=sent" class="btn btn-success">
            <i class="fas fa-check me-1"></i>Enviadas
        </a>
    </div>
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
                                    <span class="badge {{ $notification['notification_type'] == 'email' ? 'bg-primary' : ($notification['notification_type'] == 'sms' ? 'bg-success' : 'bg-warning') }}">
                                        {{ $notification['notification_type'] }}
                                    </span>
                                    {{ $notification['subject'] }}
                                </h5>
                                <p class="mb-1">{{ $notification['content'] }}</p>
                                <small class="text-muted">
                                    <i class="fas fa-user me-1"></i>
                                    {{ $notification['recipient_type'] }}: {{ $notification['recipient_id'] }}
                                    <span class="mx-2">|</span>
                                    <i class="fas fa-calendar me-1"></i>
                                    {{ \Carbon\Carbon::parse($notification['created_at'])->format('d/m/Y H:i') }}
                                </small>
                            </div>
                            <div>
                                <span class="badge {{ $notification['status'] == 'sent' ? 'bg-success' : 'bg-warning' }}">
                                    {{ $notification['status'] }}
                                </span>
                                @if($notification['reference_type'])
                                    <small class="text-muted d-block">
                                        Ref: {{ $notification['reference_type'] }}
                                    </small>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-center text-muted py-4">
                <i class="fas fa-bell fa-3x d-block mb-2"></i>
                No hay notificaciones registradas
            </p>
        @endif
    </div>
</div>
@endsection