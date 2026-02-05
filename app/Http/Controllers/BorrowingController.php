<?php

namespace App\Http\Controllers;

use App\Models\Borrowing;
use App\Models\BorrowingDetail;
use App\Models\Member;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;

class BorrowingController extends Controller
{
    public function index(): View
    {
        $borrowings = Borrowing::latest()->get();
        return view('borrowings.index', compact('borrowings'));
    }

    public function dashboard()
    {
    // ringkasan basic
    $totalBooks = \App\Models\Book::count();
    $totalMembers = \App\Models\Member::count();

    // total transaksi
    $totalBorrowings = \App\Models\Borrowing::count();
    $borrowedTransactions = \App\Models\Borrowing::where('status', 'borrowed')->count();
    $returnedTransactions = \App\Models\Borrowing::where('status', 'returned')->count();

    // total buku yang sedang dipinjam (sum qty detail untuk status borrowed)
    $totalBooksBorrowedNow = \App\Models\BorrowingDetail::whereHas('borrowing', function ($q) {
        $q->where('status', 'borrowed');
    })->sum('quantity');

    // anggota aktif (punya transaksi borrowed)
    $activeMembers = \App\Models\Member::whereHas('borrowings', function ($q) {
        $q->where('status', 'borrowed');
    })->count();

    // 5 transaksi terbaru
    $latestBorrowings = \App\Models\Borrowing::with('member')
        ->latest()
        ->take(5)
        ->get();

    return view('dashboard', compact(
        'totalBooks',
        'totalMembers',
        'totalBorrowings',
        'borrowedTransactions',
        'returnedTransactions',
        'totalBooksBorrowedNow',
        'activeMembers',
        'latestBorrowings'
    ));
    }

    public function create(): View
    {
        $members = Member::orderBy('name')->get();
        $books = Book::orderBy('title')->get();

        return view('borrowings.create', compact('members', 'books'));
    }

    public function store(Request $request)
    {
    $data = $request->validate([
        'member_id'   => 'required|exists:members,id',
        'borrow_date' => 'required|date',

        'books'       => 'required|array|min:1',
        'books.*'     => 'nullable|exists:books,id',

        'quantities'  => 'required|array',
        'quantities.*'=> 'nullable|integer|min:1',
    ]);

    // gabungin buku yang sama jadi qty dijumlah
    $pairs = [];
    foreach ($data['books'] as $i => $bookId) {
        if (!$bookId) continue;

        $qty = (int)($data['quantities'][$i] ?? 1);
        if ($qty < 1) $qty = 1;

        $pairs[$bookId] = ($pairs[$bookId] ?? 0) + $qty;
    }

    if (count($pairs) === 0) {
        return back()->withErrors(['books' => 'Minimal pilih 1 buku.'])->withInput();
    }

    try {
        DB::transaction(function () use ($data, $pairs, &$borrowing) {
            // 1) cek stok cukup (lock biar aman)
            foreach ($pairs as $bookId => $qty) {
                $book = Book::lockForUpdate()->findOrFail($bookId);
                if ($book->stock < $qty) {
                    throw new \Exception("Stok buku '{$book->title}' tidak cukup. Sisa: {$book->stock}, butuh: {$qty}");
                }
            }

            // 2) buat header borrowing
            $borrowing = Borrowing::create([
                'member_id'   => $data['member_id'],
                'borrow_date' => $data['borrow_date'],
                'status'      => 'borrowed',
                'return_date' => null,
            ]);

            // 3) buat detail + potong stok
            foreach ($pairs as $bookId => $qty) {
                BorrowingDetail::create([
                    'borrowing_id' => $borrowing->id,
                    'book_id'      => $bookId,
                    'quantity'     => $qty,
                ]);

                Book::where('id', $bookId)->decrement('stock', $qty);
            }
        }, 3);
    } catch (\Exception $e) {
        return back()->withErrors(['books' => $e->getMessage()])->withInput();
    }

    return redirect()
        ->route('borrowings.show', $borrowing->id)
        ->with('success', 'Borrowing berhasil dibuat & stok terpotong ✅');
    }


