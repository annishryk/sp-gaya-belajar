<?php

namespace App\Http\Controllers;

use App\Models\Jawaban;
use App\Models\Pertanyaan;
use Illuminate\Http\Request;
use App\Models\HasilDiagnosa;
use Illuminate\Support\Facades\Auth;

class DiagnosaController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $currentPage = $request->input('page', 1);
        $pertanyaan = Pertanyaan::with('jawaban')->paginate(1, ['*'], 'page', $currentPage);
        $totalPertanyaan = Pertanyaan::count();


        return view('dashboard.diagnosa.index', compact('pertanyaan', 'totalPertanyaan'));
    }

    public function nextQuestion(Request $request)
    {
        $request->validate([
            'jawaban' => 'required|array',
        ]);

        $currentPage = $request->input('page', 1);
        $answers = $request->session()->get('answers', []);
        $answers = array_merge($answers, $request->input('jawaban'));
        $request->session()->put('answers', $answers);

        $nextPage = $currentPage + 1;
        if ($nextPage > Pertanyaan::count()) {
            return redirect()->route('dashboard.diagnosa.hasil');
        }
        return redirect()->route('dashboard.diagnosa.index', ['page' => $nextPage]);
    }

    public function hasil(Request $request)
    {
        $jawaban = $request->session()->get('answers', []);
        // if (count($jawaban) < 16) {
        //     dd('Jumlah jawaban kurang dari 16:', $jawaban);
        // }
        $hasil = $this->hitungCF($jawaban);
        $request->session()->forget('answers');
        $user = Auth::user();

        // Simpan hasil diagnosa
        HasilDiagnosa::create([
            'user_id' => $user->id,
            'gaya_belajar_dominan' => $hasil['dominantStyle'],
            'nilai_cf_visual' => $hasil['cfResults']['Visual'],
            'nilai_cf_auditory' => $hasil['cfResults']['Auditory'],
            'nilai_cf_read_write' => $hasil['cfResults']['Read/Write'],
            'nilai_cf_kinesthetic' => $hasil['cfResults']['Kinesthetic']
        ]);

        return view('dashboard.diagnosa.hasil', compact('hasil'));
    }

    private function hitungCF($jawaban)
    {
        $cfResults = [
            'Visual' => [],
            'Auditory' => [],
            'Read/Write' => [],
            'Kinesthetic' => []
        ];

        foreach ($jawaban as $pertanyaanId => $jawabanId) {
            $pilihanJawaban = Jawaban::find($jawabanId);
            // if (!$pilihanJawaban) {
            //     dd('Data jawaban tidak ditemukan untuk ID:', $jawabanId);
            // }

            $category = $pilihanJawaban->category->name ?? null;
            // if (!$category) {
            //     dd('Kategori tidak ditemukan untuk jawaban:', $pilihanJawaban);
            // }

            $cf = $pilihanJawaban->nilai_cf;

            $cfResults[$category][] = $cf;
        }

        $finalCF = [];
        $calculationSteps = [];
        foreach ($cfResults as $gaya => $cfValues) {
            $result = $this->hitungCFKombinasi($cfValues);
            $finalCF[$gaya] = $result['finalValue'];
            $calculationSteps[$gaya] = $result['steps'];
        }
        // foreach ($cfResults as $gaya => $cfValues) {
        //     $finalCF[$gaya] = $this->hitungCFKombinasi($cfValues);
        // }

        $dominantStyleName = array_search(max($finalCF), $finalCF);
        $gayaBelajarDominan = \App\Models\Category::where('name', $dominantStyleName)->first();

        // Tambahkan deskripsi berdasarkan nilai CF
        $cfDescriptions = [];
        foreach ($finalCF as $style => $value) {
            $cfDescriptions[$style] = $this->getCFDescription($value);
        }

        return [
            'cfResults' => $finalCF,
            'cfDescriptions' => $cfDescriptions,
            'cfSteps' => $calculationSteps,
            'dominantStyle' => $dominantStyleName,
            'gayaBelajarDominan' => $gayaBelajarDominan
        ];
    }

    private function hitungCFKombinasi($cfValues)
    {
        if (empty($cfValues)) {
            return [
                'finalValue' => 0,
                'steps' => []
            ];
        }

        $steps = [];
        $cfKombinasi = $cfValues[0];

        for ($i = 1; $i < count($cfValues); $i++) {
            $cfLama = $cfKombinasi;
            $cfBaru = $cfValues[$i];

            if ($cfLama >= 0 && $cfBaru >= 0) {
                $cfKombinasi = $cfLama + $cfBaru * (1 - $cfLama);
                $formula = "$cfLama + $cfBaru * (1 - $cfLama))";
            } elseif ($cfLama < 0 && $cfBaru < 0) {
                $cfKombinasi = $cfLama + $cfBaru * (1 + $cfLama);
                $formula = "$cfLama + $cfBaru * (1 + $cfLama))";
            } else {
                $cfKombinasi = ($cfLama + $cfBaru) / (1 - min(($cfLama), ($cfBaru)));
                $formula = "($cfLama + $cfBaru) / (1 - min(($cfLama);($cfBaru)))";
            }

            $steps[] = [
                'step' => $i,
                'cfLama' => $cfLama,
                'cfBaru' => $cfBaru,
                'formula' => $formula,
                'result' => $cfKombinasi
            ];
        }

        return [
            'finalValue' => $cfKombinasi,
            'steps' => $steps
        ];
    }

    private function getCFDescription($cf)
    {
        if ($cf <= -1) {
            return "Tentu saja tidak (Definitely not)";
        } elseif ($cf > -1 && $cf <= -0.8) {
            return "Hampir pasti tidak (Almost certainly not)";
        } elseif ($cf > -0.8 && $cf <= -0.6) {
            return "Mungkin tidak (Probably not)";
        } elseif ($cf > -0.6 && $cf <= -0.4) {
            return "Mungkin tidak (Maybe not)";
        } elseif ($cf > -0.4 && $cf <= 0.2) {
            return "Tidak dikenal (Unknown)";
        } elseif ($cf > 0.2 && $cf <= 0.4) {
            return "Mungkin (Maybe)";
        } elseif ($cf > 0.4 && $cf <= 0.6) {
            return "Kemungkinan besar (Probably)";
        } elseif ($cf > 0.6 && $cf <= 0.8) {
            return "Hampir pasti (Almost certainly)";
        } elseif ($cf > 0.8 && $cf <= 1) {
            return "Pasti (Definitely)";
        } else {
            return "Nilai tidak valid";
        }
    }

    // Tambah method untuk menampilkan riwayat
    public function riwayat()
    {
        $riwayatDiagnosa = HasilDiagnosa::with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('dashboard.diagnosa.riwayat', compact('riwayatDiagnosa'));
    }
}
