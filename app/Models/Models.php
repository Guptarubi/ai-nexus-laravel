<?php
// ════════════════════════════════
// app/Models/HeroSection.php
// ════════════════════════════════
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class HeroSection extends Model {
    protected $fillable = ['badge_text','headline','headline_highlight','subheadline',
        'cta_primary_text','cta_primary_url','cta_secondary_text','cta_secondary_url','image','is_active'];
    protected $casts = ['is_active' => 'boolean'];
}

// ════════════════════════════════
// app/Models/Service.php
// ════════════════════════════════
class Service extends Model {
    protected $fillable = ['title','slug','short_description','description','icon',
        'image','color','sort_order','is_active','is_featured'];
    protected $casts = ['is_active'=>'boolean','is_featured'=>'boolean'];
    public function getRouteKeyName() { return 'slug'; }
}

// ════════════════════════════════
// app/Models/BlogCategory.php
// ════════════════════════════════
class BlogCategory extends Model {
    protected $fillable = ['name','slug','description','color','is_active'];
    public function posts() { return $this->hasMany(BlogPost::class); }
}

// ════════════════════════════════
// app/Models/Tag.php
// ════════════════════════════════
class Tag extends Model {
    protected $fillable = ['name','slug'];
    public function posts() { return $this->belongsToMany(BlogPost::class,'blog_post_tag'); }
}

// ════════════════════════════════
// app/Models/BlogPost.php
// ════════════════════════════════
class BlogPost extends Model {
    protected $fillable = ['blog_category_id','user_id','title','slug','excerpt','content',
        'featured_image','seo_title','seo_description','seo_keywords',
        'status','is_featured','views','published_at'];
    protected $casts = ['is_featured'=>'boolean','published_at'=>'datetime'];

    public function category() { return $this->belongsTo(BlogCategory::class,'blog_category_id'); }
    public function author()   { return $this->belongsTo(User::class,'user_id'); }
    public function tags()     { return $this->belongsToMany(Tag::class,'blog_post_tag'); }

    public function scopePublished($q) { return $q->where('status','published'); }
    public function scopeFeatured($q)  { return $q->where('is_featured',true); }
    public function getRouteKeyName()  { return 'slug'; }
}

// ════════════════════════════════
// app/Models/TeamMember.php
// ════════════════════════════════
class TeamMember extends Model {
    protected $fillable = ['name','role','bio','photo','linkedin','twitter','github','sort_order','is_active'];
    protected $casts = ['is_active'=>'boolean'];
}

// ════════════════════════════════
// app/Models/Testimonial.php
// ════════════════════════════════
class Testimonial extends Model {
    protected $fillable = ['name','company','role','content','avatar','rating','sort_order','is_active'];
    protected $casts = ['is_active'=>'boolean'];
}

// ════════════════════════════════
// app/Models/Contact.php
// ════════════════════════════════
class Contact extends Model {
    protected $fillable = ['name','email','phone','subject','message','is_read','read_at'];
    protected $casts = ['is_read'=>'boolean','read_at'=>'datetime'];
}

// ════════════════════════════════
// app/Models/Subscriber.php
// ════════════════════════════════
class Subscriber extends Model {
    protected $fillable = ['email','is_active'];
    protected $casts = ['is_active'=>'boolean'];
}

// ════════════════════════════════
// app/Models/Setting.php
// ════════════════════════════════
class Setting extends Model {
    protected $fillable = ['key','value'];
    public static function get(string $key, $default = null) {
        return static::where('key',$key)->value('value') ?? $default;
    }
    public static function set(string $key, $value): void {
        static::updateOrCreate(['key'=>$key],['value'=>$value]);
    }
}
