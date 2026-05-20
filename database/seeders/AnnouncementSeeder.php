<?php

namespace Database\Seeders;

use App\Models\Announcement;
use Illuminate\Database\Seeder;

class AnnouncementSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create some realistic school announcements
        Announcement::create([
            'title' => 'Welcome Back to School — SY 2026–2027!',
            'category' => 'General',
            'date' => '2026-09-01',
            'content' => 'We are excited to welcome all students, faculty, and staff back for a brand-new academic year! Please check your class schedules on the student portal and attend the opening ceremony on September 3 at 8:00 AM in the main auditorium.',
            'priority' => 'high',
            'is_published' => true,
        ]);

        Announcement::create([
            'title' => 'Parent-Teacher Conference Schedule',
            'category' => 'Academic',
            'date' => '2026-09-15',
            'content' => 'Parent-Teacher conferences will be held on September 15–16 from 9:00 AM to 4:00 PM. Parents may sign up for a time slot through the school portal or by contacting the registrar\'s office directly.',
            'priority' => 'normal',
            'is_published' => true,
        ]);

        Announcement::create([
            'title' => 'Annual Sports Day — October 5',
            'category' => 'Sports',
            'date' => '2026-10-05',
            'content' => 'Join us for the annual Sports Day! Track & field, volleyball, basketball, and badminton events start at 8:00 AM. Wear your house colors and bring your school spirit! Sign-up sheets are available at the PE office.',
            'priority' => 'normal',
            'is_published' => true,
        ]);

        Announcement::create([
            'title' => 'Science Fair 2026 — Call for Entries',
            'category' => 'Academic',
            'date' => '2026-10-20',
            'content' => 'The annual Science Fair is open for entries! Students from Grades 7–12 may submit their project proposals to the Science Department by October 10. The fair will be held on October 20 in the gymnasium.',
            'priority' => 'normal',
            'is_published' => true,
        ]);

        Announcement::create([
            'title' => 'Holiday Break — No Classes',
            'category' => 'Administration',
            'date' => '2026-11-01',
            'content' => 'Please be reminded that there will be no classes from November 1–2 in observance of All Saints\' Day and All Souls\' Day. Regular classes resume on November 3.',
            'priority' => 'low',
            'is_published' => true,
        ]);

        Announcement::create([
            'title' => 'Emergency: Typhoon Alert — Classes Suspended',
            'category' => 'Emergency',
            'date' => '2026-09-20',
            'content' => 'Due to Typhoon Signal No. 2 raised over the province, all classes at all levels are SUSPENDED effective immediately. Stay safe and monitor official announcements. Classes will resume once the signal is lowered.',
            'priority' => 'urgent',
            'is_published' => true,
        ]);

        // Also generate a few random ones (commented out to keep the announcement board clean and realistic)
        // Announcement::factory()->count(6)->create();
    }
}
