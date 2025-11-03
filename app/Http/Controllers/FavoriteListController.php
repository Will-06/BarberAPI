<?php

namespace App\Http\Controllers;

use App\Models\FavoriteList;
use App\Models\Haircut;
use App\Http\Requests\StoreFavoriteListRequest;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class FavoriteListController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    public function index(Request $request)
    {
        $user = $request->user();
        
        $lists = $user->favoriteLists()
            ->withCount('items')
            ->orderBy('created_at', 'desc')
            ->paginate($request->get('per_page', 10));

        return response()->json($lists);
    }

    public function store(StoreFavoriteListRequest $request)
    {
        $favoriteList = $request->user()->favoriteLists()->create([
            'name' => $request->name,
            'is_private' => $request->boolean('is_private', true),
        ]);

        return response()->json($favoriteList, Response::HTTP_CREATED);
    }

    public function show(FavoriteList $favoriteList)
    {
        $this->authorize('view', $favoriteList);

        $favoriteList->load(['items.haircut.images', 'user']);

        return response()->json($favoriteList);
    }

    public function update(Request $request, FavoriteList $favoriteList)
    {
        $this->authorize('update', $favoriteList);

        $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'is_private' => 'sometimes|boolean',
        ]);

        $favoriteList->update($request->only(['name', 'is_private']));

        return response()->json($favoriteList);
    }

    public function destroy(FavoriteList $favoriteList)
    {
        $this->authorize('delete', $favoriteList);

        $favoriteList->delete();

        return response()->json(null, Response::HTTP_NO_CONTENT);
    }

    public function addHaircut(FavoriteList $favoriteList, Haircut $haircut)
    {
        $this->authorize('update', $favoriteList);

        if ($favoriteList->containsHaircut($haircut)) {
            return response()->json([
                'message' => 'El corte ya está en la lista'
            ], Response::HTTP_CONFLICT);
        }

        $favoriteList->addHaircut($haircut);
        $haircut->incrementFavoriteCount();

        return response()->json([
            'message' => 'Corte agregado a la lista',
            'favorite_list' => $favoriteList->load('items.haircut')
        ], Response::HTTP_CREATED);
    }

    public function removeHaircut(FavoriteList $favoriteList, Haircut $haircut)
    {
        $this->authorize('update', $favoriteList);

        $favoriteList->removeHaircut($haircut);
        $haircut->decrementFavoriteCount();

        return response()->json([
            'message' => 'Corte removido de la lista',
            'favorite_list' => $favoriteList->load('items.haircut')
        ]);
    }

    public function publicLists(Request $request)
    {
        $lists = FavoriteList::with(['user', 'items.haircut.images'])
            ->public()
            ->withCount('items')
            ->orderBy('created_at', 'desc')
            ->paginate($request->get('per_page', 10));

        return response()->json($lists);
    }
}