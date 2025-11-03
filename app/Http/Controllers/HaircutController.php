<?php

namespace App\Http\Controllers;

use App\Models\Haircut;
use App\Http\Requests\StoreHaircutRequest;
use App\Http\Requests\UpdateHaircutRequest;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class HaircutController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum')->except(['index', 'show', 'featured', 'published']);
    }

    public function index(Request $request)
    {
        $query = Haircut::with(['admin', 'images', 'tags']);

        if ($request->has('published')) {
            $query->where('is_published', $request->boolean('published'));
        }

        if ($request->has('tag')) {
            $query->whereHas('tags', function ($q) use ($request) {
                $q->where('name', $request->tag);
            });
        }

        if ($request->has('search')) {
            $query->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
        }

        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $haircuts = $query->paginate($request->get('per_page', 15));

        return response()->json($haircuts);
    }

    public function store(StoreHaircutRequest $request)
    {
        $haircut = Haircut::create([
            'admin_id' => $request->user()->id,
            'name' => $request->name,
            'description' => $request->description,
            'featured_image_url' => $request->featured_image_url,
            'is_published' => $request->boolean('is_published', false),
        ]);

        if ($request->has('tags')) {
            $haircut->tags()->sync($request->tags);
        }

        if ($request->has('images')) {
            foreach ($request->images as $index => $imageUrl) {
                $haircut->images()->create([
                    'image_url' => $imageUrl,
                    'order' => $index,
                ]);
            }
        }

        $haircut->load(['admin', 'images', 'tags']);

        return response()->json($haircut, Response::HTTP_CREATED);
    }

    public function show(Haircut $haircut)
    {
        $haircut->load(['admin', 'images', 'tags', 'reviews.user']);
        
        $haircut->average_rating = $haircut->getAverageRatingAttribute();
        $haircut->review_count = $haircut->getReviewCountAttribute();

        return response()->json($haircut);
    }

    public function update(UpdateHaircutRequest $request, Haircut $haircut)
    {
        $this->authorize('update', $haircut);

        $haircut->update($request->validated());

        if ($request->has('tags')) {
            $haircut->tags()->sync($request->tags);
        }

        $haircut->load(['admin', 'images', 'tags']);

        return response()->json($haircut);
    }

    public function destroy(Haircut $haircut)
    {
        $this->authorize('delete', $haircut);

        $haircut->delete();

        return response()->json(null, Response::HTTP_NO_CONTENT);
    }

    public function featured()
    {
        $haircuts = Haircut::with(['admin', 'images', 'tags'])
            ->published()
            ->featured()
            ->orderBy('like_count', 'desc')
            ->limit(10)
            ->get();

        return response()->json($haircuts);
    }

    public function published()
    {
        $haircuts = Haircut::with(['admin', 'images', 'tags'])
            ->published()
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        return response()->json($haircuts);
    }

    public function togglePublish(Haircut $haircut)
    {
        $this->authorize('update', $haircut);

        $haircut->update(['is_published' => !$haircut->is_published]);

        return response()->json([
            'message' => $haircut->is_published ? 'Corte publicado' : 'Corte ocultado',
            'haircut' => $haircut
        ]);
    }
}