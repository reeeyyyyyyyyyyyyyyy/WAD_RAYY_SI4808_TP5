<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Validator;
use App\Models\Book;
use App\Http\Resources\BookResource;

class BooksController extends Controller
{
    /**
     * ==========1===========
     * Tampilkan daftar semua buku
     */
    public function index()
    {
        $books = Book::all();
        return BookResource::collection($books); 
    }

    /**
     * ==========2===========
     * Simpan buku baru ke dalam penyimpanan.
     */
    public function store(Request $request)
    {
         $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'published_year' => 'required|integer|min:1900|max:' . date('Y'),
            'is_available' => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }
        $book = Book::create($validator->validated());

        return (new BookResource($book))
                    ->additional(['message' => 'item created successfully'])
                    ->response()
                    ->setStatusCode(201);
    }

    /**
     * =========3===========
     * Tampilkan detail buku tertentu.
     */
    public function show(string $id)
    {
        $book = Book::find($id);
        if(!$book){
            return response()->json(['message' => 'Item Not found'], 404);
        }
        return new BookResource($book);
    }

    /**
     * =========4===========
     * Fungsi untuk memperbarui data buku tertentu
     */
    public function update(Request $request, string $id)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'sometimes|string|max:255',
            'author' => 'sometimes|string|max:255',
            'published_year' => 'sometimes|integer|min:1900|max:' . date('Y'),
            'is_available' => 'sometimes|boolean',
        ]);
        if ($validator->fails()) {
            return response()->json([
                'message' => 'Please check your request',
                'errors' => $validator->errors()
            ], 422);
        }

        $book = Book::find($id);

        if (!$book) {
            return response()->json(['message' => 'Item not found'], 404);
        }

        $book->update($validator->validate());

        return (new BookResource($book))
                    ->response()
                    ->setStatusCode(201);
    }

    /**
     * =========5===========
     * Hapus buku tertentu dari penyimpanan.
     */
    public function destroy(string $id)
    {
        $book =Book::find($id);

        if (!$book){
            return response()->json(['message' => 'Item not found'], 404);
        }

        $book->delete();
        return response()->json(['message' => 'Book deleted successfully.'], 200);
    }

    /**
     * =========6===========
     * Ubah status ketersediaan buku (ubah field is_available)
     */
    public function borrowReturn(string $id)
    {
        $book = Book::find($id);

        if (!$book){
            return response()->json(['message' => 'Item not found'], 404);
        }

        $book->is_available = !$book->is_available;
        $book->save();

        return (new BookResource($book))
                    ->additional(['message' => 'Availability status updated'])
                    ->response()
                    ->setStatusCode(201);
    }
}
