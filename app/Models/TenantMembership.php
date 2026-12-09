<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TenantMembership extends TenantModel
{
    protected $table = 'tenant_memberships';
    protected $guarded = ['*'];

    protected function casts(): array
    {
        return [
            'joined_at' => 'datetime',
        ];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class, 'tenant_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function roleAssignments(): HasMany
    {
        return $this->hasMany(RoleAssignment::class, 'membership_id');
    }

    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class, 'actor_membership_id');
    }

    public function mediaFiles(): HasMany
    {
        return $this->hasMany(MediaFile::class, 'uploaded_by_id');
    }

    public function subscriptionChanges(): HasMany
    {
        return $this->hasMany(SubscriptionChange::class, 'requested_by_id');
    }

    public function candidateProfiles(): HasMany
    {
        return $this->hasMany(CandidateProfile::class, 'membership_id');
    }

    public function questionBanks(): HasMany
    {
        return $this->hasMany(QuestionBank::class, 'created_by_id');
    }

    public function questions(): HasMany
    {
        return $this->hasMany(Question::class, 'created_by_id');
    }

    public function examinations(): HasMany
    {
        return $this->hasMany(Examination::class, 'created_by_id');
    }

    public function invigilatorAssignments(): HasMany
    {
        return $this->hasMany(InvigilatorAssignment::class, 'membership_id');
    }

    public function examAttempts(): HasMany
    {
        return $this->hasMany(ExamAttempt::class, 'membership_id');
    }

    public function attemptAnswers(): HasMany
    {
        return $this->hasMany(AttemptAnswer::class, 'graded_by_id');
    }

    public function examResultAdjustments(): HasMany
    {
        return $this->hasMany(ExamResultAdjustment::class, 'adjusted_by_id');
    }

    public function examIncidents(): HasMany
    {
        return $this->hasMany(ExamIncident::class, 'reported_by_id');
    }

    public function studentProfiles(): HasMany
    {
        return $this->hasMany(StudentProfile::class, 'membership_id');
    }

    public function instructorProfiles(): HasMany
    {
        return $this->hasMany(InstructorProfile::class, 'membership_id');
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class, 'membership_id');
    }

    public function assignmentFeedback(): HasMany
    {
        return $this->hasMany(AssignmentFeedback::class, 'membership_id');
    }

    public function courseReviews(): HasMany
    {
        return $this->hasMany(CourseReview::class, 'membership_id');
    }

    public function courseAnnouncements(): HasMany
    {
        return $this->hasMany(CourseAnnouncement::class, 'author_id');
    }

    public function sessionAttendance(): HasMany
    {
        return $this->hasMany(SessionAttendance::class, 'membership_id');
    }

    public function carts(): HasMany
    {
        return $this->hasMany(Cart::class, 'membership_id');
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'membership_id');
    }

    public function couponUsages(): HasMany
    {
        return $this->hasMany(CouponUsage::class, 'membership_id');
    }

    public function productEntitlements(): HasMany
    {
        return $this->hasMany(ProductEntitlement::class, 'membership_id');
    }

    public function certificates(): HasMany
    {
        return $this->hasMany(Certificate::class, 'membership_id');
    }

    public function certificateRevocations(): HasMany
    {
        return $this->hasMany(CertificateRevocation::class, 'membership_id');
    }

    public function announcements(): HasMany
    {
        return $this->hasMany(Announcement::class, 'author_id');
    }

    public function discussions(): HasMany
    {
        return $this->hasMany(Discussion::class, 'author_id');
    }

    public function discussionReplies(): HasMany
    {
        return $this->hasMany(DiscussionReply::class, 'author_id');
    }

    public function conversationMembers(): HasMany
    {
        return $this->hasMany(ConversationMember::class, 'membership_id');
    }

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class, 'sender_id');
    }

    public function tenantNotifications(): HasMany
    {
        return $this->hasMany(TenantNotification::class, 'membership_id');
    }

    public function notificationPreferences(): HasMany
    {
        return $this->hasMany(NotificationPreference::class, 'membership_id');
    }

    public function supportTickets(): HasMany
    {
        return $this->hasMany(SupportTicket::class, 'membership_id');
    }

    public function ticketReplies(): HasMany
    {
        return $this->hasMany(TicketReply::class, 'membership_id');
    }
}
