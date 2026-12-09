<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MediaFile extends TenantModel
{
    protected $table = 'media_files';
    protected $guarded = ['*'];

    protected function casts(): array
    {
        return [
            'size_bytes' => 'integer',
        ];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class, 'tenant_id');
    }

    public function uploadedBy(): BelongsTo
    {
        return $this->belongsTo(TenantMembership::class, 'uploaded_by_id');
    }

    public function candidateProfiles(): HasMany
    {
        return $this->hasMany(CandidateProfile::class, 'photo_id');
    }

    public function questionAttachments(): HasMany
    {
        return $this->hasMany(QuestionAttachment::class, 'media_file_id');
    }

    public function instructorProfiles(): HasMany
    {
        return $this->hasMany(InstructorProfile::class, 'photo_id');
    }

    public function courses(): HasMany
    {
        return $this->hasMany(Course::class, 'thumbnail_id');
    }

    public function lessonResources(): HasMany
    {
        return $this->hasMany(LessonResource::class, 'media_file_id');
    }

    public function assignmentSubmissions(): HasMany
    {
        return $this->hasMany(AssignmentSubmission::class, 'media_file_id');
    }

    public function productFiles(): HasMany
    {
        return $this->hasMany(ProductFile::class, 'media_file_id');
    }

    public function certificateTemplates(): HasMany
    {
        return $this->hasMany(CertificateTemplate::class, 'background_id');
    }

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class, 'media_file_id');
    }

    public function storefrontSettingsByLogo(): HasMany
    {
        return $this->hasMany(StorefrontSetting::class, 'logo_id');
    }

    public function storefrontSettingsByFavicon(): HasMany
    {
        return $this->hasMany(StorefrontSetting::class, 'favicon_id');
    }

    public function ticketAttachments(): HasMany
    {
        return $this->hasMany(TicketAttachment::class, 'media_file_id');
    }
}
