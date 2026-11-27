<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\OrganizationProfile;
use App\Models\VolunteerProfile;
use App\Models\Activity;
use App\Models\ActivityApplication;
use App\Models\OrganizationReview;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\ActivityReport;
use App\Models\OrganizationReport;

class AksiKitaDemoSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@aksikita.test'],
            [
                'name' => 'Admin AksiKita',
                'password' => Hash::make('password123'),
                'role' => 'admin',
            ]
        );

        $organizations = [
            [
                'name' => 'Komunitas Peduli Lingkungan',
                'email' => 'lingkungan@aksikita.test',
                'description' => 'Komunitas yang bergerak dalam pelestarian lingkungan dan kegiatan sosial.',
                'status' => 'approved',
                'suspended' => false,
            ],
            [
                'name' => 'Yayasan Harapan Bersama',
                'email' => 'harapan@aksikita.test',
                'description' => 'Yayasan yang berfokus pada bantuan sosial dan pemberdayaan masyarakat.',
                'status' => 'approved',
                'suspended' => false,
            ],
            [
                'name' => 'Relawan Nusantara',
                'email' => 'nusantara@aksikita.test',
                'description' => 'Organisasi relawan yang sedang menunggu verifikasi.',
                'status' => 'pending',
                'suspended' => false,
            ],
            [
                'name' => 'Komunitas Hijau Kota',
                'email' => 'hijaukota@aksikita.test',
                'description' => 'Komunitas lingkungan yang sedang ditangguhkan.',
                'status' => 'approved',
                'suspended' => true,
            ],
        ];

        foreach ($organizations as $data) {
            $user = User::firstOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'password' => Hash::make('password123'),
                    'role' => 'organization',
                ]
            );

            $organization = OrganizationProfile::firstOrCreate(
                ['user_id' => $user->id],
                [
                    'organization_name' => $data['name'],
                    'description' => $data['description'],
                    'contact_phone' => '081234567890',
                    'address' => 'Jakarta, Indonesia',
                    'document_type' => 'sk',
                    'document_number' => 'DEMO-SK-' . $user->id,
                    'document_path' => 'organization-documents/demo-sk-' . $user->id . '.pdf',
                ]
            );

            if ($organization->wasRecentlyCreated) {
                $organization->verification_status = $data['status'];
                $organization->is_suspended = $data['suspended'];

                if ($data['status'] === 'approved') {
                    $organization->verified_at = now();
                }

                if ($data['suspended']) {
                    $organization->suspended_at = now();
                    $organization->suspension_reason =
                        'Penangguhan untuk pengujian aplikasi.';
                }

                $organization->save();
            }
        }

        $volunteers = [
            [
                'name' => 'Budi Santoso',
                'email' => 'budi@aksikita.test',
                'date_of_birth' => '2003-05-15',
                'status' => 'student',
                'institution' => 'BINUS University',
            ],
            [
                'name' => 'Siti Rahmawati',
                'email' => 'siti@aksikita.test',
                'date_of_birth' => '2002-08-20',
                'status' => 'student',
                'institution' => 'Universitas Indonesia',
            ],
            [
                'name' => 'Andi Pratama',
                'email' => 'andi@aksikita.test',
                'date_of_birth' => '1999-03-10',
                'status' => 'employed',
                'institution' => 'PT Maju Bersama',
            ],
        ];

        foreach ($volunteers as $data) {
            $user = User::firstOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'password' => Hash::make('password123'),
                    'role' => 'volunteer',
                ]
            );

            VolunteerProfile::firstOrCreate(
                ['user_id' => $user->id],
                [
                    'date_of_birth' => $data['date_of_birth'],
                    'status' => $data['status'],
                    'institution' => $data['institution'],
                ]
            );
        }

        $activities = [
            [
                'organization' => 'Komunitas Peduli Lingkungan',
                'title' => 'Penanaman 1.000 Pohon',
                'description' => 'Kegiatan penanaman pohon bersama relawan untuk meningkatkan ruang hijau dan menjaga kelestarian lingkungan.',
                'category' => 'Lingkungan',
                'location' => 'Hutan Kota GBK, Jakarta',
                'days_from_now' => 14,
                'start_time' => '08:00:00',
                'end_time' => '12:00:00',
                'quota' => 30,
                'minimum_age' => 17,
                'requirements' => 'Membawa botol minum pribadi, memakai sepatu, dan bersedia mengikuti arahan panitia.',
                'status' => 'published',
            ],
            [
                'organization' => 'Komunitas Peduli Lingkungan',
                'title' => 'Bersih-Bersih Taman Kota',
                'description' => 'Aksi gotong royong membersihkan taman kota untuk menciptakan ruang publik yang nyaman dan sehat.',
                'category' => 'Lingkungan',
                'location' => 'Taman Suropati, Jakarta',
                'days_from_now' => 21,
                'start_time' => '07:00:00',
                'end_time' => '11:00:00',
                'quota' => 20,
                'minimum_age' => 16,
                'requirements' => 'Menggunakan pakaian nyaman dan membawa sarung tangan.',
                'status' => 'published',
            ],
            [
                'organization' => 'Yayasan Harapan Bersama',
                'title' => 'Pembagian Sembako',
                'description' => 'Kegiatan penyaluran bantuan kebutuhan pokok kepada masyarakat yang membutuhkan.',
                'category' => 'Sosial',
                'location' => 'Jakarta Timur, DKI Jakarta',
                'days_from_now' => 10,
                'start_time' => '09:00:00',
                'end_time' => '13:00:00',
                'quota' => 15,
                'minimum_age' => 18,
                'requirements' => 'Bersedia membantu proses pengemasan dan distribusi sembako.',
                'status' => 'published',
            ],
            [
                'organization' => 'Komunitas Peduli Lingkungan',
                'title' => 'Edukasi Lingkungan Sekolah',
                'description' => 'Program edukasi mengenai pengelolaan sampah dan pentingnya menjaga lingkungan sejak dini.',
                'category' => 'Pendidikan',
                'location' => 'Jakarta Selatan, DKI Jakarta',
                'days_from_now' => 30,
                'start_time' => '08:00:00',
                'end_time' => '11:00:00',
                'quota' => 12,
                'minimum_age' => 18,
                'requirements' => 'Memiliki minat dalam kegiatan edukasi anak-anak.',
                'status' => 'draft',
            ],
            [
                'organization' => 'Yayasan Harapan Bersama',
                'title' => 'Bakti Sosial Masyarakat',
                'description' => 'Program bakti sosial yang melibatkan relawan dalam membantu kebutuhan masyarakat setempat.',
                'category' => 'Sosial',
                'location' => 'Jakarta Pusat, DKI Jakarta',
                'days_from_now' => -14,
                'start_time' => '08:00:00',
                'end_time' => '14:00:00',
                'quota' => 25,
                'minimum_age' => 17,
                'requirements' => 'Mengikuti briefing dan pembagian tugas relawan.',
                'status' => 'completed',
            ],
        ];

        foreach ($activities as $data) {
            $organization = OrganizationProfile::where(
                'organization_name',
                $data['organization']
            )->firstOrFail();

            $activity = Activity::firstOrCreate(
                [
                    'organization_profile_id' => $organization->id,
                    'title' => $data['title'],
                ],
                [
                    'description' => $data['description'],
                    'category' => $data['category'],
                    'location' => $data['location'],
                    'activity_date' => now()
                        ->addDays($data['days_from_now'])
                        ->toDateString(),
                    'start_time' => $data['start_time'],
                    'end_time' => $data['end_time'],
                    'quota' => $data['quota'],
                    'minimum_age' => $data['minimum_age'],
                    'requirements' => $data['requirements'],
                ]
            );

            if ($activity->wasRecentlyCreated) {
                $activity->status = $data['status'];
                $activity->save();
            }
        }

        $applications = [
            [
                'email' => 'budi@aksikita.test',
                'activity' => 'Penanaman 1.000 Pohon',
                'status' => 'approved',
                'task' => 'Membantu menyiapkan bibit dan menanam pohon.',
            ],
            [
                'email' => 'siti@aksikita.test',
                'activity' => 'Penanaman 1.000 Pohon',
                'status' => 'pending',
                'task' => null,
            ],
            [
                'email' => 'andi@aksikita.test',
                'activity' => 'Penanaman 1.000 Pohon',
                'status' => 'rejected',
                'task' => null,
            ],
            [
                'email' => 'siti@aksikita.test',
                'activity' => 'Bersih-Bersih Taman Kota',
                'status' => 'approved',
                'task' => 'Membantu membersihkan area taman.',
            ],
            [
                'email' => 'andi@aksikita.test',
                'activity' => 'Pembagian Sembako',
                'status' => 'pending',
                'task' => null,
            ],
            [
                'email' => 'budi@aksikita.test',
                'activity' => 'Bakti Sosial Masyarakat',
                'status' => 'completed',
                'task' => 'Membantu distribusi bantuan sosial.',
            ],
            [
                'email' => 'siti@aksikita.test',
                'activity' => 'Bakti Sosial Masyarakat',
                'status' => 'absent',
                'task' => 'Membantu pengemasan bantuan.',
            ],
        ];

        foreach ($applications as $data) {
            $volunteer = VolunteerProfile::whereHas(
                'user',
                function ($query) use ($data) {
                    $query->where('email', $data['email']);
                }
            )->firstOrFail();

            $activity = Activity::where(
                'title',
                $data['activity']
            )->firstOrFail();

            $application = ActivityApplication::firstOrNew([
                'activity_id' => $activity->id,
                'volunteer_profile_id' => $volunteer->id,
            ]);

            if (!$application->exists) {
                $application->motivation =
                    'Saya ingin berkontribusi dalam kegiatan sosial dan membantu masyarakat.';

                $application->requirement_answer =
                    'Saya bersedia mengikuti seluruh persyaratan kegiatan.';

                $application->status = $data['status'];
                $application->assigned_task = $data['task'];

                if ($data['status'] !== 'pending') {
                    $application->reviewed_at = now();
                }

                if ($data['status'] === 'completed') {
                    $application->attendance_confirmed_at =
                        $activity->activity_date
                            ->copy()
                            ->setTime(12, 0);
                }

                $application->save();
            }
        }

        $completedApplication = ActivityApplication::query()
            ->where('status', 'completed')
            ->whereHas('volunteerProfile.user', function ($query) {
                $query->where('email', 'budi@aksikita.test');
            })
            ->whereHas('activity', function ($query) {
                $query->where('title', 'Bakti Sosial Masyarakat');
            })
            ->with('activity')
            ->firstOrFail();

        OrganizationReview::firstOrCreate(
            [
                'activity_application_id' => $completedApplication->id,
            ],
            [
                'organization_profile_id' =>
                    $completedApplication->activity->organization_profile_id,
                'rating' => 5,
                'review' => 'Kegiatan sangat terorganisir, panitia ramah, dan pengalaman menjadi relawan sangat berkesan.',
            ]
        );

        $completedActivity = Activity::where(
            'title',
            'Bakti Sosial Masyarakat'
        )
            ->where('status', 'completed')
            ->firstOrFail();

        $activityReports = [
            [
                'title' => 'Laporan Pelaksanaan Bakti Sosial Masyarakat',
                'content' => 'Kegiatan Bakti Sosial Masyarakat telah terlaksana dengan baik di Jakarta Pusat. Relawan membantu proses persiapan, pengemasan, dan pendistribusian bantuan kepada masyarakat yang membutuhkan.',
                'outcomes' => 'Bantuan sosial berhasil disalurkan dan kerja sama antara organisasi serta relawan berjalan dengan baik.',
                'status' => 'published',
            ],
            [
                'title' => 'Dokumentasi dan Evaluasi Bakti Sosial',
                'content' => 'Dokumentasi internal mengenai kegiatan, pembagian tugas relawan, dan evaluasi distribusi bantuan sosial.',
                'outcomes' => 'Perlu peningkatan koordinasi dan persiapan logistik untuk kegiatan berikutnya.',
                'status' => 'draft',
            ],
        ];

        foreach ($activityReports as $data) {
            $report = ActivityReport::firstOrCreate(
                [
                    'activity_id' => $completedActivity->id,
                    'title' => $data['title'],
                ],
                [
                    'content' => $data['content'],
                    'outcomes' => $data['outcomes'],
                    'documentation_photo' => null,
                ]
            );

            if ($report->wasRecentlyCreated) {
                $report->status = $data['status'];

                if ($data['status'] === 'published') {
                    $report->published_at = $completedActivity
                        ->activity_date
                        ->copy()
                        ->addDay();
                }

                $report->save();
            }
        }

        $organizationReports = [
            [
                'reporter_email' => 'budi@aksikita.test',
                'organization' => 'Komunitas Hijau Kota',
                'reason' => 'misleading_information',
                'description' => 'Laporan simulasi: informasi kegiatan yang diberikan organisasi tidak sesuai dengan informasi awal.',
                'status' => 'pending',
                'admin_notes' => null,
            ],
            [
                'reporter_email' => 'siti@aksikita.test',
                'organization' => 'Yayasan Harapan Bersama',
                'reason' => 'inappropriate_behavior',
                'description' => 'Laporan simulasi: terdapat dugaan perilaku kurang profesional dari penyelenggara kegiatan.',
                'status' => 'reviewed',
                'admin_notes' => 'Laporan sudah diperiksa dan masih memerlukan tindak lanjut.',
            ],
            [
                'reporter_email' => 'andi@aksikita.test',
                'organization' => 'Komunitas Peduli Lingkungan',
                'reason' => 'other',
                'description' => 'Laporan simulasi: terdapat kendala komunikasi mengenai jadwal kegiatan.',
                'status' => 'resolved',
                'admin_notes' => 'Permasalahan komunikasi telah diselesaikan melalui klarifikasi.',
            ],
        ];

        $admin = User::where('email', 'admin@aksikita.test')
            ->where('role', 'admin')
            ->firstOrFail();

        foreach ($organizationReports as $data) {
            $reporter = User::where(
                'email',
                $data['reporter_email']
            )
                ->where('role', 'volunteer')
                ->firstOrFail();

            $organization = OrganizationProfile::where(
                'organization_name',
                $data['organization']
            )->firstOrFail();

            $report = OrganizationReport::firstOrNew([
                'user_id' => $reporter->id,
                'organization_profile_id' => $organization->id,
                'reason' => $data['reason'],
                'description' => $data['description'],
            ]);

            if (!$report->exists) {
                $report->status = $data['status'];
                $report->evidence_path = null;

                if ($data['status'] !== 'pending') {
                    $report->admin_notes = $data['admin_notes'];
                    $report->reviewed_by = $admin->id;
                    $report->reviewed_at = now();
                }

                $report->save();
            }
        }
    }
}