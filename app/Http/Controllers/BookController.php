<?php

namespace App\Http\Controllers;

use App\Http\Resources\BookResource;
use App\Models\Book;
use App\Http\Requests\StoreBookRequest;
use Illuminate\Http\Request;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Exceptions\HttpResponseException;

function presentBooks() {
    return BookResource::collection(Book::all());
}

class BookController extends Controller
{
    public function index() {
        return presentBooks();
    }

    public function store(StoreBookRequest $request) {
        Book::create($request->validated());

        return presentBooks();
    }

    public function update(StoreBookRequest $request, Book $book) {
        $book->update($request->validated());

        return presentBooks();
    }

    public function destroy(Book $book) {
        if ($book->reviews()->exists()) {
            throw new HttpResponseException(new JsonResponse([
                'errors' => 'Cannot be deleted',
                'message' => 'Dit boek kan niet worden verwijderd omdat er nog beoordelingen aan gekoppeld zijn!'
            ], 422));
        }

        $book->delete();
        return response()->json(['message' => 'Boek succesvol verwijderd']);
    }
}
