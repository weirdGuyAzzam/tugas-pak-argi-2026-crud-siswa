<?php

namespace App\Exports;

use App\Models\Siswa;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;

class SiswaExport implements FromCollection
{
    public function collection(): Collection
    {
      return Siswa::select('id', 'nisn', 'nama', 'jenis_kelamin', 'kelas', 'alamat')->get();
    }

    public function headings(): array
    {
      return [
        'ID',
        'NISN',
        'Nama Lengkap',
        'Jenis Kelamin',
        'Kelas',
        'Alamat',
      ];
    }
}
