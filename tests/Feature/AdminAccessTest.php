<?php

use App\Filament\Resources\EvaluationResource;
use App\Filament\Resources\EvaluationResource\Pages\ListEvaluations;
use App\Filament\Resources\MemberResource\Pages\ListMembers;
use App\Filament\Resources\NeighborhoodResource\Pages\ViewNeighborhood;
use App\Filament\Resources\NeighborhoodResource\RelationManagers\MembersRelationManager;
use App\Filament\Resources\NewsResource;
use App\Filament\Resources\UserResource;
use App\Models\Announcement;
use App\Models\Evaluation;
use App\Models\Event;
use App\Models\Gallery;
use App\Models\Member;
use App\Models\Neighborhood;
use App\Models\News;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

it('lets active users access the admin panel', function () {
    $user = User::factory()->create(['is_active' => true]);

    $this->assertTrue($user->canAccessPanel(filament()->getPanel('admin')));
});

it('blocks inactive users from the admin panel', function () {
    $user = User::factory()->create(['is_active' => false]);

    $this->assertFalse($user->canAccessPanel(filament()->getPanel('admin')));

    $this->actingAs($user)->get('/admin')->assertForbidden();
});

it('lets active users open admin resources', function () {
    $user = User::factory()->create(['is_active' => true]);

    $this->actingAs($user);
    $this->get('/admin')->assertOk();
    $this->get('/admin/members')->assertOk();
    $this->get('/admin/news')->assertOk();
});

it('keeps a long organization name in site identity and admin branding', function () {
    $user = User::factory()->create(['is_active' => true]);
    $name = 'OMK Santo Yohanes Rasul wilayah Kebakramat';

    Setting::put('omk_name', $name);

    $this->actingAs($user)
        ->get('/admin/manage-settings')
        ->assertOk()
        ->assertSee($name)
        ->assertSee('overflow-wrap: anywhere', false);

    expect(filament()->getPanel('admin')->getBrandName())->toBe($name);
});

it('downloads the member list directly as an Excel file', function () {
    $user = User::factory()->create(['is_active' => true]);
    Member::factory()->create(['full_name' => 'Maria Anggota']);

    $this->actingAs($user);

    $download = Livewire::test(ListMembers::class)
        ->callAction('exportExcel')
        ->assertFileDownloaded(
            'data-anggota.xlsx',
            contentType: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        );

    $content = base64_decode(data_get($download->effects, 'download.content'), true);

    expect($content)->not->toBeFalse()
        ->and(substr($content, 0, 2))->toBe('PK');
});

it('renders every admin list page without navigation errors', function () {
    $user = User::factory()->create(['is_active' => true]);

    $neighborhood = Neighborhood::factory()->create();
    Member::factory()->create(['neighborhood_id' => $neighborhood->id]);
    News::factory()->create();
    Event::factory()->create();
    Announcement::factory()->create();
    Gallery::factory()->create();
    Evaluation::factory()->create();

    $this->actingAs($user)
        ->get('/admin')
        ->assertOk();

    foreach ([
        '/admin/members',
        '/admin/neighborhoods',
        '/admin/news',
        '/admin/events',
        '/admin/announcements',
        '/admin/galleries',
        '/admin/evaluations',
        '/admin/users',
        '/admin/manage-settings',
    ] as $path) {
        $this->get($path)->assertOk();
    }
});

it('redirects guests away from the admin panel', function () {
    $this->get('/admin')->assertRedirect('/admin/login');
});

it('grants policies only to active users', function () {
    $active = User::factory()->create(['is_active' => true]);
    $inactive = User::factory()->create(['is_active' => false]);
    $news = News::factory()->create();

    expect($active->can('view', $news))->toBeTrue()
        ->and($active->can('update', $news))->toBeTrue()
        ->and($inactive->can('view', $news))->toBeFalse()
        ->and($inactive->can('create', News::class))->toBeFalse();
});

it('renders the neighborhood member relation manager', function () {
    $user = User::factory()->create(['is_active' => true]);
    $neighborhood = Neighborhood::factory()->create();
    Member::factory()->create(['neighborhood_id' => $neighborhood->id]);

    $this->actingAs($user)->get("/admin/neighborhoods/{$neighborhood->id}")->assertOk();

    Livewire::test(MembersRelationManager::class, [
        'ownerRecord' => $neighborhood,
        'pageClass' => ViewNeighborhood::class,
    ])->assertSuccessful();
});

it('prevents deleting a neighborhood that still has members', function () {
    $user = User::factory()->create(['is_active' => true]);
    $neighborhood = Neighborhood::factory()->create();
    $member = Member::factory()->create(['neighborhood_id' => $neighborhood->id]);

    expect($user->can('delete', $neighborhood))->toBeFalse();

    $member->delete();

    expect($user->can('delete', $neighborhood->fresh()))->toBeFalse();

    $member->forceDelete();

    expect($user->can('delete', $neighborhood->fresh()))->toBeTrue();
});

it('never allows a user to delete their own account', function () {
    $user = User::factory()->create(['is_active' => true]);
    $other = User::factory()->create(['is_active' => true]);

    expect($user->can('delete', $user))->toBeFalse()
        ->and($user->can('delete', $other))->toBeTrue();
});

it('exposes global search in the admin panel', function () {
    $panel = filament()->getPanel('admin');

    expect($panel->getGlobalSearchProvider())->not->toBeNull()
        ->and($panel->getGlobalSearchKeyBindings())->toContain('ctrl+k')
        ->and(NewsResource::getGloballySearchableAttributes())->toContain('title')
        ->and(UserResource::getGloballySearchableAttributes())->toContain('email')
        ->and(EvaluationResource::getGloballySearchableAttributes())->toContain('message');
});

it('exports evaluations to pdf and csv from the list page', function () {
    $user = User::factory()->create(['is_active' => true]);
    Evaluation::factory()->create([
        'sender_name' => 'Bernadeta',
        'message' => 'Kegiatan retret sangat memberkati.',
    ]);

    $this->actingAs($user);

    Livewire::test(ListEvaluations::class)
        ->callAction('exportPdf')
        ->assertFileDownloaded();

    Livewire::test(ListEvaluations::class)
        ->callAction('exportExcel')
        ->assertFileDownloaded();
});
