<?php

namespace App\Http\Controllers;

use App\Models\Image;
use App\Services\CbirService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ImageController extends Controller
{
    /**
     * READ - Menampilkan daftar semua gambar.
     */
    public function index()
    {
        $images = Image::latest()->get();

        return view('images.index', compact('images'));
    }

    /**
     * CREATE (1) - Menampilkan form tambah gambar.
     */
    public function create()
    {
        return view('images.create');
    }

    /**
     * CREATE (2) - Menyimpan gambar baru beserta fiturnya.
     */
    public function store(Request $request, CbirService $cbir)
    {
        // 1. Validasi input
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $file = $request->file('image');

        // 2. Ekstraksi fitur melalui Python
        try {
            $features = $cbir->extractFeatures(
                $file->getRealPath(),
                $file->getClientOriginalName()
            );
        } catch (Exception $e) {
            return back()->withInput()
                ->with(
                    'error',
                    'Gagal mengekstrak fitur. Pastikan server Python sudah berjalan. (' .
                    $e->getMessage() . ')'
                );
        }

        // 3. Simpan file gambar setelah ekstraksi berhasil
        $path = $file->store('images', 'public');

        // 4. Simpan data gambar dan fitur ke database
        Image::create([
            'name' => $request->name,
            'description' => $request->description,
            'image_path' => $path,
            'features' => $features,
        ]);

        return redirect()->route('images.index')
            ->with('success', 'Gambar dan fiturnya berhasil disimpan.');
    }

    /**
     * READ (detail) - Menampilkan satu gambar.
     */
    public function show(Image $image)
    {
        return view('images.show', compact('image'));
    }

    /**
     * UPDATE (1) - Menampilkan form edit.
     */
    public function edit(Image $image)
    {
        return view('images.edit', compact('image'));
    }

    /**
     * UPDATE (2) - Menyimpan perubahan gambar dan fitur.
     */
    public function update(
        Request $request,
        Image $image,
        CbirService $cbir
    ) {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Data nama dan deskripsi
        $data = [
            'name' => $request->name,
            'description' => $request->description,
        ];

        // Jika pengguna memilih file gambar baru
        if ($request->hasFile('image')) {

            $file = $request->file('image');

            // Ekstraksi fitur gambar baru terlebih dahulu
            try {
                $data['features'] = $cbir->extractFeatures(
                    $file->getRealPath(),
                    $file->getClientOriginalName()
                );
            } catch (Exception $e) {
                return back()->withInput()
                    ->with(
                        'error',
                        'Gagal mengekstrak fitur. Data lama tidak diubah. (' .
                        $e->getMessage() . ')'
                    );
            }

            // Hapus gambar lama setelah ekstraksi berhasil
            Storage::disk('public')->delete($image->image_path);

            // Simpan gambar baru
            $data['image_path'] = $file->store('images', 'public');
        }

        // Perbarui data di database
        $image->update($data);

        return redirect()->route('images.index')
            ->with('success', 'Gambar berhasil diperbarui.');
    }

    /**
     * DELETE - Menghapus gambar.
     */
    public function destroy(Image $image)
    {
        // Hapus file gambar dari storage
        Storage::disk('public')->delete($image->image_path);

        // Hapus data dari database
        $image->delete();

        return redirect()->route('images.index')
            ->with('success', 'Gambar berhasil dihapus.');
    }

    /**
     * REINDEX - Mengekstrak fitur gambar lama yang belum memiliki fitur.
     */
    public function reindex(CbirService $cbir)
    {
        // Ambil gambar yang belum memiliki fitur
        $images = Image::whereNull('features')->get();

        $berhasil = 0;

        foreach ($images as $image) {
            try {
                // Ambil lokasi file gambar dari storage
                $path = Storage::disk('public')->path(
                    $image->image_path
                );

                // Ekstraksi fitur melalui Python
                $features = $cbir->extractFeatures(
                    $path,
                    basename($path)
                );

                // Simpan fitur ke database
                $image->update([
                    'features' => $features,
                ]);

                $berhasil++;

            } catch (Exception $e) {
                // Lewati gambar yang gagal diproses
                continue;
            }
        }

        return redirect()->route('images.index')
            ->with(
                'success',
                "Reindex selesai: {$berhasil} dari {$images->count()} gambar berhasil diproses."
            );
    }


/**
 * SEARCH (1) - Menampilkan form pencarian gambar.
 */
public function searchForm()
{
    return view('images.search');
}

/**
 * SEARCH (2) - Mencari gambar yang mirip dengan gambar query.
 */
public function search(Request $request, CbirService $cbir)
{
    $request->validate([
        'query_image' => 'required|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    $file = $request->file('query_image');

    // 1. Ekstrak fitur gambar query melalui Python
    try {
        $queryFeatures = $cbir->extractFeatures(
            $file->getRealPath(),
            $file->getClientOriginalName()
        );
    } catch (Exception $e) {
        return back()->with(
            'error',
            'Gagal mengekstrak fitur gambar query. (' . $e->getMessage() . ')'
        );
    }

    // 2. Bandingkan dengan gambar database yang sudah memiliki fitur
    $results = [];

    foreach (Image::whereNotNull('features')->get() as $image) {
        $score = $cbir->cosineSimilarity(
            $queryFeatures,
            $image->features
        );

        $results[] = [
            'image' => $image,
            'score' => $score,
            'label' => $this->labelKemiripan($score),
        ];
    }

    // 3. Urutkan dari skor terbesar, ambil 10 teratas
    usort($results, fn ($a, $b) => $b['score'] <=> $a['score']);
    $results = array_slice($results, 0, 10);

    // Tampilkan gambar query tanpa menyimpannya
    $queryPreview = 'data:' . $file->getMimeType() . ';base64,'
        . base64_encode(file_get_contents($file->getRealPath()));

    return view('images.results', compact('results', 'queryPreview'));
}

/**
 * SEARCH (3) - Mengubah skor menjadi label kemiripan.
 */
private function labelKemiripan(float $score): string
{
    if ($score >= 0.95) {
        return 'Hampir identik';
    } elseif ($score >= 0.80) {
        return 'Sangat mirip';
    } elseif ($score >= 0.50) {
        return 'Cukup mirip';
    }

    return 'Kurang mirip';
}

}
