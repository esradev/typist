<?php

use App\Filament\Resources\Orders\Pages\ManageOrders;
use App\Filament\Resources\Courses\Pages\ManageCourses;
use App\Filament\Resources\Packages\Pages\ManagePackages;
use App\Models\Course;
use App\Models\Package;
use App\Models\Role;
use App\Models\User;
use Livewire\Livewire;

test('admin panel uses Persian RTL regardless of the application locale', function () {
    app()->setLocale('en');

    $this->get('/admin/login')
        ->assertOk()
        ->assertSee('lang="fa"', false)
        ->assertSee('dir="rtl"', false);

    expect(app()->getLocale())->toBe('fa');
});

test('learners cannot access the admin panel', function () {
    $role = Role::factory()->learner()->create();
    $user = User::factory()->create(['role_id' => $role->id]);

    $this->actingAs($user)
        ->get('/admin')
        ->assertForbidden();
});

test('administrators can access the admin panel', function () {
    $role = Role::factory()->admin()->create();
    $user = User::factory()->create(['role_id' => $role->id]);

    $this->actingAs($user)
        ->get('/admin')
        ->assertOk();
});

test('administrators can open every management list', function () {
    $role = Role::factory()->admin()->create();
    $user = User::factory()->create(['role_id' => $role->id]);

    $this->actingAs($user);

    foreach ([
        '/admin/courses',
        '/admin/course-modules',
        '/admin/lessons',
        '/admin/packages',
        '/admin/orders',
        '/admin/roles',
        '/admin/users',
    ] as $path) {
        $this->get($path)->assertOk();
    }
});

test('administrators can create courses from the management list', function () {
    $role = Role::factory()->admin()->create();
    $user = User::factory()->create(['role_id' => $role->id]);

    Livewire::actingAs($user)
        ->test(ManageCourses::class)
        ->callAction('create', [
            'title' => 'تمرین مقدماتی',
            'slug' => 'beginner-practice',
            'level' => 'beginner',
            'estimated_minutes' => 10,
            'position' => 1,
            'is_published' => true,
            'summary' => 'خلاصه دوره',
            'description' => 'توضیحات دوره',
        ])
        ->assertHasNoFormErrors();

    $this->assertDatabaseHas(Course::class, [
        'title' => 'تمرین مقدماتی',
        'slug' => 'beginner-practice',
        'is_published' => true,
    ]);
});

test('administrators can assign courses to purchasable packages', function () {
    $role = Role::factory()->admin()->create();
    $user = User::factory()->create(['role_id' => $role->id]);
    $course = Course::factory()->create();

    Livewire::actingAs($user)
        ->test(ManagePackages::class)
        ->callAction('create', [
            'name' => 'بستهٔ کامل',
            'slug' => 'complete-package',
            'price_irr' => 1000000,
            'access_days' => 90,
            'position' => 1,
            'is_active' => true,
            'description' => 'دسترسی به دوره',
            'courses' => [$course->id],
        ])
        ->assertHasNoFormErrors();

    $package = Package::query()->where('slug', 'complete-package')->firstOrFail();

    $this->assertDatabaseHas('course_package', [
        'course_id' => $course->id,
        'package_id' => $package->id,
    ]);
});

test('orders have no create action in the admin panel', function () {
    $role = Role::factory()->admin()->create();
    $user = User::factory()->create(['role_id' => $role->id]);

    Livewire::actingAs($user)
        ->test(ManageOrders::class)
        ->assertActionDoesNotExist(['create', 'edit', 'delete']);
});
