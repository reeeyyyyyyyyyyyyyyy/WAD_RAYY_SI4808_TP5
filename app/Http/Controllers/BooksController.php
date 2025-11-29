<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Validator;
use App\Models\Book;
use App\Http\Resources\BookResource;

class BooksController extends Controller
{
    public function index()
    {
        $books = Book::all();
        return BookResource::collection($books);
    }

   
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'published_year' => 'required|integer',
            'is_available' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Please check your request',
                'errors' => $validator->errors()
            ], 422);
        }

        $book = Book::create($validator->validated());
        
        return (new BookResource($book))
            ->additional(['message' => 'Item created successfully'])
            ->response()
            ->setStatusCode(201);
    }

   
    public function show(string $id)
    {
        $book = Book::find($id);
        if (!$book) {
            return response()->json(['message' => 'Item not found'], 404); 
        }
        return new BookResource($book);
    }

   
    public function update(Request $request, string $id)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'published_year' => 'required|integer',
            'is_available' => 'required',
        ]);

        $book = Book::find($id);

        if (!$book) {
            return response()->json(['message' => 'Item not found'], 404); 
        }
        if ($validator->fails()) {
            return response()->json([
                'message' => 'Please check your request',
                'errors' => $validator->errors()
            ], 422);
        }

        $book->update($validator->validated());
        return (new BookResource($book))
            ->additional(['message' => 'Item updated successfully'])
            ->response()
            ->setStatusCode(200);
    }

   
    public function destroy(string $id)
    {
        $book = Book::find($id);
        if (!$book) {
            return response()->json(['message' => 'Item not found'], 404); 
        }
        $book->delete();
        return response()->json(['message' => 'Item deleted successfully'], 200);
        
    }

   
    public function borrowReturn(string $id)
    {
        $book = Book::find($id);
        if (!$book) {
            return response()->json(['message' => 'Item not found'], 404); 
        }
        $book->is_available = !$book->is_available;
        $book->save();
        return (new BookResource($book))
            ->additional(['message' => 'Item status changed successfully'])
            ->response()
            ->setStatusCode(200);
    }
}