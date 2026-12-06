<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
class StoreMahasiswaSecureRequest extends FormRequest {
    public function authorize(): bool { return auth()->check(); }
    public function rules(): array {
        $id = $this->route('mahasiswa')?->id;
        return [
            'nim'=>['required','regex:/^[0-9]{10}$/',Rule::unique('mahasiswas','nim')->ignore($id)],
            'nama_lengkap'=>['required','string','max:100',"regex:/^[a-zA-Z\\s\\.\\']+$/"],
            'program_studi'=>['required',Rule::in(['Informatika','Sistem Informasi','Teknik Komputer'])],
            'angkatan'=>['required','integer','between:2018,'.date('Y')],
            'catatan'=>['nullable','string','max:1000'],
            'foto'=>['nullable','file','image','mimes:jpg,jpeg,png','max:2048','dimensions:min_width=100,min_height=100']
        ];
    }
    public function messages(): array {
        return [
            'nim.regex'=>'NIM harus tepat 10 digit angka.',
            'nama_lengkap.regex'=>'Nama hanya boleh berisi huruf, spasi, titik, dan apostrof.',
            'foto.image'=>'File foto harus berupa gambar yang valid.',
            'foto.mimes'=>'Foto hanya boleh JPG, JPEG, atau PNG.',
            'foto.max'=>'Ukuran foto maksimal 2 MB.',
            'foto.dimensions'=>'Dimensi foto minimal 100 x 100 piksel.'
        ];
    }
}
