<?php

namespace Database\Seeders;

use App\Models\Room;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class KamoroHotelSeeder extends Seeder
{
    public function run(): void
    {
        // Le conteneur lance le seeder à chaque démarrage : ne jamais
        // réinitialiser le mot de passe d'un compte déjà existant.
        User::firstOrCreate(
            ['email' => 'superadmin@kamorohotel.com'],
            ['name' => 'Super Admin Kamoro', 'password' => Hash::make('super181802'), 'role' => 'superadmin']
        );

        $roomsData = [
            ['room_number' => '01', 'type' => 'Chambre Familiale', 'model' => 'Rez-de-chaussée', 'price' => 165000, 'fixed' => false],
            ['room_number' => '02', 'type' => 'Chambre Familiale', 'model' => 'Rez-de-chaussée', 'price' => 165000, 'fixed' => false],
            ['room_number' => '11', 'type' => 'Chambre Familiale', 'model' => '1er étage', 'price' => 175000, 'fixed' => false],
            ['room_number' => '12', 'type' => 'Chambre Familiale', 'model' => '1er étage', 'price' => 175000, 'fixed' => false],
            ['room_number' => '21', 'type' => 'Chambre Double', 'model' => 'Standard', 'price' => 115000, 'fixed' => false],
            ['room_number' => '22', 'type' => 'Chambre Double', 'model' => 'Standard', 'price' => 115000, 'fixed' => false],
            ['room_number' => '23', 'type' => 'Chambre Double', 'model' => 'Standard', 'price' => 115000, 'fixed' => false],
            ['room_number' => '24', 'type' => 'Chambre Double', 'model' => 'Standard', 'price' => 115000, 'fixed' => false],
            ['room_number' => '31', 'type' => 'Chambre Double', 'model' => 'Dernier étage', 'price' => 140000, 'fixed' => false],
        ];

        foreach ($roomsData as $roomData) {
            // Le seeder est lance a chaque demarrage Docker : ne jamais
            // ecraser le prix, le type ou le modele d'une chambre existante.
            Room::firstOrCreate(
                ['room_number' => $roomData['room_number']],
                [
                    'type' => $roomData['type'],
                    'model' => $roomData['model'],
                    'base_price_ariary' => $roomData['price'],
                    'is_fixed_price' => $roomData['fixed'],
                ]
            );
        }
    }
}
