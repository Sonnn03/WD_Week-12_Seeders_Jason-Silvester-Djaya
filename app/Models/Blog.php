<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Blog extends Model
{
    use HasFactory;

    protected $table = 'table_blog';

    protected $fillable = ['judul','kategori','user_id','gambar','ringkasan','link','tanggal_terbit',];

    protected $with = ['user'];
    
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}