<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class TeamMember extends Model {
    protected $fillable = ['owner_id','name','email','phone','role','status'];
    public function owner(): BelongsTo { return $this->belongsTo(User::class,'owner_id'); }
}
