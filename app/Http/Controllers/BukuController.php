<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku;

class BukuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->get('search');
        $filterBy = $request->get('filter_by', 'all');
        $sortBy = $request->get('sort_by', 'id');
        
        $books = Buku::all();
        
        // Filter berdasarkan search
        if ($search) {
            $books = array_filter($books, function($book) use ($search, $filterBy) {
                $searchLower = strtolower($search);
                
                if ($filterBy == 'all') {
                    return (
                        strpos(strtolower($book->judul), $searchLower) !== false ||
                        strpos(strtolower($book->penulis), $searchLower) !== false ||
                        strpos(strtolower($book->isbn), $searchLower) !== false ||
                        strpos((string)$book->tahun_terbit, $search) !== false
                    );
                } else {
                    switch ($filterBy) {
                        case 'judul':
                            return strpos(strtolower($book->judul), $searchLower) !== false;
                        case 'penulis':
                            return strpos(strtolower($book->penulis), $searchLower) !== false;
                        case 'isbn':
                            return strpos(strtolower($book->isbn), $searchLower) !== false;
                        case 'tahun_terbit':
                            return strpos((string)$book->tahun_terbit, $search) !== false;
                        default:
                            return true;
                    }
                }
            });
        }
        
        // Urutkan berdasarkan sortBy
        usort($books, function($a, $b) use ($sortBy) {
            switch ($sortBy) {
                case 'penulis':
                    return strcasecmp($a->penulis, $b->penulis);
                case 'tahun_terbit':
                    return $a->tahun_terbit <=> $b->tahun_terbit;
                case 'judul':
                    return strcasecmp($a->judul, $b->judul);
                case 'id':
                default:
                    return $a->id <=> $b->id;
            }
        });
        
        $statistics = Buku::getStatistics();
        
        return view('buku.index', compact('books', 'statistics'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('buku.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $buku = new Buku([
            'judul' => $request->input('judul'),
            'penulis' => $request->input('penulis'),
            'isbn' => $request->input('isbn'),
            'tahun_terbit' => $request->input('tahun_terbit'),
            'deskripsi' => $request->input('deskripsi'),
        ]);

        $errors = $buku->validate();
        
        if (!empty($errors)) {
            return redirect()->back()
                ->withInput()
                ->withErrors($errors);
        }

        $buku->save();
        
        return redirect()->route('buku.index')
            ->with('success', 'Buku berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $buku = Buku::find($id);
        
        if (!$buku) {
            return redirect()->route('buku.index')
                ->with('error', 'Buku tidak ditemukan!');
        }
        
        return view('buku.show', compact('buku'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $buku = Buku::find($id);
        
        if (!$buku) {
            return redirect()->route('buku.index')
                ->with('error', 'Buku tidak ditemukan!');
        }
        
        return view('buku.edit', compact('buku'));
    }

        /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $buku = Buku::find($id);
        
        if (!$buku) {
            return redirect()->route('buku.index')
                ->with('error', 'Buku tidak ditemukan!');
        }

        $buku->judul = $request->input('judul');
        $buku->penulis = $request->input('penulis');
        $buku->isbn = $request->input('isbn');
        $buku->tahun_terbit = $request->input('tahun_terbit');
        $buku->deskripsi = $request->input('deskripsi');

        $errors = $buku->validate();
        
        if (!empty($errors)) {
            return redirect()->back()
                ->withInput()
                ->withErrors($errors);
        }

        $buku->save();
        
        return redirect()->route('buku.index')
            ->with('success', 'Buku berhasil diupdate!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $buku = Buku::find($id);
        
        if (!$buku) {
            return redirect()->route('buku.index')
                ->with('error', 'Buku tidak ditemukan!');
        }
        
        $buku->delete();
        
        return redirect()->route('buku.index')
            ->with('success', 'Buku berhasil dihapus!');
    }
}
