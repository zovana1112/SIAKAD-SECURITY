<?php
namespace App\Http\Controllers;
use App\Models\Mahasiswa;
use App\Http\Requests\StoreMahasiswaSecureRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
class MahasiswaController extends Controller {
    public function dashboard() {
        return view('dashboard', [
            'total'=>Mahasiswa::count(),
            'terbaru'=>Mahasiswa::latest()->take(5)->get()
        ]);
    }
    public function index(Request $request) {
        $keyword = trim((string)$request->query('search', ''));
        $mahasiswa = Mahasiswa::query()
            ->when($keyword, fn($q) => $q->where(fn($sub) => $sub->where('nama_lengkap','like',"%{$keyword}%")->orWhere('nim','like',"%{$keyword}%")->orWhere('program_studi','like',"%{$keyword}%")))
            ->latest()->paginate(10)->withQueryString();
        return view('mahasiswa.index', compact('mahasiswa','keyword'));
    }
    public function create() { return view('mahasiswa.create', ['mahasiswa'=>new Mahasiswa()]); }
    public function store(StoreMahasiswaSecureRequest $request) {
        $data = $request->validated();
        if ($request->hasFile('foto')) $data['foto'] = $request->file('foto')->store('foto-mahasiswa','public');
        Mahasiswa::create($data);
        return redirect()->route('mahasiswa.index')->with('success','Data mahasiswa berhasil ditambahkan.');
    }
    public function show(Mahasiswa $mahasiswa) { return view('mahasiswa.show', compact('mahasiswa')); }
    public function edit(Mahasiswa $mahasiswa) { return view('mahasiswa.edit', compact('mahasiswa')); }
    public function update(StoreMahasiswaSecureRequest $request, Mahasiswa $mahasiswa) {
        $data = $request->validated();
        if ($request->hasFile('foto')) {
            if ($mahasiswa->foto) Storage::disk('public')->delete($mahasiswa->foto);
            $data['foto'] = $request->file('foto')->store('foto-mahasiswa','public');
        } else unset($data['foto']);
        $mahasiswa->update($data);
        return redirect()->route('mahasiswa.index')->with('success','Data mahasiswa berhasil diperbarui.');
    }
    public function destroy(Mahasiswa $mahasiswa) {
        if ($mahasiswa->foto) Storage::disk('public')->delete($mahasiswa->foto);
        $mahasiswa->delete();
        return redirect()->route('mahasiswa.index')->with('success','Data mahasiswa berhasil dihapus.');
    }
}
