<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class Brand extends Model {
    protected $fillable = ['user_id','company_name','address','color','logo_path','favicon_path','contact_email','phone','website','socials','banner_path','banner_url','custom_css'];
    protected $casts = ['socials'=>'array'];
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
}
