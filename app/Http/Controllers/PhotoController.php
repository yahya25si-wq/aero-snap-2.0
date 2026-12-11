<?php

namespace App\Http\Controllers;

use App\Models\PhotoSession;
use App\Support\Entitlements;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

/** Optional account storage for finished photos. Files live on a private disk. */
class PhotoController extends Controller
{
    private function disk()
    {
        return Storage::disk(config('aerosnap.photos.disk'));
    }

    public function index(Request $request): JsonResponse
    {
        $photos = $request->user()->photoSessions()->latest()->limit(200)->get()->map(fn ($p) => [
            'id' => $p->id,
            'url' => route('studio.photos.show', $p),
            'name' => basename($p->file_path),
            'created_at' => $p->created_at->toIso8601String(),
            'width' => $p->width, 'height' => $p->height,
        ]);

        return response()->json(['photos' => $photos]);
    }

    public function store(Request $request): JsonResponse
    {
        $rules = StudioController::usedRules() + [
            'image' => ['required', 'file', 'mimes:png,jpg,jpeg', 'max:'.config('aerosnap.photos.max_kb')],
            'photo_count' => ['required', 'integer', 'min:1', 'max:12'],
        ];
        $data = $request->validate($rules);
        $data['features'] = collect($data['features'] ?? [])->map(fn ($v) => filter_var($v, FILTER_VALIDATE_BOOLEAN))->all();

        $user = $request->user();
        $violation = Entitlements::violation($user->tierRank(), $data);
        if ($violation) {
            return response()->json($violation, 403);
        }

        if ($user->photoSessions()->count() >= config('aerosnap.photos.per_user_limit')) {
            return response()->json(['message' => 'Your account gallery is full. Delete a photo to save a new one.'], 422);
        }

        $file = $request->file('image');
        $ext = $file->guessExtension() === 'png' ? 'png' : 'jpg';
        $path = $file->storeAs('photos/'.$user->id, Str::uuid().'.'.$ext, config('aerosnap.photos.disk'));
        [$w, $h] = @getimagesize($file->getRealPath()) ?: [null, null];

        $session = $user->photoSessions()->create([
            'layout_slug' => $data['layout'], 'frame_slug' => $data['frame'] ?? null, 'filter_slug' => $data['filter'] ?? null,
            'photo_count' => $data['photo_count'], 'format' => $data['format'], 'quality' => $data['quality'],
            'file_path' => $path, 'file_size' => $file->getSize(), 'width' => $w, 'height' => $h,
            'meta' => ['stickers' => $data['stickers'] ?? []],
        ]);

        return response()->json(['ok' => true, 'id' => $session->id], 201);
    }

    /** Only the owner can read a stored photo. */
    public function show(Request $request, PhotoSession $photo): StreamedResponse
    {
        abort_unless($photo->user_id === $request->user()->id, 404);
        abort_unless($this->disk()->exists($photo->file_path), 404);

        return $this->disk()->response($photo->file_path, null, [
            'Cache-Control' => 'private, max-age=0, must-revalidate',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function destroy(Request $request, PhotoSession $photo): JsonResponse
    {
        abort_unless($photo->user_id === $request->user()->id, 404);

        $this->disk()->delete($photo->file_path);
        $photo->delete();

        return response()->json(['ok' => true]);
    }
}
