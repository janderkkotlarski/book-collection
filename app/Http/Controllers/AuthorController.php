<?php

namespace App\Http\Controllers;

use App\Http\Resources\AuthorResource;
use App\Models\Author;
use App\Http\Requests\StoreAuthorRequest;
use Illuminate\Http\Request;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Exceptions\HttpResponseException;

function presentAuthors() {
    return AuthorResource::collection(Author::all());
}

class AuthorController extends Controller
{
    public function index() {
        return presentAuthors();
    }

    public function store(StoreAuthorRequest $request) {
        Author::create($request->validated());

        // // TODO: ik zou zelf de voorkeur geven aan het returnen van de opgeslagen author, en alleen deze returnen en bijwerken in de vue store
        //// Na het succesvol toevoegen van een auteur, de gebruiker wordt teruggestuurd naar de overzichtspagina.

        // AuthorController::index;

        return presentAuthors();
    }

    public function update(StoreAuthorRequest $request, Author $author) {
        $author->update($request->validated());
        return presentAuthors();
    }

    public function destroy(Author $author) {
        if ($author->books()->exists()) {
            throw new HttpResponseException(new JsonResponse([
                'errors' => 'Cannot be deleted',
                'message' => 'Deze auteur kan niet worden verwijderd omdat er nog boeken aan gekoppeld zijn!'
            ], 422));
        }

        $author->delete();
        return response()->json(['message' => 'Auteur succesvol verwijderd']);
    }
}
