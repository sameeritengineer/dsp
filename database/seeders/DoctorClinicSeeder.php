<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\DoctorProfile;
use App\Models\DoctorService;
use App\Models\ClinicTiming;
use App\Models\Appointment;
use Illuminate\Database\Seeder;

class DoctorClinicSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create a doctor client
        $doctor = Client::create([
            'name' => 'Dr. Rajesh Kumar',
            'business_name' => 'Kumar Cardiac Clinic',
            'niche' => 'doctor',
            'domain' => 'kumar-cardiac',
            'api_key' => 'doctor_' . bin2hex(random_bytes(16)),
            'email' => 'doctor@kumarclinic.com',
            'password' => bcrypt('password'),
            'is_admin' => false,
        ]);

        // Create client_settings for the doctor
        $doctor->clientSetting()->create([
            'tagline' => 'Your Heart Health is Our Priority',
            'phone' => '9876543210',
            'address' => '123 Medical Avenue, New Delhi, Delhi 110001',
            'hero_title' => 'Compassionate Cardiac Care',
            'hero_subtitle' => 'Experienced cardiologist offering comprehensive heart care for all ages.',
            'cta_text' => 'Book Appointment',
            'primary_color' => '#2D9CDB',
            'secondary_color' => '#2F80ED',
            'button_color' => '#2D9CDB',
        ]);

        // Create doctor profile
        DoctorProfile::create([
            'client_id' => $doctor->id,
            'doctor_name' => 'Dr. Rajesh Kumar',
            'specialization' => 'Cardiologist',
            'experience' => 15,
            'qualification' => 'MD, DM (Cardiology)',
            'bio' => 'Highly experienced cardiologist with 15+ years of practice in treating cardiac patients.',
            'clinic_name' => 'Kumar Cardiac Clinic',
            'about' => 'Dr. Rajesh Kumar is a renowned cardiologist with expertise in interventional cardiology and heart failure management. He has successfully treated over 5000 cardiac patients and has published numerous research papers in international journals.',
        ]);

        // Create services
        $services = [
            [
                'title' => 'General Cardiac Consultation',
                'description' => 'Comprehensive cardiac evaluation and consultation with detailed risk assessment.',
                'price' => 100000, // ₹1000
                'duration' => 30,
            ],
            [
                'title' => 'Stress Test',
                'description' => 'Electrocardiogram stress test to assess heart function.',
                'price' => 300000, // ₹3000
                'duration' => 45,
            ],
            [
                'title' => 'Echo Cardiography',
                'description' => 'Ultrasound imaging of the heart to check structure and function.',
                'price' => 250000, // ₹2500
                'duration' => 30,
            ],
            [
                'title' => 'Angiography',
                'description' => 'Advanced imaging to visualize blood vessels and coronary arteries.',
                'price' => 500000, // ₹5000
                'duration' => 60,
            ],
            [
                'title' => 'Holter Monitoring',
                'description' => '24-hour heart rhythm monitoring for detecting arrhythmias.',
                'price' => 150000, // ₹1500
                'duration' => 15,
            ],
        ];

        foreach ($services as $index => $service) {
            DoctorService::create([
                'client_id' => $doctor->id,
                'title' => $service['title'],
                'description' => $service['description'],
                'price' => $service['price'],
                'duration' => $service['duration'],
                'is_active' => true,
                'sort_order' => $index + 1,
            ]);
        }

        // Create clinic timings
        $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
        foreach ($days as $day) {
            ClinicTiming::create([
                'client_id' => $doctor->id,
                'day' => $day,
                'open_time' => $day === 'Sunday' ? '10:00' : '09:00',
                'close_time' => $day === 'Sunday' ? '14:00' : '18:00',
                'is_open' => true,
            ]);
        }

        // Create sample appointments
        $patients = [
            ['name' => 'Amit Sharma', 'phone' => '9876543211', 'email' => 'amit@example.com'],
            ['name' => 'Priya Patel', 'phone' => '9876543212', 'email' => 'priya@example.com'],
            ['name' => 'Vikram Singh', 'phone' => '9876543213', 'email' => 'vikram@example.com'],
            ['name' => 'Neha Gupta', 'phone' => '9876543214', 'email' => 'neha@example.com'],
        ];

        foreach ($patients as $index => $patient) {
            Appointment::create([
                'client_id' => $doctor->id,
                'patient_name' => $patient['name'],
                'patient_phone' => $patient['phone'],
                'email' => $patient['email'],
                'appointment_date' => now()->addDays($index + 1)->setHour(10)->setMinute(0),
                'appointment_time' => '10:' . ($index * 15),
                'status' => $index === 0 ? 'confirmed' : 'pending',
                'notes' => 'Initial consultation for chest pain evaluation.',
            ]);
        }

        echo "✓ Doctor Clinic seeded successfully\n";
    }
}
