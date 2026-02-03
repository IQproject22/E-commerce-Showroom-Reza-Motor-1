@extends('second')

@section('title', 'Inbox Percakapan')

@section('styles')
<style>
    .marketing-inbox .card-header { background-color: #f7f9fc; border-bottom: 2px solid #dee2e6; }
    .marketing-inbox .list-group-item { transition: background-color 0.2s ease; border-left: 4px solid transparent; }
    .marketing-inbox .list-group-item:hover { background-color: #f8f9fa; }
    .marketing-inbox .list-group-item.unread { font-weight: bold; border-left-color: #0d6efd; }
    .marketing-inbox .avatar { width: 45px; height: 45px; background: #6c757d; color: white; display: flex; align-items: center; justify-content: center; border-radius: 50%; font-weight: bold; }
</style>
@endsection

@section('content')
<div class="container py-4">
    <div class="card shadow-sm marketing-inbox">
        <div class="card-header">
            <h4 class="mb-0"><i class="bi bi-chat-left-text-fill me-2"></i>Inbox Percakapan</h4>
        </div>
        <div class="card-body p-0">
            @if($conversations->count() > 0)
                <div class="list-group list-group-flush">
                    @foreach($conversations as $conversation)
                        @php
                            $customer = $conversation->customer;
                            $unreadCount = $conversation->unreadMessagesCount(Auth::id());
                        @endphp
                        <a href="{{ route('chat.show', $conversation) }}" class="list-group-item list-group-item-action p-3 {{ $unreadCount > 0 ? 'unread' : '' }}">
                            <div class="d-flex align-items-center">
                                {{-- <div class="avatar me-3">{{ strtoupper(substr($customer->name, 0, 1)) }}</div> --}}
                                <div class="flex-grow-1">
                                    <h6 class="mb-0">{{ $customer->name }}</h6>
                                    <small class="text-muted">{{ $customer->email }}</small>
                                </div>
                                <div class="text-end" style="min-width: 150px;">
                                    <div class="text-truncate" title="{{ $conversation->modelmobil->brandmobil->nama }} {{ $conversation->modelmobil->nama }}">
                                        {{ $conversation->modelmobil->brandmobil->nama }} {{ $conversation->modelmobil->nama }}
                                    </div>
                                    <small class="text-muted">{{ $conversation->updated_at->diffForHumans() }}</small>
                                </div>
                                @if($unreadCount > 0)
                                    <div class="ms-3"><span class="badge bg-primary rounded-pill">{{ $unreadCount }}</span></div>
                                @endif
                            </div>
                        </a>
                    @endforeach
                </div>
            @else
                <div class="text-center p-5 text-muted">Belum ada percakapan.</div>
            @endif
        </div>
    </div>
</div>
@endsection
