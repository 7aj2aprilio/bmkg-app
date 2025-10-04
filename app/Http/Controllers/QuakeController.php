<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Arr;

class QuakeController extends Controller
{
    public function index()
    {
        // Endpoint publik BMKG (tanpa API key)
        $base = 'https://data.bmkg.go.id/DataMKG/TEWS';

        // Gempa terbaru (1 data)
        $latestJson = Http::timeout(15)->get("$base/autogempa.json")->json();
        $latest = data_get($latestJson, 'Infogempa.gempa', []);

        // Daftar gempa terkini (beberapa data)
        $recentJson = Http::timeout(15)->get("$base/gempaterkini.json")->json();
        $list = data_get($recentJson, 'Infogempa.gempa', []);

        // Ambil 10 data untuk grafik
        $slice = array_slice($list, 0, 10);

        // Label = tanggal jam; nilai = magnitudo (float)
        $labels = array_map(function ($g) {
            return ($g['Tanggal'] ?? '—').' '.($g['Jam'] ?? '');
        }, $slice);

        $magnitudes = array_map(function ($g) {
            $m = (string) ($g['Magnitude'] ?? '0');
            // BMKG kadang pakai koma/desimal; normalisasi
            $m = str_replace(',', '.', $m);
            return (float) $m;
        }, $slice);

        // URL shakemap (gambar) jika ada
        $shakeUrl = null;
        if (!empty($latest['Shakemap'])) {
            $shakeUrl = "$base/{$latest['Shakemap']}";
        }

        return view('gempa', [
            'latest'     => $latest,
            'shakeUrl'   => $shakeUrl,
            'list'       => $list,
            'labels'     => $labels,
            'magnitudes' => $magnitudes,
            'updatedAt'  => now()->format('d M Y H:i:s'),
        ]);
    }
}
