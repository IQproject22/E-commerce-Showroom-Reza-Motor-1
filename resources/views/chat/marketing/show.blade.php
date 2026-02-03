@extends('second')

@section('title', 'Ruang Chat')

@section('styles')
    {{-- Memuat SweetAlert2 --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <style>
        body {
            background-color: #f8f9fa;
        }

        .chat-container {
            display: flex;
            flex-direction: column;
            height: calc(100vh - 110px);
            background: #fff;
            border-radius: 0.5rem;
            border: 1px solid #e9ecef;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            overflow: hidden;
        }

        .chat-header {
            padding: 1rem 1.5rem;
            border-bottom: 1px solid #e9ecef;
            background: #fdfdfd;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-shrink: 0;
        }


        .chat-messages {
            flex: 1;
            padding: 1.5rem;
            overflow-y: auto;
            background-color: #f1f3f5;
            display: flex;
            flex-direction: column;
        }


        .message {
            display: flex;
            margin-bottom: 1rem;
            align-items: center;
            gap: 10px;
            max-width: 80%;
            width: fit-content;
        }

        .message.other {
            align-self: flex-start;
            flex-direction: row;
        }

        .message.own {
            align-self: flex-end;
            flex-direction: row-reverse;
        }

        /* --- KONTEN BUBBLE --- */
        .message-content {
            padding: 0.75rem 1.25rem;
            border-radius: 1.25rem;
            word-wrap: break-word;
            position: relative;
            min-width: 50px;
        }

        .message-content p {
            margin-bottom: 0;
        }

        /* Warna Bubble */
        .message.other .message-content {
            background-color: #e9ecef;
            color: #212529;
            border-bottom-left-radius: 0.25rem;
        }

        .message.own .message-content {
            background-color: #0d6efd;
            color: white;
            border-bottom-right-radius: 0.25rem;
            text-align: left;
        }

        /* --- GAMBAR TIDAK AKAN RAKSASA LAGI --- */
        .message-attachment img,
        .message-attachment video {
            max-width: 100% !important;
            max-height: 250px;
            width: auto;
            border-radius: 0.5rem;
            margin-top: 0.5rem;
            display: block;
            object-fit: cover;
        }

        /* Link Dokumen */
        .message-attachment a.document-link {
            display: block;
            background: rgba(0, 0, 0, 0.1);
            padding: 0.5rem 0.75rem;
            border-radius: 0.5rem;
            margin-top: 0.5rem;
            text-decoration: none;
            color: inherit;
        }


        .btn-delete-msg {
            background: none;
            border: none;
            color: #dc3545;
            font-size: 14px;
            cursor: pointer;
            opacity: 0;
            transition: opacity 0.2s;
            padding: 5px;
        }

        /* Tampilkan tombol hapus saat hover pesan sendiri */
        .message.own:hover .btn-delete-msg {
            opacity: 1;
        }

        /* --- INPUT & PREVIEW --- */
        .chat-input {
            padding: 1rem 1.5rem;
            border-top: 1px solid #e9ecef;
            background: #fff;
            flex-shrink: 0;
        }

        #marketing-preview-container {
            display: none;
            padding: 10px 20px;
            background: #f1f3f5;
            border-top: 1px solid #e9ecef;
            text-align: left;
            position: relative;
        }

        #marketing-preview-img {
            max-height: 120px;
            border-radius: 8px;
            border: 2px solid #fff;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .btn-close-preview {
            position: absolute;
            top: 15px;
            left: 130px;
            background: red;
            color: white;
            border: none;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            cursor: pointer;
        }
    </style>
@endsection

