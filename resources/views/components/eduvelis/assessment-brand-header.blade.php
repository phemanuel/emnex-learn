<?php
$assessmentInstitution = app(\App\Services\Tenancy\TenantContext::class)->tenant();
$assessmentInstitutionLogo = null;
try {
    $assessmentInstitutionLogo = app(\App\Services\Support\InstitutionBranding::class)->dataUri((int) $assessmentInstitution->id);
} catch (\Throwable $brandingError) {
    report($brandingError);
}
?>
<header class="ev-assessment-brand-header" aria-label="Institution identity">
    <div class="ev-assessment-brand-inner">
        <?php if ($assessmentInstitutionLogo) { ?>
            <img class="ev-assessment-institution-logo" src="{{ $assessmentInstitutionLogo }}" alt="{{ $assessmentInstitution->name }} logo">
        <?php } else { ?>
            <span class="ev-assessment-institution-fallback" aria-hidden="true">{{ mb_strtoupper(mb_substr(trim($assessmentInstitution->name), 0, 1)) }}</span>
        <?php } ?>
        <div class="ev-assessment-institution-text">
            <div class="ev-assessment-institution-name">{{ $assessmentInstitution->name }}</div>
            <div class="ev-assessment-institution-caption">Computer-based assessment</div>
        </div>
    </div>
</header>
