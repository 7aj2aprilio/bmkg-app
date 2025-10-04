<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class GoldController extends Controller
{
    protected string $baseUrl;
    protected string $primary;
    protected array  $compare;

    public function __construct()
    {
        $this->baseUrl = rtrim(env('GOLD_API_BASE', 'https://logam-mulia-api.vercel.app'), '/');
        $this->primary = env('GOLD_PRIMARY_SOURCE', 'anekalogam');
        $this->compare = array_filter(array_map('trim', explode(',', env('GOLD_COMPARE_SOURCES',
            'anekalogam,pegadaian,semar,hargaemas-net,hargaemas-com'
        ))));
    }

    public function index(Request $request)
    {
        // Ambil harga “utama” (mis. dari anekalogam)
        $primary = $this->fetchPrice($this->primary);

        // Ambil beberapa sumber lain untuk grafik perbandingan
        $series = [];
        foreach ($this->compare as $site) {
            $data = $this->fetchPrice($site);
            if ($data) {
                $series[] = [
                    'site' => $site,
                    'buy'  => $data['buy'] ?? null,
                    'sell' => $data['sel'] ?? ($data['sell'] ?? null),
                    'type' => $data['type'] ?? null,
                ];
            }
        }

        return view('emas', [
            'primarySite'    => Str::headline($this->primary),
            'primary'        => $primary,
            'compareSeries'  => $series,
            'updatedAt'      => now()->format('d M Y H:i'),
        ]);
    }

    // Endpoint JSON opsional
    public function today(Request $request)
    {
        $site  = $request->query('site', $this->primary);
        $data  = $this->fetchPrice($site);
        return response()->json([
            'site'  => $site,
            'price' => $data,
            'at'    => now()->toIso8601String(),
        ]);
    }

    /** Ambil 1 objek harga dari API (ambil entry pertama pada array data) */
    protected function fetchPrice(string $site): ?array
    {
        try {
            $url = "{$this->baseUrl}/prices/{$site}";
            $res = Http::timeout(12)->get($url);

            if (!$res->ok()) return null;
            $json = $res->json();

            // Normalisasi—ambil entry pertama dari "data"
            if (isset($json['data'][0]) && is_array($json['data'][0])) {
                return $json['data'][0];
            }
            // fallback jika struktur sedikit berbeda
            if (isset($json['data']) && is_array($json['data'])) {
                return $json['data'];
            }
        } catch (\Throwable $e) {
            // bisa tulis log jika perlu: \Log::warning($e->getMessage());
            return null;
        }
        return null;
    }
}
