<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Lead;

class LeadSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $leads = [
            [
                'first_name' => 'Amit',
                'last_name' => 'Sharma',
                'mobile' => '9876543210',
                'email' => 'amit.sharma@gmail.com',
                'state_id' => 'West Bengal',
                'city' => 'Kolkata',
                'pincode' => '700001',
                'lead_type' => 'Sell Product',
                'utm_source' => 'google',
                'utm_campaign' => 'search-ads',
                'utm_device' => 'Mobile',
                'store_area' => '1',
                'crm_status' => '1',
                'otp_status' => '1',
                'whatsapp_status' => '1',
            ],
            [
                'first_name' => 'Rahul',
                'last_name' => 'Verma',
                'mobile' => '8765432109',
                'email' => 'rahul.verma@yahoo.com',
                'state_id' => 'Delhi',
                'city' => 'New Delhi',
                'pincode' => '110001',
                'lead_type' => 'Buy Product',
                'utm_source' => 'facebook',
                'utm_campaign' => 'social-ads',
                'utm_device' => 'Desktop',
                'store_area' => '0',
                'crm_status' => '0',
                'otp_status' => '1',
                'whatsapp_status' => '0',
            ],
            [
                'first_name' => 'Priya',
                'last_name' => 'Sen',
                'mobile' => '7654321098',
                'email' => 'priya.sen@outlook.com',
                'state_id' => 'West Bengal',
                'city' => 'Kolkata',
                'pincode' => '700091',
                'lead_type' => 'Sell Product',
                'utm_source' => 'google',
                'utm_campaign' => 'display-ads',
                'utm_device' => 'Tablet',
                'store_area' => '1',
                'crm_status' => '1',
                'otp_status' => '0',
                'whatsapp_status' => '1',
            ],
            [
                'first_name' => 'Sandeep',
                'last_name' => 'Singh',
                'mobile' => '9988776655',
                'email' => 'sandeep.singh@gmail.com',
                'state_id' => 'Maharashtra',
                'city' => 'Mumbai',
                'pincode' => '400001',
                'lead_type' => 'Exchange',
                'utm_source' => 'direct',
                'utm_campaign' => 'direct-visit',
                'utm_device' => 'Mobile',
                'store_area' => '1',
                'crm_status' => '0',
                'otp_status' => '0',
                'whatsapp_status' => '0',
            ],
            [
                'first_name' => 'Neha',
                'last_name' => 'Gupta',
                'mobile' => '8877665544',
                'email' => 'neha.gupta@rediffmail.com',
                'state_id' => 'Karnataka',
                'city' => 'Bengaluru',
                'pincode' => '560001',
                'lead_type' => 'Sell Product',
                'utm_source' => 'instagram',
                'utm_campaign' => 'influencer-marketing',
                'utm_device' => 'Mobile',
                'store_area' => '1',
                'crm_status' => '1',
                'otp_status' => '1',
                'whatsapp_status' => '1',
            ],
            [
                'first_name' => 'Vikram',
                'last_name' => 'Rao',
                'mobile' => '7766554433',
                'email' => 'vikram.rao@gmail.com',
                'state_id' => 'Telangana',
                'city' => 'Hyderabad',
                'pincode' => '500001',
                'lead_type' => 'Repair',
                'utm_source' => 'google',
                'utm_campaign' => 'local-seo',
                'utm_device' => 'Mobile',
                'store_area' => '0',
                'crm_status' => '0',
                'otp_status' => '1',
                'whatsapp_status' => '1',
            ],
            [
                'first_name' => 'Ananya',
                'last_name' => 'Das',
                'mobile' => '6655443322',
                'email' => 'ananya.das@hotmail.com',
                'state_id' => 'West Bengal',
                'city' => 'Kolkata',
                'pincode' => '700012',
                'lead_type' => 'Sell Product',
                'utm_source' => 'youtube',
                'utm_campaign' => 'video-ads',
                'utm_device' => 'Desktop',
                'store_area' => '1',
                'crm_status' => '1',
                'otp_status' => '1',
                'whatsapp_status' => '0',
            ],
        ];

        foreach ($leads as $lead) {
            Lead::create($lead);
        }
    }
}
