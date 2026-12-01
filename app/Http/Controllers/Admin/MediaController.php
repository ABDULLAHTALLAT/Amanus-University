<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Media;
use App\Support\Audit;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class MediaController extends Controller
{
    public function index(): View
    {
        return view('admin.media', ['items' => Media::query()->latest('id')->paginate(30)]);
    }

    public function store(Request $request): JsonResponse|RedirectResponse
    {
        // SVG is excluded on purpose: it can carry script.
        $request->validate(['file' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,gif,pdf', 'extensions:jpg,jpeg,png,webp,gif,pdf', 'max:8192']]);

        $file = $request->file('file');
        $media = Media::query()->create([
            'user_id' => $request->user()->id,
            'original_name' => mb_substr($file->getClientOriginalName(), 0, 255),
            'path' => $file->store('uploads/'.date('Y/m'), 'public'),
            'mime' => $file->getMimeType(),
            'size' => $file->getSize(),
        ]);
        Audit::log('media.uploaded', $media->path);

        return $request->expectsJson()
            ? response()->json(['url' => $media->url()], 201)
            : back()->with('status', 'تم رفع الملف.');
    }

    public function destroy(Media $media): RedirectResponse
    {
        Storage::disk('public')->delete($media->path);
        $media->delete();
        Audit::log('media.deleted', $media->path);

        return back()->with('status', 'تم حذف الملف.');
    }
}
