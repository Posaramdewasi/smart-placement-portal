<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

#[Fillable([
    'enrollment_number',
    'first_name',
    'last_name',
    'email',
    'phone',
    'date_of_birth',
    'gender',
    'department',
    'semester',
    'cgpa',
    'address',
    'city',
    'state',
    'pincode',
    'photo_path',
    'resume_path',
    'placement_status',
    'user_id',
])]
class Student extends Model
{
    use SoftDeletes;

    public const PLACEMENT_STATUSES = [
        'pending' => 'Pending',
        'ready' => 'Ready for Placement',
        'placed' => 'Placed',
        'not_interested' => 'Not Interested',
    ];

    public const GENDERS = [
        'male' => 'Male',
        'female' => 'Female',
        'other' => 'Other',
    ];

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
            'cgpa' => 'decimal:2',
            'semester' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function jobApplications(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(JobApplication::class);
    }

    public function acceptedOffers(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->jobApplications()->where('offer_status', 'accepted');
    }

    protected function fullName(): Attribute
    {
        return Attribute::get(fn (): string => trim("{$this->first_name} {$this->last_name}"));
    }

    protected function photoUrl(): Attribute
    {
        return Attribute::get(fn (): ?string => $this->photo_path
            ? Storage::disk('public')->url($this->photo_path)
            : null);
    }

    protected function resumeUrl(): Attribute
    {
        return Attribute::get(fn (): ?string => $this->resume_path
            ? Storage::disk('public')->url($this->resume_path)
            : null);
    }

    protected function placementStatusLabel(): Attribute
    {
        return Attribute::get(fn (): string => self::PLACEMENT_STATUSES[$this->placement_status] ?? ucfirst($this->placement_status));
    }

    public function deleteUploadedFiles(): void
    {
        if ($this->photo_path) {
            Storage::disk('public')->delete($this->photo_path);
        }

        if ($this->resume_path) {
            Storage::disk('public')->delete($this->resume_path);
        }
    }
}
