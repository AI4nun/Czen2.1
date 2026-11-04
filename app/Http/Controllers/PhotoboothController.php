<?php

namespace App\Http\Controllers;

use App\Models\Frame;
use App\Models\PhotoboothBooking;
use App\Models\PhotoboothResult;
use App\Models\Sticker;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class PhotoboothController extends Controller
{
    public function index()
    {
        $customFrames = Frame::all();
        $customStickers = Sticker::all();
        $canAccessStudio = Auth::check() && Auth::user()->isAdmin();

        return view('photobooth', compact('customFrames', 'customStickers', 'canAccessStudio'));
    }

    public function bookSlot(Request $request)
    {
        abort_unless(Auth::check(), 401);

        $validated = $request->validate([
            'name' => 'required|string',
            'phone' => 'required|string|min:8',
            'date' => 'required|string',
            'time' => 'required|string',
            'package' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $bookingId = 'PB-'.strtoupper(dechex(time())).rand(10, 99);

        $booking = PhotoboothBooking::create([
            'id' => $bookingId,
            'user_id' => Auth::id() ?? null,
            'name' => $validated['name'],
            'email' => Auth::user()->email,
            'phone' => $validated['phone'],
            'date' => $validated['date'],
            'time' => $validated['time'],
            'package' => $validated['package'] ?? 'Photobooth Session',
            'status' => 'pending',
            'notes' => $validated['notes'] ?? null,
        ]);

        return response()->json([
            'ok' => true,
            'booking' => $booking,
            'message' => 'Sesi Photobooth berhasil dipesan!',
        ]);
    }

    public function saveResult(Request $request)
    {
        abort_unless(Auth::user()?->isAdmin(), 403);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'image' => ['required', 'string', 'max:12000000', 'regex:/^data:image\/png;base64,[A-Za-z0-9+\/=]+$/D'],
        ]);
        $imageBytes = base64_decode(substr($validated['image'], strlen('data:image/png;base64,')), true);

        if ($imageBytes === false || ! str_starts_with($imageBytes, "\x89PNG\r\n\x1a\n")) {
            return response()->json(['message' => 'File PNG tidak valid.'], 422);
        }

        $result = PhotoboothResult::create([
            'id' => 'PBR-'.strtoupper((string) Str::ulid()),
            'created_by' => Auth::id(),
            'title' => $validated['title'],
            'image' => $validated['image'],
        ]);

        return response()->json(['ok' => true, 'result' => $result->makeHidden('image')], 201);
    }

    public function resultImage(PhotoboothResult $photoboothResult)
    {
        abort_unless(Auth::user()?->isAdmin(), 403);

        return response(base64_decode(substr($photoboothResult->image, strlen('data:image/png;base64,'))), 200, [
            'Content-Type' => 'image/png',
            'Content-Disposition' => 'inline; filename="'.$photoboothResult->id.'.png"',
        ]);
    }

    public function downloadResult(PhotoboothResult $photoboothResult)
    {
        abort_unless(Auth::user()?->isAdmin(), 403);

        return response(base64_decode(substr($photoboothResult->image, strlen('data:image/png;base64,'))), 200, [
            'Content-Type' => 'image/png',
            'Content-Disposition' => 'attachment; filename="'.$photoboothResult->id.'.png"',
        ]);
    }
}
