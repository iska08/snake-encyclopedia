<?php

namespace App\Http\Requests\Management;

use App\Models\Management\Ular;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveUlarRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        $rules = [
            'taksonomi_id' => ['required', 'exists:taksonomis,id'],
            'tingkat_bisa_id' => ['required', 'exists:tingkat_bisas,id'],
            'reproduksi_id' => ['required', 'exists:cara_berkembang_biaks,id'],
            'nama_lokal' => ['required', 'string', 'max:100'],
            'nama_ilmiah' => ['required', 'string', 'max:100'],
            'nama_inggris' => ['nullable', 'string', 'max:100'],
            'status_konservasi' => ['nullable', 'in:LC,NT,VU,EN,CR,EW,EX'],
            'deskripsi_umum' => ['nullable', 'string', 'required_with:deskripsi_umum_en'],
            'deskripsi_umum_en' => ['nullable', 'string', 'required_with:deskripsi_umum'],
            'ciri_fisik' => [
                'nullable',
                'array:panjang_rata_rata_cm,panjang_maksimum_cm,warna_dominan,warna_dominan_en,pola_tubuh,pola_tubuh_en,bentuk_kepala,bentuk_kepala_en,bentuk_pupil,ciri_khas_lain,ciri_khas_lain_en',
            ],
            'ciri_fisik.panjang_rata_rata_cm' => ['nullable', 'numeric', 'min:0', 'max:999.99'],
            'ciri_fisik.panjang_maksimum_cm' => ['nullable', 'numeric', 'min:0', 'max:999.99'],
            'ciri_fisik.warna_dominan' => ['nullable', 'string', 'max:100', 'required_with:ciri_fisik.warna_dominan_en'],
            'ciri_fisik.warna_dominan_en' => ['nullable', 'string', 'max:100', 'required_with:ciri_fisik.warna_dominan'],
            'ciri_fisik.pola_tubuh' => ['nullable', 'string', 'max:100', 'required_with:ciri_fisik.pola_tubuh_en'],
            'ciri_fisik.pola_tubuh_en' => ['nullable', 'string', 'max:100', 'required_with:ciri_fisik.pola_tubuh'],
            'ciri_fisik.bentuk_kepala' => ['nullable', 'string', 'max:50', 'required_with:ciri_fisik.bentuk_kepala_en'],
            'ciri_fisik.bentuk_kepala_en' => ['nullable', 'string', 'max:50', 'required_with:ciri_fisik.bentuk_kepala'],
            'ciri_fisik.bentuk_pupil' => ['nullable', 'in:Bulat,Vertikal,Horizontal'],
            'ciri_fisik.ciri_khas_lain' => ['nullable', 'string', 'required_with:ciri_fisik.ciri_khas_lain_en'],
            'ciri_fisik.ciri_khas_lain_en' => ['nullable', 'string', 'required_with:ciri_fisik.ciri_khas_lain'],
            'habitat' => [
                'nullable',
                'array:tipe_habitat,tipe_habitat_en,wilayah_penyebaran,wilayah_penyebaran_en,ketinggian_mdpl,ketinggian_mdpl_en,aktivitas,makanan_utama,makanan_utama_en',
            ],
            'habitat.tipe_habitat' => ['nullable', 'string', 'max:150', 'required_with:habitat.tipe_habitat_en'],
            'habitat.tipe_habitat_en' => ['nullable', 'string', 'max:150', 'required_with:habitat.tipe_habitat'],
            'habitat.wilayah_penyebaran' => [
                'nullable',
                'string',
                'required_with:habitat.wilayah_penyebaran_en,habitat.tipe_habitat,habitat.tipe_habitat_en,habitat.ketinggian_mdpl,habitat.ketinggian_mdpl_en,habitat.aktivitas,habitat.makanan_utama,habitat.makanan_utama_en',
            ],
            'habitat.wilayah_penyebaran_en' => ['nullable', 'string', 'required_with:habitat.wilayah_penyebaran'],
            'habitat.ketinggian_mdpl' => ['nullable', 'string', 'max:50', 'required_with:habitat.ketinggian_mdpl_en'],
            'habitat.ketinggian_mdpl_en' => ['nullable', 'string', 'max:50', 'required_with:habitat.ketinggian_mdpl'],
            'habitat.aktivitas' => ['nullable', 'in:Diurnal,Nokturnal,Krepuskular'],
            'habitat.makanan_utama' => ['nullable', 'string', 'required_with:habitat.makanan_utama_en'],
            'habitat.makanan_utama_en' => ['nullable', 'string', 'required_with:habitat.makanan_utama'],
        ];

        $ular = $this->route('ular');

        if ($this->isMethod('put') && $ular instanceof Ular) {
            $rules += [
                'galeris' => ['nullable', 'array'],
                'galeris.*' => ['array:id,caption,caption_en'],
                'galeris.*.id' => [
                    'required',
                    'integer',
                    Rule::exists('galeris', 'id')->where('ular_id', $ular->getKey()),
                ],
                'galeris.*.caption' => ['present', 'nullable', 'string', 'max:255', 'required_with:galeris.*.caption_en'],
                'galeris.*.caption_en' => ['present', 'nullable', 'string', 'max:255', 'required_with:galeris.*.caption'],
            ];
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'required_with' => __('ui.snake.translation_required'),
        ];
    }
}
