<?php

namespace App\Jobs;

use App\Models\User;
use App\Models\Nickname;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class CreateRandomNickname implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $users = User::all();
        $apiSuccess=false;
        // Ellenőrizzük, hogy a Pokemon API használata engedélyezett-e a környezeti változóban
        if (env('POKEMON_API_ENABLED', false)) {
            #kiküszöbölöm a SSL hibát, ami miatt nem tudtam elérni az API-t (nem egy szép megoldás, de a legegyszerűbb)
            $response = Http::withOptions(['verify' => false,])->get('https://pokeapi.co/api/v2/pokemon?limit=1000');
            if ($response->successful()) {
                $pokemonList = $response->json()['results'];
                $pokemonNames = array_column($pokemonList, 'name'); 

                foreach ($users as $user) {
                    $randomNickname = $pokemonNames[array_rand($pokemonNames)];
                    Nickname::create([
                        'user_id' => $user->id,
                        'nickname' => $randomNickname,
                    ]);
                }
                $apiSuccess=true;
            }
        }
        // Fallback: véletlenszerű string generálása
        if (!$apiSuccess) {
            foreach ($users as $user) {

                $randomNickname = Str::random(8);
                Nickname::create([
                    'user_id' => $user->id,
                    'nickname' => $randomNickname,
                ]);
            }
        }
    }
}
