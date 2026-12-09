<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Store;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use ZipArchive;

class ThemeSyncController extends Controller
{
    /**
     * Receive a theme ZIP from the Main Store and extract it into isolated folders.
     */
    public function receive(Request $request)
    {
        // 1. Verify sync token
        $token = (string) $request->header('X-Sync-Token', '');
        $expected = (string) config('theme.sync_token', '');

        if ($expected === '' || !hash_equals($expected, $token)) {
            return response()->json(['success' => false, 'message' => 'Invalid sync token.'], 401);
        }

        // 2. Validate uploaded ZIP
        $request->validate([
            'theme_zip' => 'required|file|mimes:zip',
            'theme_slug' => 'required|string|regex:/^[a-z0-9_-]+$/',
            'theme_id' => 'nullable|integer',
            'version' => 'nullable|string|max:32',
        ]);

        $slug = $request->input('theme_slug');
        $zip = new ZipArchive();

        if ($zip->open($request->file('theme_zip')->getRealPath()) !== true) {
            return response()->json(['success' => false, 'message' => 'Could not open ZIP file.'], 422);
        }

        // 3. Ensure every entry stays inside isolated theme directories
        for ($i = 0; $i < $zip->numFiles; $i++) {
            $name = $zip->getNameIndex($i);
            if ($name === false) {
                continue;
            }

            if (str_contains($name, '..') || str_contains($name, '\\') || str_starts_with($name, '/')) {
                $zip->close();
                return response()->json(['success' => false, 'message' => "Unsafe path in ZIP: {$name}"], 422);
            }

            if (str_ends_with($name, '/')) {
                continue;
            }

            $allowed = str_starts_with($name, 'app/Http/Controllers/Frontend/')
                || str_starts_with($name, 'app/Services/Frontend/')
                || $name === 'routes/frontend.php'
                || str_starts_with($name, "resources/views/themes/{$slug}/")
                || str_starts_with($name, "public/themes/{$slug}/");

            if (!$allowed) {
                $zip->close();
                return response()->json(['success' => false, 'message' => "Disallowed path in ZIP: {$name}"], 422);
            }
        }

        // 4. Replace old views/assets and extract new files
        File::deleteDirectory(resource_path("views/themes/{$slug}"));
        File::deleteDirectory(public_path("themes/{$slug}"));
        $zip->extractTo(base_path());
        $zip->close();

        // 5. Update active theme on local main store and clear view cache
        if ($request->filled('theme_id')) {
            Store::where('is_main', 1)->update([
                'theme_id' => (int) $request->input('theme_id'),
                'synced_theme_version' => $request->input('version', '1.0.0'),
                'last_synced_at' => now(),
                'last_sync_status' => 'synced',
            ]);
        }

        Artisan::call('view:clear');

        return response()->json([
            'success' => true,
            'message' => "Theme '{$slug}' synced successfully.",
        ]);
    }
}
