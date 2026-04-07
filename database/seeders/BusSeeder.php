<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

use function Laravel\Prompts\title;

class BusSeeder extends Seeder
{

    public function run(): void
    {
        DB::table('homes')->insert([
            [
                'title' => "BUS YOUR TREVEL JOURNEY",
                'description' => 'Where Every Bus Ride Feels Magical!',
                'photo' => 'bus.png'
            ]
        ]);
        DB::table('buses')->insert([
            [
                'title' => 'Sacred Calm at Badrinath Temple',
                'location' => 'Badrinath, Uttarakhand, India',
                'rating' => 4.7,
                'image' => 'card.jpg'
            ],

            [
                'title' => 'Divine Majesty at Jagannath Temple.',
                'location' => 'Puri, Odisha, India',
                'rating' => 4.8,
                'image' => 'card2.jpg'
            ],
            [
                'title' => 'Spiritual Serenity at Neem Karoli Temple.',
                'location' => 'Dehradun, India',
                'rating' => 4.5,
                'image' => 'card3.webp'
            ]
        ]);
        DB::table('journeys')->insert([
            [
                'title' => 'Seamless Booking Process',
                'subtitle' => 'Seat Booking, one Click Away',
                'description' => 'Everything is just a click away...',
                'icon' => 'ri-bookmark-3-line'
            ],
            [
                'title' => 'Tailored Itineraries',
                'subtitle' => 'Customized Plans Just for You',
                'description' => 'We create plans just for you...',
                'icon' => 'ri-landscape-fill'
            ],
            [
                'title' => 'Expert Local Insights',
                'subtitle' => 'Insider Tips and Recommendations',
                'description' => 'From the best boarding points to local travel hacks...',
                'icon' => 'ri-map-2-line'
            ]
        ]);
        DB::table('showcases')->insert([
            [
                'title' => "Ignite Your Wanderlust with Every Bus Ride",
                'description' => "Traveling by bus offers comfort and stunning views on your way to
                amazing destinations. With spacious seats and air conditioning, you
                can relax and enjoy the ride, whether you're heading to a vibrant city
                or a peaceful getaway. It’s the perfect way to travel affordably and
                conveniently while experiencing the beauty of the journey.",
                'content' => "Explore the World by Bus with Ease Hop on a bus and experience the joy
                of travel at your own pace. From comfortable seating to scenic routes,
                our buses offer the perfect way to explore cities, nature, and
                everything in between. Whether it's a quick trip or a long adventure,
                sit back, relax, and enjoy the ride.",
                'photo' => 'showcase.webp'
            ],
        ]);
        DB::table('reytings')->insert([
            [
                'title' => '10+',
                'description' => 'Years Experience'
            ],
            [
                'title' => '12k',
                'description' => 'Happy Clientse'
            ],
            [
                'title' => '4.8',
                'description' => 'Overrall Ratings'
            ],
        ]);
        DB::table('discovers')->insert([
            [
                'title' => 'Your Road, Your Story',
                'description' => 'Experience the freedom of travel...',
                'icon' => 'ri-camera-lens-line'
            ],
            [
                'title' => 'Coastal Wonders',
                'description' => 'Explore coastal beauty...',
                'icon' => 'ri-ship-line'
            ],
            [
                'title' => 'Historic Landmarks',
                'description' => 'Historic landmarks on our...',
                'icon' => 'ri-landscape-line'
            ]
        ]);
    }
}
