<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\File;
use Illuminate\Http\Request;
use App\Models\KilledBoss;

Route::get('/', function () {
    $images = [];
    $imagesPath = public_path('images');

    if (File::exists($imagesPath)) {
        $imageFiles = File::files($imagesPath);
        $images = array_map(function ($file) {
                    return $file->getFilename();
                }
                    , $imageFiles);
            }

            // Pobierz wszystkie zabite bossy z bazy i sformatuj dla JS
            $killedBossesData = KilledBoss::all();
            $killedBosses = [];
            foreach ($killedBossesData as $kb) {
                $killedBosses[$kb->channel . '-' . $kb->boss] = true;
            }

            return view('welcome', compact('images', 'killedBosses'));        });

Route::post('/api/toggle-boss', function (Request $request) {
    try {
        $request->validate([
            'channel' => 'required|string',
            'boss' => 'required|string',
        ]);

        $boss = KilledBoss::where('channel', $request->channel)
            ->where('boss', $request->boss)
            ->first();

        if ($boss) {
            $boss->delete();
            return response()->json(['status' => 'alive']);
        }
        else {
            KilledBoss::create([
                'channel' => $request->channel,
                'boss' => $request->boss,
            ]);
            return response()->json(['status' => 'killed']);
        }
    }
    catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()], 500);
    }
});

Route::post('/api/reset-bosses', function () {
    try {
        KilledBoss::truncate();
        return response()->json(['status' => 'success']);
    }
    catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()], 500);
    }
});
