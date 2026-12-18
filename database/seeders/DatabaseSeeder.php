<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\CourseModule;
use App\Models\Lesson;
use App\Models\Package;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Role::query()->updateOrCreate(
            ['slug' => 'learner'],
            ['name' => 'هنرجو'],
        );

        $adminRole = Role::query()->updateOrCreate(
            ['slug' => 'admin'],
            ['name' => 'مدیر'],
        );

        $adminEmail = config('app.admin_email');
        $adminPassword = config('app.admin_password');

        if (is_string($adminEmail) && $adminEmail !== '' && is_string($adminPassword) && $adminPassword !== '') {
            $admin = User::query()->firstOrCreate(
                ['email' => $adminEmail],
                ['name' => 'مدیر سامانه', 'password' => $adminPassword],
            );
            $admin->role()->associate($adminRole);
            $admin->save();
        }

        $curricula = [
            [
                'title' => 'شروع تایپ ده‌انگشتی',
                'slug' => 'typist-beginner',
                'level' => 'beginner',
                'summary' => 'جایگاه صحیح انگشتان و تسلط بر ردیف پایه را قدم‌به‌قدم یاد بگیرید.',
                'description' => 'مسیر مقدماتی برای ساخت عادت درست تایپ فارسی؛ از شناخت صفحه‌کلید تا تمرین روان واژه‌ها.',
                'module' => 'آشنایی با صفحه‌کلید',
                'lessons' => [
                    [
                        'title' => 'جایگاه انگشتان در ردیف پایه',
                        'slug' => 'beginner-home-row',
                        'content' => 'تمرین آرام و پیوسته، پایهٔ تایپ سریع و دقیق فارسی است.',
                        'is_free' => true,
                    ],
                    [
                        'title' => 'تمرین حروف پرکاربرد',
                        'slug' => 'beginner-common-letters',
                        'content' => 'با تمرکز بر جایگاه انگشتان، واژه‌های ساده را تایپ کنید.',
                        'is_free' => true,
                    ],
                    [
                        'title' => 'ترکیب حروف و واژه‌ها',
                        'slug' => 'beginner-words',
                        'content' => 'هر روز کمی تمرین کنید تا حرکت انگشتان طبیعی و روان شود.',
                        'is_free' => false,
                    ],
                ],
            ],
            [
                'title' => 'تایپ روان و دقیق',
                'slug' => 'typist-intermediate',
                'level' => 'intermediate',
                'summary' => 'سرعت و دقت خود را با جمله‌های واقعی و نشانه‌گذاری فارسی افزایش دهید.',
                'description' => 'پس از تسلط بر ردیف پایه، با جمله‌های کامل، نیم‌فاصله و نشانه‌های نگارشی تمرین کنید.',
                'module' => 'جمله‌نویسی و نیم‌فاصله',
                'lessons' => [
                    [
                        'title' => 'جمله‌های کوتاه و روان',
                        'slug' => 'intermediate-sentences',
                        'content' => 'یادگیری مهارت تازه با تمرین روزانه و هدف‌های کوچک آسان‌تر می‌شود.',
                        'is_free' => false,
                        'prerequisite' => 'beginner-words',
                    ],
                    [
                        'title' => 'نیم‌فاصله و نشانه‌گذاری',
                        'slug' => 'intermediate-punctuation',
                        'content' => 'نیم‌فاصله در واژه‌هایی مانند کتاب‌ها و می‌نویسم کاربرد دارد.',
                        'is_free' => false,
                        'prerequisite' => 'intermediate-sentences',
                    ],
                    [
                        'title' => 'متن‌های روزمره',
                        'slug' => 'intermediate-everyday-texts',
                        'content' => 'دقت در تایپ، خواندن متن را برای همه آسان‌تر می‌کند.',
                        'is_free' => false,
                        'prerequisite' => 'intermediate-punctuation',
                    ],
                ],
            ],
            [
                'title' => 'تسلط حرفه‌ای',
                'slug' => 'typist-advanced',
                'level' => 'advanced',
                'summary' => 'برای تایپ حرفه‌ای، سرعت بالا را با دقت پایدار و تمرین زمان‌دار همراه کنید.',
                'description' => 'مسیر پیشرفته برای تمرین متن‌های طولانی، اعداد و نشانه‌های پرکاربرد در فارسی.',
                'module' => 'تمرین پیشرفته و زمان‌دار',
                'lessons' => [
                    [
                        'title' => 'متن بلند و سرعت پایدار',
                        'slug' => 'advanced-long-text',
                        'content' => 'سرعت پایدار زمانی به دست می‌آید که دقت را در تمام مسیر حفظ کنید.',
                        'is_free' => false,
                        'prerequisite' => 'intermediate-everyday-texts',
                    ],
                    [
                        'title' => 'اعداد و نشانه‌های فارسی',
                        'slug' => 'advanced-numbers-symbols',
                        'content' => 'در یک تمرین کامل، حروف و عددها را با دقت و ریتم مناسب تایپ کنید.',
                        'is_free' => false,
                        'prerequisite' => 'advanced-long-text',
                    ],
                    [
                        'title' => 'آزمون نهایی مهارت',
                        'slug' => 'advanced-final-test',
                        'content' => 'با آرامش و تمرکز، مهارت تایپ ده‌انگشتی خود را در این آزمون بسنجید.',
                        'is_free' => false,
                        'prerequisite' => 'advanced-numbers-symbols',
                    ],
                ],
            ],
        ];

        $courses = [];

        foreach ($curricula as $coursePosition => $curriculum) {
            $course = Course::query()->updateOrCreate(
                ['slug' => $curriculum['slug']],
                [
                    'title' => $curriculum['title'],
                    'level' => $curriculum['level'],
                    'summary' => $curriculum['summary'],
                    'description' => $curriculum['description'],
                    'estimated_minutes' => 45,
                    'position' => $coursePosition + 1,
                    'is_published' => true,
                ],
            );

            $module = CourseModule::query()->updateOrCreate(
                ['course_id' => $course->id, 'position' => 1],
                ['title' => $curriculum['module'], 'summary' => $curriculum['summary']],
            );

            $previousLesson = null;

            foreach ($curriculum['lessons'] as $lessonPosition => $lessonData) {
                $lesson = Lesson::query()->updateOrCreate(
                    ['slug' => $lessonData['slug']],
                    [
                        'course_module_id' => $module->id,
                        'title' => $lessonData['title'],
                        'instructions' => 'متن را با نگاه به صفحه‌نمایش و با هر ده انگشت تایپ کنید.',
                        'content' => $lessonData['content'],
                        'duration_seconds' => 90,
                        'passing_accuracy' => 85,
                        'passing_wpm' => 0,
                        'position' => $lessonPosition + 1,
                        'is_free' => $lessonData['is_free'],
                        'is_published' => true,
                    ],
                );

                $prerequisiteSlug = $lessonData['prerequisite'] ?? null;

                if ($prerequisiteSlug !== null) {
                    $prerequisite = Lesson::query()->where('slug', $prerequisiteSlug)->firstOrFail();
                    $lesson->prerequisites()->sync([$prerequisite->id]);
                } elseif ($previousLesson !== null && ! $lessonData['is_free']) {
                    $lesson->prerequisites()->sync([$previousLesson->id]);
                } else {
                    $lesson->prerequisites()->sync([]);
                }

                $previousLesson = $lesson;
            }

            $courses[$course->slug] = $course;
        }

        $starterPackage = Package::query()->updateOrCreate(
            ['slug' => 'starter-access'],
            [
                'name' => 'دسترسی مسیر مقدماتی',
                'description' => 'یک سال دسترسی به مسیر مقدماتی تایپ ده‌انگشتی.',
                'price_irr' => 14900000,
                'access_days' => 365,
                'is_active' => true,
                'position' => 1,
            ],
        );
        $starterPackage->courses()->sync([$courses['typist-beginner']->id]);

        $completePackage = Package::query()->updateOrCreate(
            ['slug' => 'complete-access'],
            [
                'name' => 'دسترسی کامل آکادمی',
                'description' => 'دسترسی نامحدود به همهٔ مسیرهای یادگیری تایپ فارسی.',
                'price_irr' => 29900000,
                'access_days' => null,
                'is_active' => true,
                'position' => 2,
            ],
        );
        $completePackage->courses()->sync(array_map(
            static fn (Course $course): int => $course->id,
            array_values($courses),
        ));
    }
}
