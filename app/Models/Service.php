<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Service extends Model
{
    use HasFactory;
    protected $fillable = ['name', 'price', 'duration_minutes'];
    protected $casts = ['price' => 'decimal:2'];
    public function masters(): BelongsToMany { return $this->belongsToMany(User::class, 'master_service', 'service_id', 'user_id')->withTimestamps(); }
    public function applications(): HasMany { return $this->hasMany(Application::class); }
}