@section('content')
    <div class="container-fluid py-3">
        <div class="chat-container">
            {{-- HEADER --}}
            <div class="chat-header">
                <div>
                    <h5 class="mb-0 fw-bold">{{ $conversation->customer->username }} (customer)</h5>
                    <p class="mb-0 text-muted small"><a
                            href="mailto:{{ $conversation->customer->username }}">{{ $conversation->customer->email }}</a>
                    </p>
                </div>
                <div class="text-end">
                    <h6 class="mb-0">{{ $conversation->modelmobil->brandmobil->nama }}
                        {{ $conversation->modelmobil->nama }}</h6>
                    <a href="{{ route('stok.index') }}" class="text-muted small" target="_blank">Lihat Detail Mobil <i
                            class="bi bi-box-arrow-up-right"></i></a>
                </div>
            </div>

            {{-- BODY PESAN --}}
            <div class="chat-messages" id="chatMessages">
                @forelse($messages as $message)
                    <div class="message {{ $message->sender_id == Auth::id() ? 'own' : 'other' }}">

                        {{-- 1. BUBBLE PESAN --}}
                        <div class="message-content">
                            @if ($message->content)
                                <p>{!! nl2br(e($message->content)) !!}</p>
                            @endif

                            @if ($message->file_url)
                                <div class="message-attachment">
                                    @if ($message->isImage())
                                        <a href="{{ $message->file_url }}" target="_blank">
                                            <img src="{{ $message->file_url }}" alt="Image">
                                        </a>
                                    @elseif($message->isVideo())
                                        <video src="{{ $message->file_url }}" controls></video>
                                    @elseif($message->isDocument())
                                        <a href="{{ $message->file_url }}" class="document-link" download>
                                            <i class="bi bi-file-earmark-arrow-down"></i> {{ $message->file_name }}
                                            <small class="d-block text-muted">{{ $message->formatted_file_size }}</small>
                                        </a>
                                    @endif
                                </div>
                            @endif
                        </div>

                        {{-- 2. TOMBOL HAPUS (DI LUAR) --}}
                        @if ($message->sender_id == Auth::id())
                            <form id="form-delete-{{ $message->id }}" action="{{ route('chat.message.destroy', $message->id) }}" method="POST" style="display:inline;">
                                @csrf @method('DELETE')
                                <button type="button" class="btn-delete-msg" onclick="confirmDeleteMessage({{ $message->id }})" title="Hapus">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                        @endif

                    </div>
                @empty
                    <div class="text-center text-muted mt-5">
                        <p>Belum ada pesan.</p>
                    </div>
                @endforelse
            </div>

            {{-- PREVIEW CONTAINER --}}
            <div id="marketing-preview-container">
                <img id="marketing-preview-img" src="" alt="">
                <button type="button" class="btn-close-preview" onclick="clearMarketingPreview()">×</button>
                <div class="small text-muted mt-1 ms-1">Foto akan dikirim</div>
            </div>

            {{-- INPUT FORM --}}
            <div class="chat-input">
                <form action="{{ route('chat.store', $conversation) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="input-group">
                        <input type="text" name="content" class="form-control" placeholder="Ketik pesan..."
                            autocomplete="off">
                        <label class="btn btn-outline-secondary mb-0">
                            <i class="bi bi-paperclip"></i>
                            <input type="file" name="file" id="marketing-file" style="display: none;"
                                onchange="previewMarketing(this)">
                        </label>
                        <button type="submit" class="btn btn-primary"><i class="bi bi-send-fill"></i> Kirim</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    {{-- Memuat SweetAlert2 --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function scrollToBottom() {
            const chatMessages = document.getElementById('chatMessages');
            if (chatMessages) {
                chatMessages.scrollTop = chatMessages.scrollHeight;
            }
        }
        document.addEventListener('DOMContentLoaded', scrollToBottom);

        // --- KONFIRMASI HAPUS PESAN ---
        function confirmDeleteMessage(messageId) {
            Swal.fire({
                title: 'Hapus pesan ini?',
                text: "Pesan akan dihapus permanen.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('form-delete-' + messageId).submit();
                }
            })
        }

        // --- PREVIEW GAMBAR ---
        function previewMarketing(input) {
            const container = document.getElementById('marketing-preview-container');
            const img = document.getElementById('marketing-preview-img');
            const file = input.files[0];

            if (file && file.type.match('image.*')) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    img.src = e.target.result;
                    container.style.display = 'block';
                }
                reader.readAsDataURL(file);
            }
        }

        function clearMarketingPreview() {
            document.getElementById('marketing-file').value = '';
            document.getElementById('marketing-preview-container').style.display = 'none';
        }
    </script>
@endsection