    public function show(Borrowing $borrowing): View
    {
        $borrowing->load(['member', 'details.book']);
        return view('borrowings.show', compact('borrowing'));
    }

    public function edit(Borrowing $borrowing): View
    {
        $members = Member::orderBy('name')->get();
        $books = Book::orderBy('title')->get();
        $borrowing->load('details');

        return view('borrowings.edit', compact('borrowing', 'members', 'books'));
    }

    // ✅ UPDATE borrowing + stok disesuaikan
    public function update(Request $request, Borrowing $borrowing)
    {
        $data = $request->validate([
            'member_id' => 'required|exists:members,id',
            'borrow_date' => 'required|date',

            'books' => 'required|array|min:1',
            'books.*' => 'nullable|exists:books,id',

            'quantities' => 'required|array',
            'quantities.*' => 'nullable|integer|min:1',
        ]);

        // gabungin buku yang sama jadi qty dijumlah
        $newPairs = [];
        foreach ($data['books'] as $i => $bookId) {
            if (!$bookId) continue;
            $qty = (int)($data['quantities'][$i] ?? 1);

            if (isset($newPairs[$bookId])) $newPairs[$bookId] += $qty;
            else $newPairs[$bookId] = $qty;
        }

        if (count($newPairs) === 0) {
            return back()->withErrors(['books' => 'Minimal pilih 1 buku.'])->withInput();
        }

        try {
            DB::transaction(function () use ($borrowing, $data, $newPairs) {

                $borrowing->load('details');

                // 1) balikin stok lama dulu
                foreach ($borrowing->details as $d) {
                    Book::where('id', $d->book_id)->increment('stock', $d->quantity);
                }

                // 2) cek stok cukup untuk pilihan baru
                foreach ($newPairs as $bookId => $qty) {
                    $book = Book::lockForUpdate()->findOrFail($bookId);
                    if ($book->stock < $qty) {
                        throw new \Exception("Stok buku '{$book->title}' tidak cukup. Sisa: {$book->stock}, butuh: {$qty}");
                    }
                }

                // 3) update header
                $borrowing->update([
                    'member_id' => $data['member_id'],
                    'borrow_date' => $data['borrow_date'],
                ]);

                // 4) hapus detail lama
                $borrowing->details()->delete();

                // 5) simpan detail baru + potong stok
                foreach ($newPairs as $bookId => $qty) {
                    BorrowingDetail::create([
                        'borrowing_id' => $borrowing->id,
                        'book_id' => $bookId,
                        'quantity' => $qty,
                    ]);

                    Book::where('id', $bookId)->decrement('stock', $qty);
                }
            }, 3);
        } catch (\Exception $e) {
            return back()->withErrors(['books' => $e->getMessage()])->withInput();
        }

        return redirect()->route('borrowings.show', $borrowing->id)->with('success', 'Borrowing berhasil diupdate & stok ikut disesuaikan!');
    }

    // ✅ RETURN borrowing + stok balik + set return_date
    public function return(Borrowing $borrowing)
    {
        if ($borrowing->status === 'returned') {
            return back()->with('success', 'Borrowing ini sudah returned.');
        }

        DB::transaction(function () use ($borrowing) {
            $borrowing->load('details');

            // balikin stok
            foreach ($borrowing->details as $d) {
                Book::where('id', $d->book_id)->increment('stock', $d->quantity);
            }

            $borrowing->update([
                'status' => 'returned',
                'return_date' => now()->toDateString(),
            ]);
        }, 3);

        return redirect()->route('borrowings.show', $borrowing->id)->with('success', 'Buku berhasil dikembalikan & stok bertambah ✅');
    }

    public function destroy(Borrowing $borrowing)
    {
        // kalau borrowing masih borrowed, stok harus dikembalikan dulu sebelum delete
        DB::transaction(function () use ($borrowing) {
            $borrowing->load('details');

            if ($borrowing->status === 'borrowed') {
                foreach ($borrowing->details as $d) {
                    Book::where('id', $d->book_id)->increment('stock', $d->quantity);
                }
            }

            $borrowing->delete();
        }, 3);

        return redirect()->route('borrowings.index')->with('success', 'Borrowing berhasil dihapus!');
    }
}
