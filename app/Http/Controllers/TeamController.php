<?php

namespace App\Http\Controllers;

use App\Models\Player;
use Illuminate\Http\Request;

class TeamController extends Controller
{
    public function index()
    {
        $players = Player::orderBy('name')->get();
        return view('teams.index', compact('players'));
    }

    public function generateTeams(Request $request)
    {
        $selectedPlayerIds = $request->input('players', []);
        
        if (count($selectedPlayerIds) < 12 || count($selectedPlayerIds) > 18) {
            return response()->json([
                'error' => 'Número de jogadores deve ser entre 12 e 18'
            ], 400);
        }

        $players = Player::whereIn('id', $selectedPlayerIds)->get();
        
        $setters = $players->where('is_setter', true);
        if ($setters->count() < 3) {
            return response()->json([
                'error' => 'É necessário pelo menos 3 levantadores para formar 3 times'
            ], 400);
        }

        // Algoritmo de formação de times
        $teams = $this->distributePlayersIntoTeams($players);
        
        return response()->json([
            'teams' => $teams
        ]);
    }

    private function distributePlayersIntoTeams($players)
    {
        // Inicializar 3 times
        $teams = [
            ['name' => 'Time 1', 'players' => [], 'color' => 'bg-blue-500'],
            ['name' => 'Time 2', 'players' => [], 'color' => 'bg-red-500'],
            ['name' => 'Time 3', 'players' => [], 'color' => 'bg-green-500']
        ];

        // Criar uma cópia dos jogadores para manipular
        $availablePlayers = collect($players->toArray());

        // 1. Distribuir os 3 primeiros levantadores (1 por time)
        $setters = $availablePlayers->where('is_setter', true)->shuffle();
        $settersUsedAsSetters = 0;
        
        for ($i = 0; $i < 3 && $settersUsedAsSetters < $setters->count(); $i++) {
            $setter = $setters->skip($settersUsedAsSetters)->first();
            
            // Marcar este levantador como "ativo" (mostrará L)
            $setter['show_setter_badge'] = true;
            
            $teams[$i]['players'][] = $setter;
            
            // Remover da lista de disponíveis
            $availablePlayers = $availablePlayers->reject(function($player) use ($setter) {
                return $player['id'] == $setter['id'];
            });
            
            $settersUsedAsSetters++;
        }

        // 2. Distribuir jogadores 5 estrelas (não levantadores)
        $fiveStars = $availablePlayers->where('is_setter', false)
                                    ->where('skill_level', 5)
                                    ->shuffle();

        $fiveStarIndex = 0;
        // Dar pelo menos um 5 estrelas para cada time (se possível)
        for ($i = 0; $i < 3 && $fiveStarIndex < $fiveStars->count(); $i++) {
            $fiveStar = $fiveStars->skip($fiveStarIndex)->first();
            $fiveStar['show_setter_badge'] = false;
            
            $teams[$i]['players'][] = $fiveStar;
            
            // Remover da lista de disponíveis
            $availablePlayers = $availablePlayers->reject(function($player) use ($fiveStar) {
                return $player['id'] == $fiveStar['id'];
            });
            
            $fiveStarIndex++;
        }
        
        // Distribuir 5 estrelas restantes
        while ($fiveStarIndex < $fiveStars->count()) {
            $teamIndex = $this->getTeamWithFewestPlayers($teams);
            $fiveStar = $fiveStars->skip($fiveStarIndex)->first();
            $fiveStar['show_setter_badge'] = false;
            
            $teams[$teamIndex]['players'][] = $fiveStar;
            
            // Remover da lista de disponíveis
            $availablePlayers = $availablePlayers->reject(function($player) use ($fiveStar) {
                return $player['id'] == $fiveStar['id'];
            });
            
            $fiveStarIndex++;
        }

        // 3. Distribuir mulheres restantes com nova lógica
        $females = $availablePlayers->where('gender', 'feminino')->shuffle();
        $femaleSettersInTeams = $this->countFemaleSettersInTeams($teams);
        $totalFemaleSetters = array_sum($femaleSettersInTeams);
        $remainingFemales = $females->count();

        // Se tem 1-2 levantadoras mulheres nos times E só tem 1-2 outras mulheres
        if ($totalFemaleSetters >= 1 && $totalFemaleSetters <= 2 && $remainingFemales >= 1 && $remainingFemales <= 2) {
            // Priorizar times com levantadores homens
            $teamsWithMaleSetters = [];
            for ($i = 0; $i < 3; $i++) {
                if ($femaleSettersInTeams[$i] == 0) {
                    $teamsWithMaleSetters[] = $i;
                }
            }
            
            // Colocar as mulheres restantes nos times com levantadores homens
            $femaleIndex = 0;
            foreach ($teamsWithMaleSetters as $teamIndex) {
                if ($femaleIndex < $females->count()) {
                    $female = $females->skip($femaleIndex)->first();
                    $female['show_setter_badge'] = false;
                    
                    $teams[$teamIndex]['players'][] = $female;
                    
                    // Remover da lista de disponíveis
                    $availablePlayers = $availablePlayers->reject(function($player) use ($female) {
                        return $player['id'] == $female['id'];
                    });
                    
                    $femaleIndex++;
                }
            }
            
            // Se ainda sobraram mulheres, distribuir normalmente
            while ($femaleIndex < $females->count()) {
                $teamIndex = $this->getTeamWithFewestPlayers($teams);
                $female = $females->skip($femaleIndex)->first();
                $female['show_setter_badge'] = false;
                
                $teams[$teamIndex]['players'][] = $female;
                
                // Remover da lista de disponíveis
                $availablePlayers = $availablePlayers->reject(function($player) use ($female) {
                    return $player['id'] == $female['id'];
                });
                
                $femaleIndex++;
            }
        } else {
            // Lógica original para outros casos
            $femaleIndex = 0;
            
            // Se tiver 3 ou mais mulheres, dar pelo menos uma para cada time
            if ($females->count() >= 3) {
                // Dar pelo menos uma mulher para cada time
                for ($i = 0; $i < 3 && $femaleIndex < $females->count(); $i++) {
                    $female = $females->skip($femaleIndex)->first();
                    // Se for levantadora extra, não mostrar badge
                    $female['show_setter_badge'] = false;
                    
                    $teams[$i]['players'][] = $female;
                    
                    // Remover da lista de disponíveis
                    $availablePlayers = $availablePlayers->reject(function($player) use ($female) {
                        return $player['id'] == $female['id'];
                    });
                    
                    $femaleIndex++;
                }
            }
            
            // Distribuir mulheres restantes (ou todas se forem menos de 3)
            while ($femaleIndex < $females->count()) {
                $teamIndex = $this->getTeamWithFewestPlayers($teams);
                $female = $females->skip($femaleIndex)->first();
                $female['show_setter_badge'] = false;
                
                $teams[$teamIndex]['players'][] = $female;
                
                // Remover da lista de disponíveis
                $availablePlayers = $availablePlayers->reject(function($player) use ($female) {
                    return $player['id'] == $female['id'];
                });
                
                $femaleIndex++;
            }
        }

        // 4. Distribuir todos os jogadores restantes (incluindo levantadores extras)
        $remainingPlayers = $availablePlayers->shuffle();

        foreach ($remainingPlayers as $player) {
            $teamIndex = $this->getTeamWithFewestPlayers($teams);
            if (count($teams[$teamIndex]['players']) < 6) {
                // Levantadores extras não mostram badge
                $player['show_setter_badge'] = false;
                $teams[$teamIndex]['players'][] = $player;
            }
        }

        return $teams;
    }

    private function countFemaleSettersInTeams($teams)
    {
        $femaleSettersCount = [0, 0, 0];
        
        for ($i = 0; $i < 3; $i++) {
            foreach ($teams[$i]['players'] as $player) {
                if (isset($player['show_setter_badge']) && $player['show_setter_badge'] && $player['gender'] === 'feminino') {
                    $femaleSettersCount[$i]++;
                }
            }
        }
        
        return $femaleSettersCount;
    }

    private function getTeamWithFewestPlayers($teams)
    {
        $minPlayers = min(count($teams[0]['players']), count($teams[1]['players']), count($teams[2]['players']));
        
        for ($i = 0; $i < 3; $i++) {
            if (count($teams[$i]['players']) === $minPlayers) {
                return $i;
            }
        }
        
        return 0;
    }
}