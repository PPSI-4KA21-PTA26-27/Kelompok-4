<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Ulasan extends Model {
    protected $table = 'ulasan';
    protected $guarded = [];
    protected $hidden = ['token'];
    public function getFotoUrlAttribute(): ?string { return $this->foto ? asset('storage/'.$this->foto) : null; }
    public function getInisialAttribute(): string {
        return collect(preg_split('/\s+/', trim($this->nama)))->take(2)->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('');
    }
}
