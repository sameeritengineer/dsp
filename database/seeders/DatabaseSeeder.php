<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\Faq;
use App\Models\Lead;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create a system admin user for the admin panel
        User::firstOrCreate(
            ['email' => 'admin@aichatboat.test'],
            ['name' => 'Super Admin', 'password' => Hash::make('password')]
        );

        // Create a platform admin client (optional tenant-level admin)
        $platformAdmin = Client::firstOrCreate(
            ['api_key' => 'platform_admin_api'],
            [
                'name' => 'Platform Admin',
                'business_name' => 'AICHATBOAT Admin',
                'niche' => 'coaching',
                'email' => 'admin@aichatboat.test',
                'password' => Hash::make('password'),
                'is_admin' => true,
            ]
        );

        // Ensure client settings exist for platform admin
        if (! $platformAdmin->clientSetting) {
            $platformAdmin->clientSetting()->create([
                'tagline' => 'Platform Administration',
                'primary_color' => '#111827',
                'secondary_color' => '#374151',
                'button_color' => '#111827',
                'theme' => 'basic',
            ]);
        }

        // Create dummy clients
        $client1 = Client::create([
            'name' => 'Fitness Pro Gym',
            'business_name' => 'Fitness Pro',
            'niche' => 'gym',
            'domain' => 'fitnesspro.com',
            'api_key' => 'api_key_fitness_pro',
            'email' => 'gym@fitnesspro.com',
            'password' => Hash::make('password'),
        ]);

        // Extended settings for client1
        $client1->clientSetting()->create([
            'tagline' => 'Your Body, Your Goals, Our Commitment',
            'whatsapp_number' => '+1234567890',
            'phone' => '+1-800-FITNESS',
            'address' => '123 Fitness Street, New York, NY 10001',
            'hero_title' => 'Transform Your Body Today',
            'hero_subtitle' => 'Join thousands of members achieving their fitness goals with our expert trainers and state-of-the-art equipment.',
            'cta_text' => 'Start Your Free Trial',
            'primary_color' => '#FF6B35',
            'secondary_color' => '#F7931E',
            'button_color' => '#FF6B35',
        ]);

        $client2 = Client::create([
            'name' => 'Beauty Salon Spa',
            'business_name' => 'Elegance Salon & Spa',
            'niche' => 'salon',
            'domain' => 'beautysalon.com',
            'api_key' => 'api_key_beauty_salon',
            'email' => 'salon@beautysalon.com',
            'password' => Hash::make('password'),
        ]);

        // Extended settings for client2
        $client2->clientSetting()->create([
            'tagline' => 'Where Beauty Meets Wellness',
            'whatsapp_number' => '+0987654321',
            'phone' => '+1-800-BEAUTY',
            'address' => '456 Beauty Avenue, Los Angeles, CA 90001',
            'hero_title' => 'Discover Your Best Self',
            'hero_subtitle' => 'Experience premium beauty and wellness services in our luxurious salon.',
            'cta_text' => 'Book Your Appointment',
            'primary_color' => '#E94B84',
            'secondary_color' => '#D946A6',
            'button_color' => '#E94B84',
        ]);

        // Create FAQs for client1
        Faq::create([
            'client_id' => $client1->id,
            'question' => 'What are your gym hours?',
            'answer' => 'We are open from 6 AM to 10 PM Monday to Friday, and 8 AM to 8 PM on weekends.',
        ]);

        Faq::create([
            'client_id' => $client1->id,
            'question' => 'Do you offer personal training?',
            'answer' => 'Yes, we have certified personal trainers available. Contact us to schedule a session.',
        ]);

        Faq::create([
            'client_id' => $client1->id,
            'question' => 'What is the membership fee?',
            'answer' => 'Our basic membership starts at $29.99 per month. Premium plans are available.',
        ]);

        // Create FAQs for client2
        Faq::create([
            'client_id' => $client2->id,
            'question' => 'What services do you offer?',
            'answer' => 'We offer haircuts, styling, facials, massages, and nail services.',
        ]);

        Faq::create([
            'client_id' => $client2->id,
            'question' => 'Do you require appointments?',
            'answer' => 'Appointments are recommended for most services. Walk-ins are welcome for quick services.',
        ]);

        // Create dummy leads
        Lead::create([
            'client_id' => $client1->id,
            'name' => 'John Doe',
            'phone' => '+1111111111',
            'message' => 'Interested in personal training. Please call me at 111-111-1111.',
            'source' => 'chatbot',
        ]);

        Lead::create([
            'client_id' => $client2->id,
            'phone' => '+2222222222',
            'message' => 'Looking for a facial appointment. My number is 222-222-2222.',
            'source' => 'chatbot',
        ]);

        // Seed a doctor clinic and related data
        $this->call(DoctorClinicSeeder::class);
    }
}
