<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StrukturPosition;
use Illuminate\Http\Request;

class StrukturOrganisasiController extends Controller
{
    private array $categories = [
        'pelindung' => 'Pelindung',
        'dewan-penyantun' => 'Dewan Penyantun',
        'dewan-kehormatan' => 'Dewan Kehormatan',
        'ketua-umum' => 'Ketua Umum',
        'wakil-ketua' => 'Wakil Ketua',
        'sekretariat' => 'Sekretariat',
        'bendahara' => 'Bendahara',
        'audit' => 'Audit Internal',
        'bidang-pembinaan-prestasi' => 'Bidang Pembinaan Prestasi',
        'bidang-pendidikan-penataran' => 'Bidang Pendidikan & Penataran',
        'bidang-sport-science' => 'Bidang Sport Science & IPTEK',
        'bidang-kesehatan' => 'Bidang Kesehatan, Psikologi & Nutrisi',
        'bidang-pembinaan-organisasi' => 'Bidang Pembinaan Organisasi',
        'bidang-hukum' => 'Bidang Pembinaan Hukum',
        'bidang-litbang' => 'Bidang Penelitian & Pengembangan',
        'bidang-perencanaan-anggaran' => 'Bidang Perencanaan & Anggaran',
        'bidang-umum-perlengkapan' => 'Bidang Umum & Perlengkapan',
        'bidang-pengumpulan-data' => 'Bidang Pengumpulan Data',
        'bidang-media-humas' => 'Bidang Media Humas',
        'bidang-kerjasama-hal' => 'Bidang Kerjasama & HAL',
        'bidang-sdm-kesejahteraan' => 'Bidang SDM & Kesejahteraan',
    ];

    public function index(Request $request)
    {
        $q = (string) $request->input('q', '');
        $category = (string) $request->input('category', '');

        $query = StrukturPosition::query();
        if ($category && isset($this->categories[$category])) {
            $query->where('category', $category);
        }
        if ($q !== '') {
            $query->where(function ($sub) use ($q) {
                $sub->where('name', 'like', '%'.$q.'%')
                    ->orWhere('title', 'like', '%'.$q.'%');
            });
        }

        $positions = $query->orderBy('category')->orderBy('sort_order')->get();

        return view('admin.struktur.index', [
            'positions' => $positions,
            'categories' => $this->categories,
            'q' => $q,
            'activeCategory' => $category,
        ]);
    }

    public function create()
    {
        return view('admin.struktur.create', [
            'categories' => $this->categories,
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);
        if ($request->hasFile('photo')) {
            $imageData = base64_encode(file_get_contents($request->file('photo')->getRealPath()));
            $data['photo_path'] = 'data:' . $request->file('photo')->getMimeType() . ';base64,' . $imageData;
        }
        StrukturPosition::create($data);
        return redirect()->route('admin.struktur.index')->with('success', 'Data struktur berhasil ditambahkan.');
    }

    public function edit(StrukturPosition $struktur)
    {
        return view('admin.struktur.edit', [
            'position' => $struktur,
            'categories' => $this->categories,
        ]);
    }

    public function update(Request $request, StrukturPosition $struktur)
    {
        $data = $this->validateData($request, $struktur->id);
        if ($request->hasFile('photo')) {
            $imageData = base64_encode(file_get_contents($request->file('photo')->getRealPath()));
            $data['photo_path'] = 'data:' . $request->file('photo')->getMimeType() . ';base64,' . $imageData;
        }
        $struktur->update($data);
        return redirect()->route('admin.struktur.index')->with('success', 'Data struktur berhasil diperbarui.');
    }

    public function destroy(StrukturPosition $struktur)
    {
        $struktur->delete();
        return redirect()->route('admin.struktur.index')->with('success', 'Data struktur berhasil dihapus.');
    }

    private function validateData(Request $request, ?int $id = null): array
    {
        return $request->validate([
            'category' => ['required', 'string', 'max:100', 'in:' . implode(',', array_keys($this->categories))],
            'name' => ['required', 'string', 'max:255'],
            'title' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'between:-1000,1000'],
            'photo' => ['nullable', 'image', 'max:5120'],
        ]);
    }
}
