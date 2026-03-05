<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\DokumenSurat;


class Surat extends Model
{
    use HasFactory;

    protected $table = 'surats';

    protected $fillable = [
        'no_agenda_sium',
        'nomor_surat',
        'hal',
        'tanggal_diterima',
        'isi_disposisi',
        'status',
        'jenis_surat',
        'pengirim',
        'tujuan',
        'keterangan',
        'file_surat',
        'user_id',
    ];

    protected $casts = [
        'tanggal_diterima' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    
public function dokumenSurats()
{
    return $this->hasMany(DokumenSurat::class, 'surat_id');
}


    public function getStatusBadgeAttribute()
    {
        return match($this->status) {
            'selesai' => 'success',
            'proses' => 'warning',
            'pending' => 'secondary',
            default => 'info',
        };
    }

    public function scopeByMonthYear($query, $month, $year)
    {
        return $query->whereYear('tanggal_diterima', $year)
                     ->whereMonth('tanggal_diterima', $month);
    }

    public function scopeByJenis($query, $jenis)
    {
        return $query->where('jenis_surat', $jenis);
    }

    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }
}