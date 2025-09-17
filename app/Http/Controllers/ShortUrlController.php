<?php

namespace App\Http\Controllers;

use App\Models\ShortUrl;
use Illuminate\Http\Request;

class ShortUrlController extends Controller
{
    // Create Short URL Only Authenticated Users

    public function createShortUrl(Request $request)
    {
        $request->validate([
            'original_url' => 'required|url|max:2048',
        ]);

        $user = $request->user();

        $shortCode = substr(md5(uniqid(rand(), true)), 0, 6);

        $shortUrl = $user->shortUrls()->create([
            'original_url' => $request->original_url,
            'short_code' => $shortCode,
            'click_count' => 0,
        ]);

        return response()->json([
            'message' => 'Short URL created successfully',
            'short_url' => url('/api/s/' . $shortCode),
            'data' => $shortUrl
        ], 201);

    }

    // Additional methods like redirecting short URL and tracking clicks can be added here
    public function redirectToOriginalUrl($shortCode)
    {
        $shortUrl = ShortUrl::where('short_code', $shortCode)->first();

        if (!$shortUrl) {
            return response()->json(['message' => 'URL not found'], 404);
        }

        // Increment click count
        $shortUrl->increment('click_count');

        return redirect($shortUrl->original_url);
    }
}
