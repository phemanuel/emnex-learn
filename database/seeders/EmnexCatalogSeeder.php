<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class EmnexCatalogSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $entries = [
            ['cbt', 'cbt.core', 'Core CBT engine'],
            ['cbt', 'cbt.candidates', 'Candidate management'],
            ['cbt', 'cbt.question_bank', 'Question bank'],
            ['cbt', 'cbt.question_import', 'Bulk question import'],
            ['cbt', 'cbt.scheduled_exams', 'Scheduled examinations'],
            ['cbt', 'cbt.practice_tests', 'Practice tests'],
            ['cbt', 'cbt.exam_monitoring', 'Live examination monitoring'],
            ['cbt', 'cbt.exam_centres', 'Examination centres'],
            ['cbt', 'cbt.advanced_results', 'Advanced result analytics'],
            ['elearning', 'elearning.core', 'Core e-learning'],
            ['elearning', 'elearning.courses', 'Course management'],
            ['elearning', 'elearning.video_lessons', 'Hosted video lessons'],
            ['elearning', 'elearning.assignments', 'Assignments'],
            ['elearning', 'elearning.course_assessments', 'Course assessments'],
            ['elearning', 'elearning.cohorts', 'Cohorts'],
            ['elearning', 'elearning.live_classes', 'Live classes'],
            ['elearning', 'elearning.learning_paths', 'Learning paths'],
            ['commerce', 'commerce.storefront', 'Public storefront'],
            ['commerce', 'commerce.course_sales', 'Course sales'],
            ['commerce', 'commerce.digital_products', 'Digital products'],
            ['commerce', 'commerce.payment_collection', 'Payment collection'],
            ['certification', 'certification.generator', 'Certificate generation'],
            ['certification', 'certification.verification', 'Certificate verification'],
            ['community', 'community.discussions', 'Discussion boards'],
            ['community', 'community.messaging', 'Messaging'],
            ['branding', 'branding.custom_domain', 'Custom domain'],
            ['branding', 'branding.white_label', 'White-label branding'],
            ['analytics', 'analytics.advanced', 'Advanced analytics'],
            ];
            $dependencies = [
            ['cbt.candidates', 'cbt.core'],
            ['cbt.question_bank', 'cbt.core'],
            ['cbt.question_import', 'cbt.question_bank'],
            ['cbt.scheduled_exams', 'cbt.core'],
            ['cbt.scheduled_exams', 'cbt.candidates'],
            ['cbt.scheduled_exams', 'cbt.question_bank'],
            ['cbt.practice_tests', 'cbt.core'],
            ['cbt.practice_tests', 'cbt.question_bank'],
            ['cbt.exam_monitoring', 'cbt.scheduled_exams'],
            ['cbt.exam_centres', 'cbt.scheduled_exams'],
            ['cbt.advanced_results', 'cbt.core'],
            ['elearning.courses', 'elearning.core'],
            ['elearning.video_lessons', 'elearning.courses'],
            ['elearning.assignments', 'elearning.courses'],
            ['elearning.course_assessments', 'elearning.courses'],
            ['elearning.cohorts', 'elearning.courses'],
            ['elearning.live_classes', 'elearning.cohorts'],
            ['elearning.learning_paths', 'elearning.courses'],
            ['commerce.course_sales', 'commerce.storefront'],
            ['commerce.course_sales', 'elearning.courses'],
            ['commerce.course_sales', 'commerce.payment_collection'],
            ['commerce.digital_products', 'commerce.storefront'],
            ['commerce.digital_products', 'commerce.payment_collection'],
            ['certification.verification', 'certification.generator'],
            ];
            $ids = [];
            foreach ($entries as [$module, $code, $name]) {
                $moduleId = DB::table('modules')->where('code', $module)->value('id');
                if (!$moduleId) {
                    $moduleId = DB::table('modules')->insertGetId([
                        'code' => $module, 'name' => ucfirst($module),
                        'created_at' => now(), 'updated_at' => now(),
                    ]);
                }
                $id = DB::table('features')->where('code', $code)->value('id');
                if (!$id) {
                    $id = DB::table('features')->insertGetId([
                        'module_id' => $moduleId, 'code' => $code, 'name' => $name,
                        'created_at' => now(), 'updated_at' => now(),
                    ]);
                }
                $ids[$code] = $id;
            }
            foreach ($dependencies as [$feature, $required]) {
                $keys = ['feature_id' => $ids[$feature], 'required_feature_id' => $ids[$required]];
                if (!DB::table('feature_dependencies')->where($keys)->exists()) {
                    DB::table('feature_dependencies')->insert($keys + [
                        'created_at' => now(), 'updated_at' => now(),
                    ]);
                }
            }
        });
    }
}
