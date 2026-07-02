<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Link;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LinkController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $links = $request->user()->links()
            ->withCount('clicks')
            ->latest()
            ->get()
            ->map(fn (Link $link) => $this->transform($link));

        return response()->json(['data' => $links]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'original_url' => ['required', 'url', 'max:2048'],
            'short_code' => ['nullable', 'string', 'regex:/^[a-z0-9]{6}$/', 'unique:links,short_code'],
        ]);

        $link = $request->user()->links()->create([
            'original_url' => $data['original_url'],
            'short_code' => $data['short_code'] ?? null,
        ]);

        return response()->json($this->transform($link->loadCount('clicks')), 201);
    }

    public function show(Request $request, Link $link): JsonResponse
    {
        $this->authorizeLink($request, $link);

        $link->loadCount('clicks');

        return response()->json([
            'link' => $this->transform($link),
            'clicks_count' => $link->clicks_count,
            'clicks' => $link->clicks()
                ->latest()
                ->get(['id', 'ip_address', 'user_agent', 'created_at']),
        ]);
    }

    public function destroy(Request $request, Link $link): JsonResponse
    {
        $this->authorizeLink($request, $link);

        $link->delete();

        return response()->json(['message' => 'Ссылка удалена.']);
    }

    private function authorizeLink(Request $request, Link $link): void
    {
        abort_unless($link->user_id === $request->user()->id, 403, 'Это не ваша ссылка.');
    }

    private function transform(Link $link): array
    {
        return [
            'id' => $link->id,
            'original_url' => $link->original_url,
            'short_code' => $link->short_code,
            'short_url' => $link->short_url,
            'clicks_count' => $link->clicks_count ?? $link->clicks()->count(),
            'created_at' => $link->created_at,
        ];
    }
}
