<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class Property extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'slug', 'type', 'status', 'price', 'price_period',
        'address', 'city', 'province', 'district', 'description',
        'bedrooms', 'bathrooms', 'floors', 'building_area', 'land_area',
        'certificate', 'facing', 'condition', 'garage', 'is_furnished',
        'whatsapp', 'contact_name', 'images', 'main_image',
        'is_featured', 'is_active', 'views', 'latitude', 'longitude'
    ];

    protected $casts = [
        'images' => 'array',
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
        'is_furnished' => 'boolean',
        'price' => 'decimal:2',
        'building_area' => 'decimal:2',
        'land_area' => 'decimal:2',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($property) {
            if (empty($property->slug)) {
                $property->slug = Str::slug($property->title) . '-' . Str::random(6);
            }
        });
    }

    public function scopeActive($query) { return $query->where('is_active', true); }
    public function scopeFeatured($query) { return $query->where('is_featured', true); }

    public function getFormattedPriceAttribute()
    {
        if ($this->price >= 1000000000) {
            return 'Rp ' . number_format($this->price / 1000000000, 2, ',', '.') . ' M';
        } elseif ($this->price >= 1000000) {
            return 'Rp ' . number_format($this->price / 1000000, 0, ',', '.') . ' Jt';
        }
        return 'Rp ' . number_format($this->price, 0, ',', '.');
    }

    public function getMainImageUrlAttribute()
    {
        if ($this->main_image) {
            return asset('storage/properties/' . $this->main_image);
        }
        if ($this->images && count($this->images) > 0) {
            return asset('storage/properties/' . $this->images[0]);
        }
        return asset('images/no-image.jpg');
    }

    public function getWhatsappLinkAttribute()
    {
        $wa = preg_replace('/[^0-9]/', '', $this->whatsapp ?? '628123456789');
        if (str_starts_with($wa, '0')) {
            $wa = '62' . substr($wa, 1);
        }
        $msg = urlencode("Halo, saya tertarik dengan properti: {$this->title} - {$this->address}. Apakah masih tersedia?");
        return "https://wa.me/{$wa}?text={$msg}";
    }
}
