@extends('template')

@section('title', 'Chat')

{{-- Pastikan SweetAlert dimuat (jika di template belum ada) --}}
@section('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <style>
        /* --- STRUKTUR UTAMA --- */
        .chat-container { display: flex; flex-direction: column; height: 80vh; }
        .chat-header-customer { padding: 1rem; background: #f8f9fa; border: 1px solid #dee2e6; border-bottom: none; border-radius: .5rem .5rem 0 0; }
        .chat-body { border: 1px solid #dee2e6; border-top: none; display: flex; flex-direction: column; flex-grow: 1; overflow: hidden; border-radius: 0 0 .5rem .5rem; }
        .chat-messages { flex: 1; padding: 1.5rem; overflow-y: auto; background-color: #f1f3f5; }

        /* --- STYLE PESAN & TOMBOL HAPUS --- */
        .message { display: flex; margin-bottom: 1rem; max-width: 85%; align-items: center; gap: 10px; }
        .message.own { margin-left: auto; flex-direction: row-reverse; } /* Pesan sendiri dibalik urutannya */

        .message-content { padding: .75rem 1rem; border-radius: 1rem; word-wrap: break-word; position: relative; max-width: 100%; }
        .message.own .message-content { background-color: #0d6efd; color: white; }
        .message.other .message-content { background-color: #fff; box-shadow: 0 1px 1px rgba(0, 0, 0, 0.05); }

        /* Tombol Hapus (Tong Sampah) */
        .btn-delete-msg {
            background: none; border: none; color: #dc3545; font-size: 14px;
            cursor: pointer; opacity: 0; transition: opacity 0.2s ease-in-out;
            padding: 5px; display: flex; align-items: center;
        }
        .message.own:hover .btn-delete-msg { opacity: 1; } /* Muncul saat di-hover */
        .btn-delete-msg:hover { color: #a71d2a; transform: scale(1.1); }

        /* --- INPUT & PREVIEW --- */
        .chat-input { padding: 1rem; border-top: 1px solid #dee2e6; background: #f8f9fa; }
        .chat-input .input-group { display: flex; flex-wrap: nowrap; width: 100%; }
        .chat-input .form-control { flex: 1 1 auto; width: 1%; }
        .chat-input .btn { flex-shrink: 0; }

        #image-preview-container { display: none; padding: 10px; background: #e9ecef; border-top: 1px solid #dee2e6; text-align: center; position: relative; }
        #image-preview-container img { max-height: 150px; border-radius: 5px; border: 2px solid #ccc; }
        #btn-remove-preview { position: absolute; top: 5px; right: 10px; background: #dc3545; color: white; border: none; border-radius: 50%; width: 25px; height: 25px; cursor: pointer; }
    </style>
@endsection

@section('content')
    <div class="container-fluid py-4">
        <div class="chat-container">
            <div class="chat-header-customer">
                <h5 class="mb-1">Chat dengan {{ $conversation->marketing->username }} (Marketing)</h5>
                <p class="mb-0 text-muted small">Mobil: {{ $conversation->modelmobil->brandmobil->nama }} {{ $conversation->modelmobil->nama }}</p>
            </div>

            <div class="chat-body">
                <div class="chat-messages" id="chatMessages">
                    @forelse($messages as $message)
                        <div class="message {{ $message->sender_id == Auth::id() ? 'own' : 'other' }}">

                            {{-- BUBBLE PESAN --}}
                            <div class="message-content">
                                @if ($message->content) <p class="mb-0">{!! nl2br(e($message->content)) !!}</p> @endif
                                @if ($message->isImage())
                                    <a href="{{ $message->file_url }}" target="_blank"><img src="{{ $message->file_url }}" alt="Image" class="img-fluid rounded mt-2" style="max-height: 200px;"></a>
                                @elseif($message->isVideo())
                                    <video src="{{ $message->file_url }}" controls class="img-fluid rounded mt-2" style="max-height: 200px;"></video>
                                @elseif($message->isDocument())
                                    <a href="{{ $message->file_url }}" class="btn btn-light btn-sm mt-2 text-start" download>
                                        <i class="bi bi-file-earmark-arrow-down"></i> {{ $message->file_name }}<br><small class="text-muted">{{ $message->formatted_file_size }}</small>
                                    </a>
                                @endif
                            </div>

                            {{-- TOMBOL HAPUS DENGAN SWEETALERT --}}
                            @if($message->sender_id == Auth::id())
                                <form id="form-delete-{{ $message->id }}" action="{{ route('chat.message.destroy', $message->id) }}" method="POST" class="d-flex">
                                    @csrf @method('DELETE')
                                    {{-- Perhatikan type="button" dan onclick --}}
                                    <button type="button" class="btn-delete-msg" onclick="confirmDeleteMessage({{ $message->id }})" title="Hapus Pesan">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            @endif
                        </div>
                    @empty
                        <div class="text-center text-muted mt-5"><p>Mulai percakapan pertama Anda!</p></div>
                    @endforelse
                </div>

                <div id="image-preview-container">
                    <button type="button" id="btn-remove-preview" onclick="removeImage()">×</button>
                    <img id="image-preview" src="" alt="Preview">
                    <div class="small text-muted mt-1">Gambar akan dikirim</div>
                </div>

                <div class="chat-input">
                    <form action="{{ route('chat.store', $conversation) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="input-group">
                            <input type="text" name="content" class="form-control" placeholder="Ketik pesan..." autocomplete="off">
                            <label class="btn btn-outline-secondary mb-0">
                                <i class="bi bi-paperclip"></i>
                                <input type="file" name="file" id="file-input" style="display: none;" onchange="previewImage(this)">
                            </label>
                            <button type="submit" class="btn btn-primary"><i class="bi bi-send"></i> Kirim</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    {{-- Script SweetAlert2 --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function scrollToBottom() {
            const chatMessages = document.getElementById('chatMessages');
            if (chatMessages) { chatMessages.scrollTop = chatMessages.scrollHeight; }
        }
        document.addEventListener('DOMContentLoaded', scrollToBottom);

        // --- FUNGSI HAPUS PESAN DENGAN SWEETALERT ---
        function confirmDeleteMessage(messageId) {
            Swal.fire({
                title: 'Hapus pesan ini?',
                text: "Pesan yang dihapus tidak dapat dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {

                    document.getElementById('form-delete-' + messageId).submit();
                }
            })
        }
        function previewImage(input) {
            const previewContainer = document.getElementById('image-preview-container');
            const previewImage = document.getElementById('image-preview');
            const file = input.files[0];
            if (file && file.type.match('image.*')) {
                const reader = new FileReader();
                reader.onload = function(e) { previewImage.src = e.target.result; previewContainer.style.display = 'block'; }
                reader.readAsDataURL(file);
            } else if (file) {
                alert("File: " + file.name + " (Preview hanya untuk gambar)"); removeImage();
            }
        }
        function removeImage() {
            document.getElementById('file-input').value = "";
            document.getElementById('image-preview-container').style.display = 'none';
            document.getElementById('image-preview').src = "";
        }
    </script>
@endsection
