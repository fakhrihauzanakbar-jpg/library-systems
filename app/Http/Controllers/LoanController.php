<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\Book;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class LoanController extends Controller
{
    // Menampilkan seluruh transaksi peminjaman
    public function index()
    {
        $loans = Loan::with(['member', 'book', 'user'])
            ->latest()
            ->get();

        return view('loans.index', compact('loans'));
    }

    // Menampilkan formulir peminjaman
    public function create()
    {
        $members = Member::orderBy('nama')->get();

        $books = Book::where('stok', '>', 0)
            ->orderBy('judul')
            ->get();

        return view('loans.create', compact('members', 'books'));
    }

    // Menyimpan transaksi peminjaman dan mengurangi stok buku
    public function store(Request $request)
    {
        $validated = $request->validate([
            'member_id' => 'required|exists:members,id',
            'book_id' => 'required|exists:books,id',
            'tanggal_pinjam' => 'required|date',
            'tanggal_jatuh_tempo' => 'required|date|after_or_equal:tanggal_pinjam',
            'jumlah' => 'required|integer|min:1',
        ], [
            'member_id.required' => 'Anggota wajib dipilih.',
            'member_id.exists' => 'Anggota tidak ditemukan.',
            'book_id.required' => 'Buku wajib dipilih.',
            'book_id.exists' => 'Buku tidak ditemukan.',
            'tanggal_pinjam.required' => 'Tanggal pinjam wajib diisi.',
            'tanggal_jatuh_tempo.required' => 'Tanggal jatuh tempo wajib diisi.',
            'tanggal_jatuh_tempo.after_or_equal' => 'Tanggal jatuh tempo tidak boleh sebelum tanggal pinjam.',
            'jumlah.required' => 'Jumlah buku wajib diisi.',
            'jumlah.integer' => 'Jumlah buku harus berupa angka.',
            'jumlah.min' => 'Jumlah buku minimal 1.',
        ]);

        DB::transaction(function () use ($validated) {

            $book = Book::whereKey($validated['book_id'])
                ->lockForUpdate()
                ->firstOrFail();

            // Memeriksa ketersediaan stok
            if ($book->stok < $validated['jumlah']) {
                throw ValidationException::withMessages([
                    'jumlah' => 'Stok buku tidak mencukupi. Stok tersedia: ' . $book->stok,
                ]);
            }

            // Mengurangi stok buku
            $book->decrement('stok', $validated['jumlah']);

            // Menyimpan transaksi peminjaman
            Loan::create([
                'member_id' => $validated['member_id'],
                'book_id' => $validated['book_id'],
                'user_id' => auth()->id(),
                'tanggal_pinjam' => $validated['tanggal_pinjam'],
                'tanggal_jatuh_tempo' => $validated['tanggal_jatuh_tempo'],
                'jumlah' => $validated['jumlah'],
                'status' => 'dipinjam',
            ]);
        });

        return redirect()->route('loans.index')
            ->with('success', 'Peminjaman berhasil disimpan. Stok buku telah dikurangi.');
    }

    // Memproses pengembalian buku dan menambah stok
    public function returnBook(Loan $loan)
    {
        DB::transaction(function () use ($loan) {

            // Mengunci transaksi agar tidak dikembalikan dua kali bersamaan
            $loan = Loan::whereKey($loan->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Memastikan buku belum dikembalikan
            if ($loan->status !== 'dipinjam') {
                throw ValidationException::withMessages([
                    'status' => 'Buku ini sudah dikembalikan sebelumnya.',
                ]);
            }

            $book = Book::whereKey($loan->book_id)
                ->lockForUpdate()
                ->firstOrFail();

            // Mengembalikan stok buku
            $book->increment('stok', $loan->jumlah);

            // Memperbarui status transaksi
            $loan->update([
                'tanggal_kembali' => now()->toDateString(),
                'status' => 'dikembalikan',
            ]);
        });

        return redirect()->route('loans.index')
            ->with('success', 'Buku berhasil dikembalikan. Stok buku telah ditambahkan kembali.');
    }
}
