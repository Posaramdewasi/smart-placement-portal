<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

#[Fillable([
    'name',
    'slug',
    'logo_path',
    'industry',
    'website',
    'description',
    'eligibility_criteria',
    'min_cgpa',
    'allowed_branches',
    'package_min',
    'package_max',
    'package_currency',
    'location_city',
    'location_state',
    'location_country',
    'location_address',
    'hr_name',
    'hr_email',
    'hr_phone',
    'hr_designation',
    'is_active',
])]
class Company extends Model
{
    use SoftDeletes;

    protected function casts(): array
    {
        return [
            'min_cgpa' => 'decimal:2',
            'package_min' => 'decimal:2',
            'package_max' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function placementDrives(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(PlacementDrive::class);
    }

    protected function logoUrl(): Attribute
    {
        return Attribute::get(fn (): ?string => $this->logo_path
            ? Storage::disk('public')->url($this->logo_path)
            : null);
    }

    protected function packageRange(): Attribute
    {
        return Attribute::get(function (): string {
            if ($this->package_min === null && $this->package_max === null) {
                return 'Not specified';
            }

            $currency = $this->package_currency ?: 'INR';
            $min = $this->package_min !== null ? number_format((float) $this->package_min, 2) : 'N/A';
            $max = $this->package_max !== null ? number_format((float) $this->package_max, 2) : 'N/A';

            return "{$currency} {$min} - {$max} LPA";
        });
    }

    protected function fullLocation(): Attribute
    {
        return Attribute::get(function (): string {
            $parts = array_filter([
                $this->location_city,
                $this->location_state,
                $this->location_country,
            ]);

            return $parts ? implode(', ', $parts) : 'Not specified';
        });
    }

    public static function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($name);
        $slug = $baseSlug;
        $counter = 1;

        while (static::query()
            ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
            ->where('slug', $slug)
            ->exists()) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        return $slug;
    }

    public function deleteUploadedFiles(): void
    {
        if ($this->logo_path) {
            Storage::disk('public')->delete($this->logo_path);
        }
    }
}
