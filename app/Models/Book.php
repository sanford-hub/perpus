<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'author',
        'description',
        'cover_image',
    ];

    public function loans()
    {
        return $this->hasMany(Loan::class);
    }

    public function activeLoanCount(): int
    {
        return $this->loans()->whereNull('returned_at')->count();
    }

    public function getCoverUrl(): string
    {
        if ($this->cover_image) {
            return asset('storage/book-covers/' . $this->cover_image);
        }
        
        // Generate default SVG cover
        $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="220" height="300" viewBox="0 0 220 300">
                    <defs>
                        <linearGradient id="grad" x1="0%" y1="0%" x2="0%" y2="100%">
                            <stop offset="0%" style="stop-color:#667eea;stop-opacity:1" />
                            <stop offset="100%" style="stop-color:#764ba2;stop-opacity:1" />
                        </linearGradient>
                    </defs>
                    <rect width="220" height="300" fill="url(#grad)"/>
                    <text x="110" y="150" font-size="80" text-anchor="middle" fill="#ffffff" dominant-baseline="central">📖</text>
                </svg>';
        
        return 'data:image/svg+xml;base64,' . base64_encode($svg);
    }
}
