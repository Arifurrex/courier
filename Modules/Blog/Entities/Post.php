<?php

namespace Modules\Blog\Entities;

use Illuminate\Database\Eloquent\Model;
use App\Core\Traits\SpatieLogsActivity;
use App\Models\User;
use App\Helpers\HelperTraits\FileHelper;
use Spatie\Translatable\HasTranslations;
use Modules\Blog\Events\PostDeletedEvent;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Spatie\Image\Manipulations;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class Post extends Model implements HasMedia
{

    use InteractsWithMedia;
    use
    // SpatieLogsActivity for save log activity
    SpatieLogsActivity,
    // FileHelper for upload files or images
    FileHelper,
    // HasTranslations for add translate for any field
    HasTranslations;

    protected $fillable = [
        'creator_id', // user id
        // post content
        'title',
        'slug',
        'content',
        'featurable_id',
        'featurable_type',
        // post config
        'published', // boolean - default = false
        'active', // boolean - default = true
        'visibility', // string:  public, auth_user, private (for creator post) - default = public
        'publish_on', // date
        'seo_title',
        'seo_description',
    ];


    protected $casts = [
        'published' => 'boolean',
        'active' => 'boolean',
        'publish_on' => 'datetime:Y-m-d H:i:00'
    ];

    public $translatable = ['title', 'content', 'seo_title', 'seo_description']; // Columns to translate

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('featured_image')->singleFile();
    }

    public function registerMediaConversions(Media $media = null): void
    {
        $this->addMediaConversion('preview')->fit(Manipulations::FIT_CROP, 300, 300)->nonQueued();
    }



    protected static function booted()
    {
        // when creating post
        static::creating(function ($post) {
            $slug = $post->slug ?? $post->title;
            $post->slug = Str::slug($slug);
            $post->creator_id = auth()->id();
        });

        // when updating post
        static::updating(function ($post) {
            $slug = $post->slug ?? $post->title;
            $post->slug = Str::slug($slug);
        });



        // when deleted post
        static::deleted(function ($post) {
            // delete all tags
            $post->tags()->detach();

            // remove image when deleted post
            if ($post->image && $post->image != null) {
                $post->deleteFile($post->image, self::DIRECTORY_IMAGE);
            }

            event(new PostDeletedEvent($post));
        });
    }



    /* ========================================= Relations ========================================= */

    public function creator()
    {
        return $this->belongsTo(User::class, 'creator_id');
    }


    // public function medias()
    // {
        // return $this->morphToMany(Media::class, 'mediable');
    // }


    public function tags()
    {
        return $this->morphToMany(Tag::class, 'taggable');
    }


    public function allCategories()
    {
        return $this->belongsToMany(Category::class, 'post_category');
    }

    public function categories()
    {
        return $this->belongsToMany(Category::class, 'post_category')->where('categories.active', 1);
    }


    public function getCategoryAttribute()
    {
        return $this->categories()->first();
    }


    public function allComments()
    {
        return $this->morphMany(Comment::class, 'commentable');
    }

    public function commentsLevel1()
    {
        return $this->morphMany(Comment::class, 'commentable')->whereIn('approved', [0, 1])->whereNull('parent_id');
    }


    public function approvedComments()
    {
        return $this->morphMany(Comment::class, 'commentable')->where('approved', 1);
    }


    public function comments()
    {
        $comments = $this->morphMany(Comment::class, 'commentable');
        if (auth()->check()) {
            $comments->where(function ($q) {
                $q->where('approved', 1);
                $q->orWhere(function ($q) {
                    $q->where('approved', 0)->where('creator_id', auth()->id());
                });
            });
        } else if (get_comment_author()) {
            $comments->where(function ($q) {
                $q->where('approved', 1);
                $q->orWhere(function ($q) {
                    $author = get_comment_author();
                    $q->where('approved', 0)->where('author_email', $author->author_email);
                });
            });
        } else {
            $comments->where('approved', 1);
        }
        return $comments;
    }






    /* ========================================= Scopes ========================================= */

    /*

    | Laravel convention অনুযায়ী যদি কোনো model-এর মধ্যে scopeSomeName নামে ফাংশন থাকে,
      তাহলে আপনি সরাসরি Model::someName() হিসেবে কল করতে পারবেন।

    | Post::showInFront()
    | Post::scopeShowInFront($query)

    এগুলোর কাজ হলো post টেবিল থেকে নির্দিষ্ট condition দিয়ে ডেটা ফিল্টার করা।

    এটা একটি Eloquent Local Scope।
    Scope মানে হচ্ছে আপনি বারবার যে query condition লিখেন, সেটাকে shortcut করে রাখলেন।
    এখানে shortcut হচ্ছে: where posts.active = 1
    */


    /**
     * * কেবল Active (সক্রিয়) পোস্টগুলো ফিল্টার করে দেখাবে
     *
     * Scope a query to only include active rows.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     *
     * $query Laravel নিজে builder হিসেবে পাঠিয়ে দেয়।
     * select * from posts where posts.active = 0;
     *
     *  intval($status) = 1; // true
     *  intval($status) = 0; // false
     */
    public function scopeActive($query, $status = true)
    {
        return $query->where('posts.active', intval($status));
    }



    /**
     * কেবল Published (প্রকাশিত) পোস্টগুলো ফিল্টার করে দেখাবে
     *
     * Scope a query to only include published rows.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     *
     * $query হলো Eloquent\Builder object।
     * Laravel স্বয়ংক্রিয়ভাবে scope call করার সময় এটি inject করে।
     * আপনি নিজে $query দিতে হবে না।

     * SELECT * FROM posts WHERE posts.published = 1; -- যদি $status = true
     * SELECT * FROM posts WHERE posts.published = 0; -- যদি $status = false

     */
    public function scopePublished($query, $status = true)
    {
        return $query->where('posts.published', intval($status));
    }




    /**
     * কেবল নির্দিষ্ট visibility (public/private/auth_user ইত্যাদি) পোস্টগুলো ফিল্টার করে দেখাবে।
     * Scope a query to only include visibility rows.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     *
     * Post::visibility('public')->get();     // শুধু public পোস্ট
     * Post::visibility('auth_user')->get();  // শুধু auth_user পোস্ট
     *
     */
    public function scopeVisibility($query, $type = 'public')
    {
        return $query->where('posts.visibility', $type);
    }



    /**
     * নির্দিষ্ট visibility type এর পোস্টগুলোকে মূল query-তে OR condition দিয়ে যুক্ত করবে।
     * Scope a query to only include visibility rows.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     *
     *  Post::visibility('public')->orVisibility('auth_user')->get();
     *  ফলাফল: public পোস্ট + auth_user visibility পোস্ট
     */
    public function scopeOrVisibility($query, $type)
    {
        if ($type) {
            return $query->orWhere('posts.visibility', $type);
        }
    }



    /**
     *
     * নির্দিষ্ট তারিখ পর্যন্ত প্রকাশিত বা publish_on ফাঁকা থাকা পোস্টগুলোকে ফিল্টার করবে।
     * Scope a query to only include publish_on after current date rows.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query  Laravel স্বয়ংক্রিয়ভাবে inject করে দেয়।
     * @return \Illuminate\Database\Eloquent\Builder
     *
     * Post::publishOn()->get(); // শুধু current date পর্যন্ত প্রকাশিত পোস্ট
     * Post::publishOn('2025-09-20 12:00:00')->get(); // নির্দিষ্ট date পর্যন্ত প্রকাশিত পোস্ট
     *
     */
    public function scopePublishOn($query, $date = null)
    {
        $date = is_null($date) ? date('Y-m-d H:i:s') : $date;
        return $query->where(function($sub_query) use ($date) {
            return $sub_query->where('posts.publish_on', '<=', $date)->orWhereNull('publish_on');
        });
    }



    /**
     * Scope a query to only include show in front rows.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     *
     * কেবল সেই পোস্টগুলো ফিল্টার করবে যেগুলো front-end এ দেখানো উচিত:
     * - Active (সক্রিয়) পোস্ট
     * - Published (প্রকাশিত) পোস্ট
     * - Publish date বর্তমান বা পূর্বের
     * - Visibility অনুযায়ী: public বা যদি user logged in থাকে, auth_user পোস্টও
     *
     * Post::showInFront()->get();
     *
     * - এই scope অন্যান্য scopes (active, published, publishOn, visibility, orVisibility) কে chain করে।
     * - Logged-in user থাকলে 'auth_user' visibility পোস্টও অন্তর্ভুক্ত হয়।
     */

    public function scopeShowInFront($query)
    {
        $q = $query->active()
                   ->published()
                   ->publishOn()
                   ->where(function($sub_query) {
                        $sub_query->visibility();
                        if (auth()->check()) {
                            $sub_query->orVisibility('auth_user');
                        }
        });
        return $q;
    }

}
