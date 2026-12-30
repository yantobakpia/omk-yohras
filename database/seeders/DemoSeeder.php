<?php

namespace Database\Seeders;

use App\Enums\AnnouncementPriority;
use App\Enums\EvaluationStatus;
use App\Enums\MemberStatus;
use App\Models\Announcement;
use App\Models\Evaluation;
use App\Models\Event;
use App\Models\Gallery;
use App\Models\Member;
use App\Models\Neighborhood;
use App\Models\News;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Data contoh untuk pengembangan lokal.
 * Semua isi bersifat fiktif dan tidak boleh dipakai sebagai data nyata.
 */
class DemoSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->firstOrCreate(
            ['email' => 'admin@omk.test'],
            [
                'name' => 'Administrator OMK',
                'password' => 'password',
                'is_active' => true,
                'email_verified_at' => now(),
            ],
        );

        $admin = User::query()->where('email', 'admin@omk.test')->firstOrFail();

        foreach ([
            'omk_name' => 'Orang Muda Katolik',
            'parish_name' => 'Paroki Santo Contoh',
            'tagline' => 'Bertumbuh dalam iman, berkarya dalam persaudaraan.',
            'description' => 'Data contoh. Ganti teks ini melalui menu Identitas Situs di panel admin.',
        ] as $key => $value) {
            Setting::query()->firstOrCreate(['key' => $key], ['value' => $value]);
        }

        $neighborhoods = Neighborhood::factory()->count(4)->create();

        Member::factory()
            ->count(40)
            ->recycle($neighborhoods)
            ->create()
            ->each(fn (Member $member) => $member->update(['status' => MemberStatus::Active]));

        News::factory()->count(6)->published()->create(['user_id' => $admin->id]);
        News::factory()->count(2)->create(['user_id' => $admin->id]);

        Event::factory()->count(5)->create();
        Event::factory()->count(3)->past()->create();

        Announcement::factory()->count(4)->create();
        Announcement::factory()
            ->urgent()
            ->create([
                'title' => 'Contoh Pengumuman Mendesak',
                'priority' => AnnouncementPriority::Urgent,
            ]);
        Announcement::factory()->count(2)->draft()->create();

        Gallery::factory()->count(4)->create();

        Evaluation::factory()->count(5)->create([
            'status' => EvaluationStatus::New,
        ]);
        Evaluation::factory()->count(2)->anonymous()->create([
            'status' => EvaluationStatus::Done,
            'reviewed_at' => now(),
        ]);
    }
}
