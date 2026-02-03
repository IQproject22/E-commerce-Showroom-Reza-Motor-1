<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;
use App\Models\modelmobil;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ChatController extends Controller
{
    /**
     * Metode ini dipanggil saat Customer menekan tombol "Chat dengan Marketing".
     * Fungsinya untuk memulai percakapan baru atau menampilkan yang sudah ada.
     */
    // public function startOrShow(Request $request)
    // {
    //     // 1. Validasi input: pastikan ID mobil yang dikirim ada di database.
    //     $request->validate(['modelmobil_id' => 'required|exists:modelmobil,id']);

    //     // 2. Dapatkan data customer yang sedang login dan data mobil yang dipilih.
    //     $customer = Auth::user();
    //     $mobil = modelmobil::findOrFail($request->modelmobil_id);

    //     // 3. Cek apakah customer ini sudah pernah memulai chat untuk mobil yang sama.
    //     $conversation = Conversation::where('customer_id', $customer->id)
    //                               ->where('modelmobil_id', $request->modelmobil_id)
    //                               ->first();

    //     // 4. Jika percakapan BELUM ADA, buat yang baru.
    //     if (!$conversation) {
    //         // Cari satu user Marketing (role_id = 2) secara acak untuk melayani.
    //         $marketing = User::where('role_id', 2)->inRandomOrder()->first();

    //         // Jika tidak ada marketing yang ditemukan, kembalikan dengan pesan error.
    //         if (!$marketing) {
    //             return back()->with('error', 'Maaf, tidak ada marketing yang tersedia saat ini.');
    //         }

    //         // Buat data percakapan baru di tabel 'conversations'.
    //         $conversation = Conversation::create([
    //             'customer_id'   => $customer->id,
    //             'marketing_id'  => $marketing->id,
    //             'modelmobil_id' => $request->modelmobil_id,
    //         ]);
    //     }

    //     // 5. Arahkan pengguna ke halaman ruang chat, baik untuk percakapan baru maupun lama.
    //     return redirect()->route('chat.show', $conversation->id);
    // }



    public function startOrShow(Request $request)
{
    $request->validate(['modelmobil_id' => 'required|exists:modelmobil,id']);

    $customer = Auth::user();

    // diCek dulu apakah ada percakapan untuk mobil yang SAMA persis
    $conversation = Conversation::where('customer_id', $customer->id)
                              ->where('modelmobil_id', $request->modelmobil_id)
                              ->first();

    // Jika tidak ada percakapan untuk mobil yang sama maka buat yang baru
    if (!$conversation) {

        $marketing = null;

        // 1. Cek  customer pernah punya percakapan lain sebelumnya.
        $previousConversation = Conversation::where('customer_id', $customer->id)
                                            ->latest('updated_at') // Ambil yang paling baru
                                            ->first();

        // 2. Jika pernah, coba alokasikan ke marketing yang sama dari percakapan sebelumnya.
        if ($previousConversation) {
            $marketing = User::where('id', $previousConversation->marketing_id)
                             ->where('role_id', 2) // Pastikan user tersebut masih seorang marketing
                             ->first();
        }

        // 3. JIKA customer ini benar-benar baru ATAU marketing lamanya sudah tidak aktif,
        if (!$marketing) {
            $lastAssignedMarketingId = Conversation::latest('id')->value('marketing_id') ?? 0;

            $marketing = User::where('role_id', 2)
                             ->where('id', '>', $lastAssignedMarketingId)
                             ->orderBy('id', 'asc')
                             ->first();

            // Jika sudah di marketing terakhir, kembali ke awal
            if (!$marketing) {
                $marketing = User::where('role_id', 2)->orderBy('id', 'asc')->first();
            }
        }


        if (!$marketing) {
            return back()->with('error', 'Maaf, tidak ada marketing yang tersedia saat ini.');
        }

        // Buat percakapan baru dengan marketing yang sudah ditentukan
        $conversation = Conversation::create([
            'customer_id'   => $customer->id,
            'marketing_id'  => $marketing->id,
            'modelmobil_id' => $request->modelmobil_id,
        ]);
    }

    return redirect()->route('chat.show', $conversation->id);
}


    public function inbox()
    {
        $user = Auth::user();
        $viewPath = '';
        $query = null;

        // Tentukan query dan path view berdasarkan peran pengguna.
        if ($user->role_id == 2) { // Jika dia adalah Marketing
            $viewPath = 'chat.marketing.inbox';
            $query = Conversation::where('marketing_id', $user->id);
        } else { // Jika dia adalah Customer (role_id = 3)
            $viewPath = 'chat.customer.inbox';
            $query = Conversation::where('customer_id', $user->id);
        }

        // Urutan berdasarkan yang paling baru diupdate.
        $conversations = $query->with(['customer', 'marketing', 'modelmobil.brandmobil', 'lastMessage'])
                               ->orderBy('updated_at', 'desc')
                               ->get();

        // Tampilkan view yang sesuai dengan data percakapan.
        return view($viewPath, compact('conversations'));
    }


    public function show(Conversation $conversation)
    {

        $this->authorizeAccess($conversation);
        $conversation->load(['customer', 'marketing', 'modelmobil.brandmobil']);
        $conversation->messages()
            ->where('sender_id', '!=', Auth::id())
            ->where('is_read', false)
            ->update(['is_read' => true]);

        // 4. Ambil semua pesan dalam percakapan ini, urutkan dari yang paling lama.
        $messages = $conversation->messages()->with('sender')->orderBy('created_at', 'asc')->get();

        // Tentukan view berdasarkan peran pengguna
        $viewPath = Auth::user()->role_id == 2 ? 'chat.marketing.show' : 'chat.customer.show';

        // 5. Tampilkan view yang sesuai dengan data percakapan dan pesan.
        return view($viewPath, compact('conversation', 'messages'));
    }


    public function store(Request $request, Conversation $conversation)
    {
        // Otorisasi: Pastikan pengirim adalah bagian dari percakapan.
        $this->authorizeAccess($conversation);

        // Validasi: Pesan boleh berupa teks, file, atau keduanya. Ukuran file maks 10MB.
        $request->validate([
            'content' => 'nullable|string|max:2000',
            'file'    => 'nullable|file|max:10240', // 10MB
        ]);

        $messageData = [
            'conversation_id' => $conversation->id,
            'sender_id'       => Auth::id(),
            'content'         => $request->content,
            'is_read'         => false,
        ];


        if ($request->hasFile('file')) {
            $file = $request->file('file');
            // Simpan file ke dalam folder 'storage/app/public/chat_files'
            $path = $file->store('chat_files', 'public');
            // Tentukan tipe pesan (image, video, document) dari tipe filenya.
            $type = $this->getMessageType($file->getMimeType());

            $messageData['file_path']    = $path;
            $messageData['file_name']    = $file->getClientOriginalName();
            $messageData['file_size']    = $file->getSize();
            $messageData['message_type'] = $type;
        }

        Message::create($messageData);
        $conversation->touch();
        return back();
    }


    private function getMessageType(string $mimeType): string
    {
        if (Str::startsWith($mimeType, 'image/')) {
            return 'image';
        }
        if (Str::startsWith($mimeType, 'video/')) {
            return 'video';
        }
        return 'document';
    }

    private function authorizeAccess(Conversation $conversation)
    {
        if ($conversation->customer_id !== Auth::id() && $conversation->marketing_id !== Auth::id()) {
            // Jika bukan, hentikan proses dan tampilkan error 403 (Forbidden).
            abort(403, 'Anda tidak memiliki akses ke percakapan ini.');
        }
    }


    public function destroyMessage($id)
    {

        $message = Message::findOrFail($id);


        if ($message->sender_id !== Auth::id()) {
            abort(403, 'Anda tidak berhak menghapus pesan ini.');
        }


        if ($message->file_path) {
            // Hapus file dari storage (pastikan import Storage di atas: use Illuminate\Support\Facades\Storage;)
            if (Storage::disk('public')->exists($message->file_path)) {
                Storage::disk('public')->delete($message->file_path);
            }
        }


        $message->delete();
        return back()->with('success', 'Pesan berhasil dihapus.');
    }
}
