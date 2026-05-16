<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Setting;

class SettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            // General Settings
            ['key' => 'site_name', 'label' => 'Site Name', 'value' => 'Excellence College', 'type' => 'text', 'group' => 'general', 'order' => 1],
            ['key' => 'site_tagline', 'label' => 'Site Tagline', 'value' => 'Shaping Future Leaders', 'type' => 'text', 'group' => 'general', 'order' => 2],
            ['key' => 'site_logo', 'label' => 'Site Logo', 'value' => '', 'type' => 'image', 'group' => 'general', 'order' => 3],
            ['key' => 'site_icon', 'label' => 'Site Icon/Favicon', 'value' => 'fa-graduation-cap', 'type' => 'text', 'group' => 'general', 'order' => 4],
            ['key' => 'site_logo_text', 'label' => 'Logo Text (if no logo image)', 'value' => 'Excellence College', 'type' => 'text', 'group' => 'general', 'order' => 5],

            // Banner Settings
            ['key' => 'banner_enabled', 'label' => 'Enable Banner', 'value' => '1', 'type' => 'text', 'group' => 'banner', 'order' => 1],
            ['key' => 'banner_text', 'label' => 'Banner Text', 'value' => 'Admissions Open for 2026! Apply Now and Get Early Bird Discount', 'type' => 'textarea', 'group' => 'banner', 'order' => 2],
            ['key' => 'banner_link', 'label' => 'Banner Link URL', 'value' => '#registration', 'type' => 'text', 'group' => 'banner', 'order' => 3],
            ['key' => 'banner_link_text', 'label' => 'Banner Link Text', 'value' => 'Apply Now', 'type' => 'text', 'group' => 'banner', 'order' => 4],
            ['key' => 'banner_bg_color', 'label' => 'Banner Background Color', 'value' => '#3b82f6', 'type' => 'text', 'group' => 'banner', 'order' => 5],
            ['key' => 'banner_text_color', 'label' => 'Banner Text Color', 'value' => '#ffffff', 'type' => 'text', 'group' => 'banner', 'order' => 6],

            // Hero Section
            ['key' => 'hero_title', 'label' => 'Hero Title', 'value' => 'Shape Your Future', 'type' => 'text', 'group' => 'hero', 'order' => 1],
            ['key' => 'hero_subtitle', 'label' => 'Hero Subtitle', 'value' => 'Join Excellence College - Where Dreams Meet Excellence', 'type' => 'text', 'group' => 'hero', 'order' => 2],
            ['key' => 'hero_button_text', 'label' => 'Hero Button Text', 'value' => 'Apply Now', 'type' => 'text', 'group' => 'hero', 'order' => 3],
            ['key' => 'hero_image', 'label' => 'Hero Background Image', 'value' => '', 'type' => 'image', 'group' => 'hero', 'order' => 4],

            // About Section
            ['key' => 'about_title', 'label' => 'About Title', 'value' => 'About Excellence College', 'type' => 'text', 'group' => 'about', 'order' => 1],
            ['key' => 'about_heading', 'label' => 'About Heading', 'value' => 'Building Tomorrow\'s Leaders', 'type' => 'text', 'group' => 'about', 'order' => 2],
            ['key' => 'about_description', 'label' => 'About Description', 'value' => 'Excellence College has been at the forefront of quality education for over 25 years. We provide world-class education with state-of-the-art facilities and experienced faculty.', 'type' => 'textarea', 'group' => 'about', 'order' => 3],
            ['key' => 'about_image', 'label' => 'About Section Image', 'value' => '', 'type' => 'image', 'group' => 'about', 'order' => 4],
            ['key' => 'about_established_year', 'label' => 'Established Year', 'value' => '1995', 'type' => 'text', 'group' => 'about', 'order' => 5],
            ['key' => 'stat_students', 'label' => 'Total Students', 'value' => '10000', 'type' => 'number', 'group' => 'about', 'order' => 6],
            ['key' => 'stat_faculty', 'label' => 'Faculty Members', 'value' => '500', 'type' => 'number', 'group' => 'about', 'order' => 7],
            ['key' => 'stat_placement', 'label' => 'Placement Rate (%)', 'value' => '95', 'type' => 'number', 'group' => 'about', 'order' => 8],
            ['key' => 'stat_countries', 'label' => 'Countries Represented', 'value' => '50', 'type' => 'number', 'group' => 'about', 'order' => 9],

            // Programs Section
            ['key' => 'programs_title', 'label' => 'Programs Section Title', 'value' => 'Our Programs', 'type' => 'text', 'group' => 'programs', 'order' => 1],
            ['key' => 'programs_subtitle', 'label' => 'Programs Subtitle', 'value' => 'Choose from our wide range of academic programs', 'type' => 'text', 'group' => 'programs', 'order' => 2],
            
            ['key' => 'program_engineering_title', 'label' => 'Engineering Program Title', 'value' => 'Engineering', 'type' => 'text', 'group' => 'programs', 'order' => 3],
            ['key' => 'program_engineering_desc', 'label' => 'Engineering Description', 'value' => 'Computer Science, Mechanical, Civil, Electrical & Electronics Engineering', 'type' => 'textarea', 'group' => 'programs', 'order' => 4],
            ['key' => 'program_engineering_image', 'label' => 'Engineering Image', 'value' => '', 'type' => 'image', 'group' => 'programs', 'order' => 5],
            
            ['key' => 'program_business_title', 'label' => 'Business Program Title', 'value' => 'Business Administration', 'type' => 'text', 'group' => 'programs', 'order' => 6],
            ['key' => 'program_business_desc', 'label' => 'Business Description', 'value' => 'MBA, BBA, Finance, Marketing, Human Resources Management', 'type' => 'textarea', 'group' => 'programs', 'order' => 7],
            ['key' => 'program_business_image', 'label' => 'Business Image', 'value' => '', 'type' => 'image', 'group' => 'programs', 'order' => 8],
            
            ['key' => 'program_science_title', 'label' => 'Science Program Title', 'value' => 'Sciences', 'type' => 'text', 'group' => 'programs', 'order' => 9],
            ['key' => 'program_science_desc', 'label' => 'Science Description', 'value' => 'Physics, Chemistry, Biology, Mathematics, Environmental Science', 'type' => 'textarea', 'group' => 'programs', 'order' => 10],
            ['key' => 'program_science_image', 'label' => 'Science Image', 'value' => '', 'type' => 'image', 'group' => 'programs', 'order' => 11],
            
            ['key' => 'program_arts_title', 'label' => 'Arts Program Title', 'value' => 'Arts & Humanities', 'type' => 'text', 'group' => 'programs', 'order' => 12],
            ['key' => 'program_arts_desc', 'label' => 'Arts Description', 'value' => 'English, History, Psychology, Sociology, Fine Arts, Music', 'type' => 'textarea', 'group' => 'programs', 'order' => 13],
            ['key' => 'program_arts_image', 'label' => 'Arts Image', 'value' => '', 'type' => 'image', 'group' => 'programs', 'order' => 14],

            // Facilities Section
            ['key' => 'facilities_title', 'label' => 'Facilities Section Title', 'value' => 'World-Class Facilities', 'type' => 'text', 'group' => 'facilities', 'order' => 1],
            ['key' => 'facility_library_title', 'label' => 'Library Title', 'value' => 'Modern Library', 'type' => 'text', 'group' => 'facilities', 'order' => 2],
            ['key' => 'facility_library_desc', 'label' => 'Library Description', 'value' => '100,000+ books and digital resources', 'type' => 'text', 'group' => 'facilities', 'order' => 3],
            ['key' => 'facility_library_image', 'label' => 'Library Image', 'value' => '', 'type' => 'image', 'group' => 'facilities', 'order' => 4],
            ['key' => 'facility_lab_title', 'label' => 'Lab Title', 'value' => 'Research Labs', 'type' => 'text', 'group' => 'facilities', 'order' => 5],
            ['key' => 'facility_lab_desc', 'label' => 'Lab Description', 'value' => 'State-of-the-art equipment and facilities', 'type' => 'text', 'group' => 'facilities', 'order' => 6],
            ['key' => 'facility_lab_image', 'label' => 'Lab Image', 'value' => '', 'type' => 'image', 'group' => 'facilities', 'order' => 7],
            ['key' => 'facility_sports_title', 'label' => 'Sports Title', 'value' => 'Sports Complex', 'type' => 'text', 'group' => 'facilities', 'order' => 8],
            ['key' => 'facility_sports_desc', 'label' => 'Sports Description', 'value' => 'Olympic-size pool, gym, and sports fields', 'type' => 'text', 'group' => 'facilities', 'order' => 9],
            ['key' => 'facility_sports_image', 'label' => 'Sports Image', 'value' => '', 'type' => 'image', 'group' => 'facilities', 'order' => 10],
            ['key' => 'facility_cafeteria_title', 'label' => 'Cafeteria Title', 'value' => 'Cafeteria', 'type' => 'text', 'group' => 'facilities', 'order' => 11],
            ['key' => 'facility_cafeteria_desc', 'label' => 'Cafeteria Description', 'value' => 'Healthy and diverse meal options', 'type' => 'text', 'group' => 'facilities', 'order' => 12],
            ['key' => 'facility_cafeteria_image', 'label' => 'Cafeteria Image', 'value' => '', 'type' => 'image', 'group' => 'facilities', 'order' => 13],
            ['key' => 'facility_hostel_title', 'label' => 'Hostel Title', 'value' => 'Hostel', 'type' => 'text', 'group' => 'facilities', 'order' => 14],
            ['key' => 'facility_hostel_desc', 'label' => 'Hostel Description', 'value' => 'Comfortable on-campus accommodation', 'type' => 'text', 'group' => 'facilities', 'order' => 15],
            ['key' => 'facility_hostel_image', 'label' => 'Hostel Image', 'value' => '', 'type' => 'image', 'group' => 'facilities', 'order' => 16],
            ['key' => 'facility_auditorium_title', 'label' => 'Auditorium Title', 'value' => 'Auditorium', 'type' => 'text', 'group' => 'facilities', 'order' => 17],
            ['key' => 'facility_auditorium_desc', 'label' => 'Auditorium Description', 'value' => '500+ seating capacity for events', 'type' => 'text', 'group' => 'facilities', 'order' => 18],
            ['key' => 'facility_auditorium_image', 'label' => 'Auditorium Image', 'value' => '', 'type' => 'image', 'group' => 'facilities', 'order' => 19],

            // Contact Information
            ['key' => 'contact_address', 'label' => 'Address', 'value' => '123 College Street, Education City', 'type' => 'textarea', 'group' => 'contact', 'order' => 1],
            ['key' => 'contact_phone', 'label' => 'Phone Number', 'value' => '+1 (555) 123-4567', 'type' => 'text', 'group' => 'contact', 'order' => 2],
            ['key' => 'contact_email', 'label' => 'Email Address', 'value' => 'info@excellencecollege.edu', 'type' => 'text', 'group' => 'contact', 'order' => 3],
            ['key' => 'contact_hours', 'label' => 'Working Hours', 'value' => 'Mon - Fri: 9:00 AM - 5:00 PM', 'type' => 'text', 'group' => 'contact', 'order' => 4],
            ['key' => 'contact_location_map', 'label' => 'Google Maps Embed URL', 'value' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3022.1841!2d-73.9875!3d40.7484!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zNDDCsDQ0JzU0LjIiTiA3M8KwNTknMTUuMCJX!5e0!3m2!1sen!2sus!4v1234567890', 'type' => 'textarea', 'group' => 'contact', 'order' => 5],
            ['key' => 'contact_city', 'label' => 'City', 'value' => 'Education City', 'type' => 'text', 'group' => 'contact', 'order' => 6],
            ['key' => 'contact_state', 'label' => 'State/Province', 'value' => 'State', 'type' => 'text', 'group' => 'contact', 'order' => 7],
            ['key' => 'contact_country', 'label' => 'Country', 'value' => 'Country', 'type' => 'text', 'group' => 'contact', 'order' => 8],
            ['key' => 'contact_zip', 'label' => 'ZIP/Postal Code', 'value' => '12345', 'type' => 'text', 'group' => 'contact', 'order' => 9],
            ['key' => 'social_facebook', 'label' => 'Facebook URL', 'value' => 'https://facebook.com/', 'type' => 'text', 'group' => 'contact', 'order' => 10],
            ['key' => 'social_twitter', 'label' => 'Twitter URL', 'value' => 'https://twitter.com/', 'type' => 'text', 'group' => 'contact', 'order' => 11],
            ['key' => 'social_instagram', 'label' => 'Instagram URL', 'value' => 'https://instagram.com/', 'type' => 'text', 'group' => 'contact', 'order' => 12],
            ['key' => 'social_linkedin', 'label' => 'LinkedIn URL', 'value' => 'https://linkedin.com/', 'type' => 'text', 'group' => 'contact', 'order' => 13],
['key' => 'social_youtube', 'label' => 'YouTube URL', 'value' => 'https://youtube.com/', 'type' => 'text', 'group' => 'contact', 'order' => 14],

            // Mission & Vision Settings
            ['key' => 'mission', 'label' => 'Our Mission', 'value' => 'To provide better vocational and training education that answers the technological and skilled needs.', 'type' => 'textarea', 'group' => 'about', 'order' => 50],
            ['key' => 'vision', 'label' => 'Our Vision', 'value' => 'Training youths latest technology practically to fit self employment agenda.', 'type' => 'textarea', 'group' => 'about', 'order' => 51],
         ];

        foreach ($settings as $setting) {
            Setting::updateOrCreate(
                ['key' => $setting['key']],
                $setting
            );
        }
    }
}
