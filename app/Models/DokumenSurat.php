<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DokumenSurat extends Model
{
    use HasFactory;

    protected $fillable = [
        'surat_id',
        'nama_file',
        'path_file',
        'tipe_file',
        'ukuran_file',
        'urutan',
    ];

    public function surat()
    {
        return $this->belongsTo(Surat::class);
    }

    public function getFormattedSizeAttribute()
    {
        $bytes = $this->ukuran_file;
        
        if ($bytes >= 1073741824) {
            return number_format($bytes / 1073741824, 2) . ' GB';
        } elseif ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        } elseif ($bytes >= 1024) {
            return number_format($bytes / 1024, 2) . ' KB';
        }
        
        return $bytes . ' bytes';
    }
}