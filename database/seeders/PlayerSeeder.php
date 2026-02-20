<?php

namespace Database\Seeders;

use App\Models\Player;
use Illuminate\Database\Seeder;

class PlayerSeeder extends Seeder
{
    public function run(): void
    {
        $players = [
            // Levantadores
            ['name' => 'Nathalia', 'gender' => 'feminino', 'skill_level' => 1, 'is_setter' => true],
            ['name' => 'Roberto', 'gender' => 'masculino', 'skill_level' => 1, 'is_setter' => true],
            ['name' => 'Fernanda', 'gender' => 'feminino', 'skill_level' => 1, 'is_setter' => true],
            ['name' => 'Arthur', 'gender' => 'masculino', 'skill_level' => 1, 'is_setter' => true],
            ['name' => 'Lana', 'gender' => 'feminino', 'skill_level' => 1, 'is_setter' => true],
            ['name' => 'Leo', 'gender' => 'masculino', 'skill_level' => 1, 'is_setter' => true],
            ['name' => 'Lucas Franklin', 'gender' => 'masculino', 'skill_level' => 1, 'is_setter' => true],
            
            // Jogadores 5 estrelas
            ['name' => 'Felipe', 'gender' => 'masculino', 'skill_level' => 5, 'is_setter' => false],
            ['name' => 'Tales', 'gender' => 'masculino', 'skill_level' => 5, 'is_setter' => false],
            ['name' => 'Ikaro', 'gender' => 'masculino', 'skill_level' => 5, 'is_setter' => false],
            
            // Jogadores 4 estrelas
            ['name' => 'Manel', 'gender' => 'masculino', 'skill_level' => 4, 'is_setter' => false],
            ['name' => 'Heitor', 'gender' => 'masculino', 'skill_level' => 4, 'is_setter' => false],
            ['name' => 'Leo', 'gender' => 'masculino', 'skill_level' => 4, 'is_setter' => false],
            ['name' => 'Italo', 'gender' => 'masculino', 'skill_level' => 4, 'is_setter' => false],
            ['name' => 'Arthur', 'gender' => 'masculino', 'skill_level' => 4, 'is_setter' => false],
            ['name' => 'David', 'gender' => 'masculino', 'skill_level' => 4, 'is_setter' => false],

            // Jogadores 3 estrelas
            ['name' => 'Lucas Rocha', 'gender' => 'masculino', 'skill_level' => 3, 'is_setter' => false],
            ['name' => 'Mateus Lucas', 'gender' => 'masculino', 'skill_level' => 3, 'is_setter' => false],
            ['name' => 'Kauã', 'gender' => 'masculino', 'skill_level' => 3, 'is_setter' => false],
            ['name' => 'Roberto', 'gender' => 'masculino', 'skill_level' => 3, 'is_setter' => false],
            ['name' => 'Berg', 'gender' => 'masculino', 'skill_level' => 3, 'is_setter' => false],
            ['name' => 'Luís', 'gender' => 'masculino', 'skill_level' => 3, 'is_setter' => false],
            ['name' => 'Mateus Lopes', 'gender' => 'masculino', 'skill_level' => 3, 'is_setter' => false],
            ['name' => 'Franklin', 'gender' => 'masculino', 'skill_level' => 3, 'is_setter' => false],

            // Jogadores 2 estrelas
            ['name' => 'Momô', 'gender' => 'masculino', 'skill_level' => 2, 'is_setter' => false],
            ['name' => 'Edjanilson', 'gender' => 'masculino', 'skill_level' => 2, 'is_setter' => false],
            ['name' => 'Gugu', 'gender' => 'masculino', 'skill_level' => 2, 'is_setter' => false],
            ['name' => 'Afonson', 'gender' => 'masculino', 'skill_level' => 3, 'is_setter' => false],
            ['name' => 'Henrique', 'gender' => 'masculino', 'skill_level' => 2, 'is_setter' => false],
            ['name' => 'Cauã', 'gender' => 'masculino', 'skill_level' => 2, 'is_setter' => false],

            //Meninas
            ['name' => 'Waleska', 'gender' => 'feminino', 'skill_level' => 2, 'is_setter' => false],
            ['name' => 'Waldjane', 'gender' => 'feminino', 'skill_level' => 2, 'is_setter' => false],
            ['name' => 'Jeynne', 'gender' => 'feminino', 'skill_level' => 1, 'is_setter' => false],
            ['name' => 'Naiara', 'gender' => 'feminino', 'skill_level' => 1, 'is_setter' => false],
            ['name' => 'Yasmin', 'gender' => 'feminino', 'skill_level' => 2, 'is_setter' => false],
            ['name' => 'Fernanda', 'gender' => 'feminino', 'skill_level' => 1, 'is_setter' => false],
            ['name' => 'Esther', 'gender' => 'feminino', 'skill_level' => 1, 'is_setter' => false],
            // ['name' => 'Leticia', 'gender' => 'feminino', 'skill_level' => 1, 'is_setter' => false],

        ];

        foreach ($players as $player) {
            Player::create($player);
        }
    }
}