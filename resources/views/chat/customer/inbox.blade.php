@extends('template')

@section('title', 'Inbox Chat Anda')

@section('styles')
<style>
    .conversation-card { border: 1px solid #ddd; border-radius: 10px; margin-bottom: 15px; transition: all 0.3s; cursor: pointer; background: white; }
    .conversation-card:hover { box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
    .conversation-card.unread { border-left: 4px solid #007bff; }
</style>
@endsection

@section('content')
<div class="container py-4">
    <div class="customer-inbox">
        <h2><i class="bi bi-chat-dots"></i> Inbox Chat Anda</h2>
        <hr>
        @forelse($conversations as $conversation)
            @php
                $marketing = $conversation->marketing;
                $unreadCount = $conversation->unreadMessagesCount(Auth::id());
            @endphp
            <div class="conversation-card {{ $unreadCount > 0 ? 'unread' : '' }}" onclick="window.location.href='{{ route('chat.show', $conversation) }}'">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h5 class="card-title">Chat dengan {{ $marketing->nama }}</h5>
                            <p class="card-text text-muted">{{ $conversation->modelmobil->brandmobil->nama }} {{ $conversation->modelmobil->nama }}</p>
                        </div>
                        <div class="text-end">
                            <small>{{ $conversation->updated_at->diffForHumans() }}</small>
                            @if($unreadCount > 0) <span class="badge bg-primary ms-2">{{ $unreadCount }}</span> @endif
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <p>Anda belum memiliki percakapan.</p>
        @endforelse
    </div>
</div>
@endsection
