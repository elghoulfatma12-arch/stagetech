<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Event;

class EventSeeder extends Seeder{
public function run(): void{
$events = [['title' => 'Avengers: Endgame','description' => 'A team of superheroes joins forces to fight a powerful villain.','image_path' => 'https://images.unsplash.com/photo-1612831664352-7f4d6a1b0a5b?auto=format&fit=crop&w=800&q=80']];
['title' => 'Black Panther','description' => 'A superhero returns to his homeland to fight for his people.','image_path' => 'https://images.unsplash.com/photo-1608130357436-5f95b3f0c4c0?auto=format&fit=crop&w=800&q=80'];
['title' => 'Inception','description' => 'A thief enters people\'s dreams to steal secrets.','image_path' => 'https://images.unsplash.com/photo-1581905764498-1d8d9dba07ff?auto=format&fit=crop&w=800&q=80'  ];

        foreach ($events as $event) {
            Event::create($event);
        }
    }
}