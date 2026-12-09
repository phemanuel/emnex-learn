<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tenant extends Model
{
    protected $table = 'tenants';
    protected $guarded = ['*'];

    protected function casts(): array
    {
        return [
            'settings' => 'array',
        ];
    }

    public function tenantDomains(): HasMany
    {
        return $this->hasMany(TenantDomain::class, 'tenant_id');
    }

    public function tenantSettings(): HasMany
    {
        return $this->hasMany(TenantSetting::class, 'tenant_id');
    }

    public function tenantMemberships(): HasMany
    {
        return $this->hasMany(TenantMembership::class, 'tenant_id');
    }

    public function roles(): HasMany
    {
        return $this->hasMany(Role::class, 'tenant_id');
    }

    public function rolePermissions(): HasMany
    {
        return $this->hasMany(RolePermission::class, 'tenant_id');
    }

    public function roleAssignments(): HasMany
    {
        return $this->hasMany(RoleAssignment::class, 'tenant_id');
    }

    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class, 'tenant_id');
    }

    public function mediaFiles(): HasMany
    {
        return $this->hasMany(MediaFile::class, 'tenant_id');
    }

    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class, 'tenant_id');
    }

    public function subscriptionItems(): HasMany
    {
        return $this->hasMany(SubscriptionItem::class, 'tenant_id');
    }

    public function tenantFeatures(): HasMany
    {
        return $this->hasMany(TenantFeature::class, 'tenant_id');
    }

    public function subscriptionChanges(): HasMany
    {
        return $this->hasMany(SubscriptionChange::class, 'tenant_id');
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class, 'tenant_id');
    }

    public function invoiceItems(): HasMany
    {
        return $this->hasMany(InvoiceItem::class, 'tenant_id');
    }

    public function paymentMethods(): HasMany
    {
        return $this->hasMany(PaymentMethod::class, 'tenant_id');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class, 'tenant_id');
    }

    public function usageRecords(): HasMany
    {
        return $this->hasMany(UsageRecord::class, 'tenant_id');
    }

    public function candidateProfiles(): HasMany
    {
        return $this->hasMany(CandidateProfile::class, 'tenant_id');
    }

    public function candidateGroups(): HasMany
    {
        return $this->hasMany(CandidateGroup::class, 'tenant_id');
    }

    public function candidateGroupMembers(): HasMany
    {
        return $this->hasMany(CandidateGroupMember::class, 'tenant_id');
    }

    public function academicSessions(): HasMany
    {
        return $this->hasMany(AcademicSession::class, 'tenant_id');
    }

    public function academicPeriods(): HasMany
    {
        return $this->hasMany(AcademicPeriod::class, 'tenant_id');
    }

    public function subjects(): HasMany
    {
        return $this->hasMany(Subject::class, 'tenant_id');
    }

    public function topics(): HasMany
    {
        return $this->hasMany(Topic::class, 'tenant_id');
    }

    public function questionBanks(): HasMany
    {
        return $this->hasMany(QuestionBank::class, 'tenant_id');
    }

    public function questions(): HasMany
    {
        return $this->hasMany(Question::class, 'tenant_id');
    }

    public function questionVersions(): HasMany
    {
        return $this->hasMany(QuestionVersion::class, 'tenant_id');
    }

    public function questionOptions(): HasMany
    {
        return $this->hasMany(QuestionOption::class, 'tenant_id');
    }

    public function questionAttachments(): HasMany
    {
        return $this->hasMany(QuestionAttachment::class, 'tenant_id');
    }

    public function gradingScales(): HasMany
    {
        return $this->hasMany(GradingScale::class, 'tenant_id');
    }

    public function examinations(): HasMany
    {
        return $this->hasMany(Examination::class, 'tenant_id');
    }

    public function examSections(): HasMany
    {
        return $this->hasMany(ExamSection::class, 'tenant_id');
    }

    public function examQuestions(): HasMany
    {
        return $this->hasMany(ExamQuestion::class, 'tenant_id');
    }

    public function examQuestionPools(): HasMany
    {
        return $this->hasMany(ExamQuestionPool::class, 'tenant_id');
    }

    public function examCentres(): HasMany
    {
        return $this->hasMany(ExamCentre::class, 'tenant_id');
    }

    public function examHalls(): HasMany
    {
        return $this->hasMany(ExamHall::class, 'tenant_id');
    }

    public function examSchedules(): HasMany
    {
        return $this->hasMany(ExamSchedule::class, 'tenant_id');
    }

    public function examBatches(): HasMany
    {
        return $this->hasMany(ExamBatch::class, 'tenant_id');
    }

    public function examAssignments(): HasMany
    {
        return $this->hasMany(ExamAssignment::class, 'tenant_id');
    }

    public function examAccessCodes(): HasMany
    {
        return $this->hasMany(ExamAccessCode::class, 'tenant_id');
    }

    public function invigilatorAssignments(): HasMany
    {
        return $this->hasMany(InvigilatorAssignment::class, 'tenant_id');
    }

    public function examAttempts(): HasMany
    {
        return $this->hasMany(ExamAttempt::class, 'tenant_id');
    }

    public function attemptQuestions(): HasMany
    {
        return $this->hasMany(AttemptQuestion::class, 'tenant_id');
    }

    public function attemptAnswers(): HasMany
    {
        return $this->hasMany(AttemptAnswer::class, 'tenant_id');
    }

    public function attemptEvents(): HasMany
    {
        return $this->hasMany(AttemptEvent::class, 'tenant_id');
    }

    public function examResults(): HasMany
    {
        return $this->hasMany(ExamResult::class, 'tenant_id');
    }

    public function examResultAdjustments(): HasMany
    {
        return $this->hasMany(ExamResultAdjustment::class, 'tenant_id');
    }

    public function examIncidents(): HasMany
    {
        return $this->hasMany(ExamIncident::class, 'tenant_id');
    }

    public function studentProfiles(): HasMany
    {
        return $this->hasMany(StudentProfile::class, 'tenant_id');
    }

    public function instructorProfiles(): HasMany
    {
        return $this->hasMany(InstructorProfile::class, 'tenant_id');
    }

    public function courseCategories(): HasMany
    {
        return $this->hasMany(CourseCategory::class, 'tenant_id');
    }

    public function courses(): HasMany
    {
        return $this->hasMany(Course::class, 'tenant_id');
    }

    public function courseInstructors(): HasMany
    {
        return $this->hasMany(CourseInstructor::class, 'tenant_id');
    }

    public function courseSections(): HasMany
    {
        return $this->hasMany(CourseSection::class, 'tenant_id');
    }

    public function videoAssets(): HasMany
    {
        return $this->hasMany(VideoAsset::class, 'tenant_id');
    }

    public function lessons(): HasMany
    {
        return $this->hasMany(Lesson::class, 'tenant_id');
    }

    public function lessonResources(): HasMany
    {
        return $this->hasMany(LessonResource::class, 'tenant_id');
    }

    public function coursePrerequisites(): HasMany
    {
        return $this->hasMany(CoursePrerequisite::class, 'tenant_id');
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class, 'tenant_id');
    }

    public function lessonProgress(): HasMany
    {
        return $this->hasMany(LessonProgress::class, 'tenant_id');
    }

    public function lessonNotes(): HasMany
    {
        return $this->hasMany(LessonNote::class, 'tenant_id');
    }

    public function lessonBookmarks(): HasMany
    {
        return $this->hasMany(LessonBookmark::class, 'tenant_id');
    }

    public function courseAssessments(): HasMany
    {
        return $this->hasMany(CourseAssessment::class, 'tenant_id');
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(Assignment::class, 'tenant_id');
    }

    public function assignmentSubmissions(): HasMany
    {
        return $this->hasMany(AssignmentSubmission::class, 'tenant_id');
    }

    public function assignmentFeedback(): HasMany
    {
        return $this->hasMany(AssignmentFeedback::class, 'tenant_id');
    }

    public function courseReviews(): HasMany
    {
        return $this->hasMany(CourseReview::class, 'tenant_id');
    }

    public function courseAnnouncements(): HasMany
    {
        return $this->hasMany(CourseAnnouncement::class, 'tenant_id');
    }

    public function cohorts(): HasMany
    {
        return $this->hasMany(Cohort::class, 'tenant_id');
    }

    public function cohortMembers(): HasMany
    {
        return $this->hasMany(CohortMember::class, 'tenant_id');
    }

    public function liveSessions(): HasMany
    {
        return $this->hasMany(LiveSession::class, 'tenant_id');
    }

    public function sessionAttendance(): HasMany
    {
        return $this->hasMany(SessionAttendance::class, 'tenant_id');
    }

    public function sessionRecordings(): HasMany
    {
        return $this->hasMany(SessionRecording::class, 'tenant_id');
    }

    public function learningPaths(): HasMany
    {
        return $this->hasMany(LearningPath::class, 'tenant_id');
    }

    public function learningPathCourses(): HasMany
    {
        return $this->hasMany(LearningPathCourse::class, 'tenant_id');
    }

    public function productCategories(): HasMany
    {
        return $this->hasMany(ProductCategory::class, 'tenant_id');
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class, 'tenant_id');
    }

    public function productFiles(): HasMany
    {
        return $this->hasMany(ProductFile::class, 'tenant_id');
    }

    public function productBundles(): HasMany
    {
        return $this->hasMany(ProductBundle::class, 'tenant_id');
    }

    public function bundleItems(): HasMany
    {
        return $this->hasMany(BundleItem::class, 'tenant_id');
    }

    public function carts(): HasMany
    {
        return $this->hasMany(Cart::class, 'tenant_id');
    }

    public function cartItems(): HasMany
    {
        return $this->hasMany(CartItem::class, 'tenant_id');
    }

    public function coupons(): HasMany
    {
        return $this->hasMany(Coupon::class, 'tenant_id');
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'tenant_id');
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class, 'tenant_id');
    }

    public function orderPayments(): HasMany
    {
        return $this->hasMany(OrderPayment::class, 'tenant_id');
    }

    public function couponUsages(): HasMany
    {
        return $this->hasMany(CouponUsage::class, 'tenant_id');
    }

    public function refunds(): HasMany
    {
        return $this->hasMany(Refund::class, 'tenant_id');
    }

    public function commissions(): HasMany
    {
        return $this->hasMany(Commission::class, 'tenant_id');
    }

    public function settlements(): HasMany
    {
        return $this->hasMany(Settlement::class, 'tenant_id');
    }

    public function ledgerEntries(): HasMany
    {
        return $this->hasMany(LedgerEntry::class, 'tenant_id');
    }

    public function productEntitlements(): HasMany
    {
        return $this->hasMany(ProductEntitlement::class, 'tenant_id');
    }

    public function certificateTemplates(): HasMany
    {
        return $this->hasMany(CertificateTemplate::class, 'tenant_id');
    }

    public function certificateRules(): HasMany
    {
        return $this->hasMany(CertificateRule::class, 'tenant_id');
    }

    public function certificates(): HasMany
    {
        return $this->hasMany(Certificate::class, 'tenant_id');
    }

    public function certificateRevocations(): HasMany
    {
        return $this->hasMany(CertificateRevocation::class, 'tenant_id');
    }

    public function announcements(): HasMany
    {
        return $this->hasMany(Announcement::class, 'tenant_id');
    }

    public function discussions(): HasMany
    {
        return $this->hasMany(Discussion::class, 'tenant_id');
    }

    public function discussionReplies(): HasMany
    {
        return $this->hasMany(DiscussionReply::class, 'tenant_id');
    }

    public function conversations(): HasMany
    {
        return $this->hasMany(Conversation::class, 'tenant_id');
    }

    public function conversationMembers(): HasMany
    {
        return $this->hasMany(ConversationMember::class, 'tenant_id');
    }

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class, 'tenant_id');
    }

    public function tenantNotifications(): HasMany
    {
        return $this->hasMany(TenantNotification::class, 'tenant_id');
    }

    public function emailTemplates(): HasMany
    {
        return $this->hasMany(EmailTemplate::class, 'tenant_id');
    }

    public function notificationPreferences(): HasMany
    {
        return $this->hasMany(NotificationPreference::class, 'tenant_id');
    }

    public function storefrontSettings(): HasMany
    {
        return $this->hasMany(StorefrontSetting::class, 'tenant_id');
    }

    public function storefrontPages(): HasMany
    {
        return $this->hasMany(StorefrontPage::class, 'tenant_id');
    }

    public function storefrontSections(): HasMany
    {
        return $this->hasMany(StorefrontSection::class, 'tenant_id');
    }

    public function storefrontMenus(): HasMany
    {
        return $this->hasMany(StorefrontMenu::class, 'tenant_id');
    }

    public function testimonials(): HasMany
    {
        return $this->hasMany(Testimonial::class, 'tenant_id');
    }

    public function faqs(): HasMany
    {
        return $this->hasMany(Faq::class, 'tenant_id');
    }

    public function supportTickets(): HasMany
    {
        return $this->hasMany(SupportTicket::class, 'tenant_id');
    }

    public function ticketReplies(): HasMany
    {
        return $this->hasMany(TicketReply::class, 'tenant_id');
    }

    public function ticketAttachments(): HasMany
    {
        return $this->hasMany(TicketAttachment::class, 'tenant_id');
    }
}
