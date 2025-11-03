<?php

namespace App\Http\Controllers;

use App\Models\Haircut;
use App\Models\Like;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class LikeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    public function toggleLike(Haircut $haircut, Request $request)
    {
        $user = $request->user();
        $type = $request->get('type', 'like');

        $existingLike = $user->likes()->where('haircut_id', $haircut->id)->first();

        if ($existingLike) {
            if ($existingLike->type === $type) {
                $existingLike->delete();
                $haircut->decrementLikeCount();
                
                return response()->json([
                    'message' => 'Like removido',
                    'liked' => false,
                    'like_count' => $haircut->like_count
                ]);
            } else {
                $existingLike->update(['type' => $type]);
                
                return response()->json([
                    'message' => 'Tipo de like actualizado',
                    'liked' => true,
                    'type' => $type,
                    'like_count' => $haircut->like_count
                ]);
            }
        }

        $user->likes()->create([
            'haircut_id' => $haircut->id,
            'type' => $type,
        ]);

        $haircut->incrementLikeCount();

        return response()->json([
            'message' => 'Like agregado',
            'liked' => true,
            'type' => $type,
            'like_count' => $haircut->like_count
        ], Response::HTTP_CREATED);
    }

    public function userLikes(Request $request)
    {
        $user = $request->user();
        
        $likes = $user->likes()
            ->with('haircut.images')
            ->orderBy('created_at', 'desc')
            ->paginate($request->get('per_page', 15));

        return response()->json($likes);
    }

    public function checkLike(Haircut $haircut, Request $request)
    {
        $user = $request->user();
        $like = $user->likes()->where('haircut_id', $haircut->id)->first();

        return response()->json([
            'liked' => !is_null($like),
            'type' => $like ? $like->type : null,
        ]);
    }
}