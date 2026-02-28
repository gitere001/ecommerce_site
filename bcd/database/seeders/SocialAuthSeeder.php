<?php
namespace Database\Seeders;
use App\Models\SocialAuth;
use Illuminate\Database\Seeder;
class SocialAuthSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        SocialAuth::truncate();
        $data = [
            [
                'name'          => 'Google',
                'client_id'     => env('GOOGLE_CLIENT_ID', ''),
                'client_secret' => env('GOOGLE_CLIENT_SECRET', ''),
                'redirect'      => 'postmessage',
                'provider'      => 'google',
                'logo'          => 'assets/social/google.svg',
                'is_active'     => false,
            ],
            [
                'name'          => 'Facebook',
                'client_id'     => env('FACEBOOK_CLIENT_ID', ''),
                'client_secret' => env('FACEBOOK_CLIENT_SECRET', ''),
                'redirect'      => env('FACEBOOK_REDIRECT', ''),
                'provider'      => 'facebook',
                'logo'          => 'assets/social/facebook.svg',
                'is_active'     => false,
            ],
            [
                'name'          => 'Apple',
                'client_id'     => env('APPLE_CLIENT_ID', ''),
                'client_secret' => env('APPLE_CLIENT_SECRET', ''),
                'redirect'      => null,
                'provider'      => 'apple',
                'logo'          => 'assets/social/apple.svg',
                'is_active'     => false,
            ],
        ];
        SocialAuth::insert($data);
    }
}
