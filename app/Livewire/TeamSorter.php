<?php

namespace App\Livewire;

use App\Models\Player;
use Livewire\Component;

class TeamSorter extends Component
{
    public $selectedPlayers = [];
    public $teams = [];
    public $errorMessage = '';
    public $teamsText = '';

    // Para o searchable select de levantadores
    public $searchSetter = '';
    public $showDropdownSetter = false;

    // Para o searchable select de jogadores
    public $searchPlayer = '';
    public $showDropdownPlayer = false;

    protected $listeners = ['playerAdded', 'playerRemoved'];

    public function mount()
    {
        $this->selectedPlayers = [];
        $this->teams = [];
    }

    public function addPlayer($playerId)
    {
        // CORREÇÃO: Garante que o ID seja um inteiro
        $playerId = (int) $playerId;

        if (count($this->selectedPlayers) >= 18) {
            $this->errorMessage = 'Máximo de 18 jogadores permitido';
            return;
        }

        $player = Player::find($playerId);

        if ($player && !$this->isPlayerSelected($playerId)) {
            $this->selectedPlayers[] = $player->toArray();
            $this->errorMessage = '';
        }
    }


    public function updatedSearchSetter()
    {
        $this->showDropdownSetter = !empty($this->searchSetter);
    }

    public function updatedSearchPlayer()
    {
        $this->showDropdownPlayer = !empty($this->searchPlayer);
    }

    public function toggleDropdownSetter()
    {
        $this->showDropdownSetter = !$this->showDropdownSetter;
        if ($this->showDropdownSetter) {
            $this->searchSetter = '';
        }
    }

    public function toggleDropdownPlayer()
    {
        $this->showDropdownPlayer = !$this->showDropdownPlayer;
        if ($this->showDropdownPlayer) {
            $this->searchPlayer = '';
        }
    }

    public function closeDropdownSetter()
    {
        $this->showDropdownSetter = false;
    }

    public function closeDropdownPlayer()
    {
        $this->showDropdownPlayer = false;
    }

    public function addPlayerFromSetter($playerId)
    {
        // CORREÇÃO: Garante que o ID seja um inteiro ao passar para addPlayer
        $this->addPlayer((int) $playerId);
        $this->searchSetter = '';
        $this->showDropdownSetter = false;
    }

    public function addPlayerFromPlayer($playerId)
    {
        // CORREÇÃO: Garante que o ID seja um inteiro ao passar para addPlayer
        $this->addPlayer((int) $playerId);
        $this->searchPlayer = '';
        $this->showDropdownPlayer = false;
    }

    public function removePlayer($playerId)
    {
        // CORREÇÃO: Garante que o ID seja um inteiro para comparação
        $playerId = (int) $playerId;

        $this->selectedPlayers = array_values(
            // Usa comparação estrita (===) e garante que o ID do jogador na lista seja int.
            array_filter($this->selectedPlayers, fn($p) => (int) $p['id'] !== $playerId)
        );
        $this->errorMessage = '';
    }

    public function isPlayerSelected($playerId)
    {
        // CORREÇÃO: Garante que o ID seja um inteiro para comparação
        $playerId = (int) $playerId;
        return collect($this->selectedPlayers)->contains('id', $playerId);
    }

    public function canGenerateTeams()
    {
        $count = count($this->selectedPlayers);
        return $count >= 12 && $count <= 18 && $this->getSettersCount() >= 3;
    }

    public function getSettersCount()
    {
        return collect($this->selectedPlayers)->where('is_setter', true)->count();
    }

    public function getFemalesCount()
    {
        return collect($this->selectedPlayers)->where('gender', 'feminino')->where('is_setter', false)->count();
    }

    public function getFiveStarsCount()
    {
        return collect($this->selectedPlayers)
            ->where('skill_level', 5)
            ->where('is_setter', false)
            ->count();
    }

    public function generateTeams()
    {
        if (!$this->canGenerateTeams()) {
            $this->errorMessage = 'Requisitos não atendidos para gerar times';
            return;
        }

        $this->errorMessage = '';

        $selectedPlayerIds = collect($this->selectedPlayers)->pluck('id')->toArray();
        $players = Player::whereIn('id', $selectedPlayerIds)->get();

        $setters = $players->where('is_setter', true);
        if ($setters->count() < 3) {
            $this->errorMessage = 'É necessário pelo menos 3 levantadores para formar 3 times';
            return;
        }

        $this->teams = $this->distributePlayersIntoTeams($players);
        $this->generateTeamsText();
    }

    private function distributePlayersIntoTeams($players)
    {
        $teams = [
            ['name' => 'Time 1', 'players' => [], 'color' => 'bg-blue-500'],
            ['name' => 'Time 2', 'players' => [], 'color' => 'bg-red-500'],
            ['name' => 'Time 3', 'players' => [], 'color' => 'bg-green-500']
        ];

        $availablePlayers = collect($players->toArray());

        // 1. Distribuir levantadores
        $setters = $availablePlayers->where('is_setter', true)->shuffle();
        $settersUsedAsSetters = 0;

        for ($i = 0; $i < 3 && $settersUsedAsSetters < $setters->count(); $i++) {
            $setter = $setters->skip($settersUsedAsSetters)->first();
            $setter['show_setter_badge'] = true;
            $teams[$i]['players'][] = $setter;

            // CORREÇÃO: Garante que a comparação de ID seja segura (tipagem)
            $availablePlayers = $availablePlayers->reject(fn($player) => (int) $player['id'] === (int) $setter['id']);
            $settersUsedAsSetters++;
        }

        // 2. Distribuir jogadores 5 estrelas
        $fiveStars = $availablePlayers->where('is_setter', false)
            ->where('skill_level', 5)
            ->shuffle();

        $fiveStarIndex = 0;
        for ($i = 0; $i < 3 && $fiveStarIndex < $fiveStars->count(); $i++) {
            $fiveStar = $fiveStars->skip($fiveStarIndex)->first();
            $fiveStar['show_setter_badge'] = false;
            $teams[$i]['players'][] = $fiveStar;

            // CORREÇÃO: Garante que a comparação de ID seja segura (tipagem)
            $availablePlayers = $availablePlayers->reject(fn($player) => (int) $player['id'] === (int) $fiveStar['id']);
            $fiveStarIndex++;
        }

        while ($fiveStarIndex < $fiveStars->count()) {
            $teamIndex = $this->getTeamWithFewestPlayers($teams);
            $fiveStar = $fiveStars->skip($fiveStarIndex)->first();
            $fiveStar['show_setter_badge'] = false;
            $teams[$teamIndex]['players'][] = $fiveStar;

            // CORREÇÃO: Garante que a comparação de ID seja segura (tipagem)
            $availablePlayers = $availablePlayers->reject(fn($player) => (int) $player['id'] === (int) $fiveStar['id']);
            $fiveStarIndex++;
        }

        // 3. Distribuir mulheres
        $females = $availablePlayers->where('gender', 'feminino')->shuffle();
        $femaleSettersInTeams = $this->countFemaleSettersInTeams($teams);
        $totalFemaleSetters = array_sum($femaleSettersInTeams);
        $remainingFemales = $females->count();

        if ($totalFemaleSetters >= 1 && $totalFemaleSetters <= 2 && $remainingFemales >= 1 && $remainingFemales <= 2) {
            $teamsWithMaleSetters = [];
            for ($i = 0; $i < 3; $i++) {
                if ($femaleSettersInTeams[$i] == 0) {
                    $teamsWithMaleSetters[] = $i;
                }
            }

            $femaleIndex = 0;
            foreach ($teamsWithMaleSetters as $teamIndex) {
                if ($femaleIndex < $females->count()) {
                    $female = $females->skip($femaleIndex)->first();
                    $female['show_setter_badge'] = false;
                    $teams[$teamIndex]['players'][] = $female;

                    // CORREÇÃO: Garante que a comparação de ID seja segura (tipagem)
                    $availablePlayers = $availablePlayers->reject(fn($player) => (int) $player['id'] === (int) $female['id']);
                    $femaleIndex++;
                }
            }

            while ($femaleIndex < $females->count()) {
                $teamIndex = $this->getTeamWithFewestPlayers($teams);
                $female = $females->skip($femaleIndex)->first();
                $female['show_setter_badge'] = false;
                $teams[$teamIndex]['players'][] = $female;

                // CORREÇÃO: Garante que a comparação de ID seja segura (tipagem)
                $availablePlayers = $availablePlayers->reject(fn($player) => (int) $player['id'] === (int) $female['id']);
                $femaleIndex++;
            }
        } else {
            $femaleIndex = 0;

            if ($females->count() >= 3) {
                for ($i = 0; $i < 3 && $femaleIndex < $females->count(); $i++) {
                    $female = $females->skip($femaleIndex)->first();
                    $female['show_setter_badge'] = false;
                    $teams[$i]['players'][] = $female;

                    // CORREÇÃO: Garante que a comparação de ID seja segura (tipagem)
                    $availablePlayers = $availablePlayers->reject(fn($player) => (int) $player['id'] === (int) $female['id']);
                    $femaleIndex++;
                }
            }

            while ($femaleIndex < $females->count()) {
                $teamIndex = $this->getTeamWithFewestPlayers($teams);
                $female = $females->skip($femaleIndex)->first();
                $female['show_setter_badge'] = false;
                $teams[$teamIndex]['players'][] = $female;

                // CORREÇÃO: Garante que a comparação de ID seja segura (tipagem)
                $availablePlayers = $availablePlayers->reject(fn($player) => (int) $player['id'] === (int) $female['id']);
                $femaleIndex++;
            }
        }

        // 4. Distribuir jogadores restantes
        $remainingPlayers = $availablePlayers->shuffle();

        foreach ($remainingPlayers as $player) {
            $teamIndex = $this->getTeamWithFewestPlayers($teams);
            if (count($teams[$teamIndex]['players']) < 6) {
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

    private function generateTeamsText()
    {
        if (empty($this->teams)) {
            $this->teamsText = '';
            return;
        }

        $text = "🏐 TIMES SORTEADOS 🏐\n\n";

        foreach ($this->teams as $index => $team) {
            $text .= "=== " . strtoupper($team['name']) . " ===\n";

            foreach ($team['players'] as $player) {
                $badge = ($player['show_setter_badge'] ?? false) ? ' (L)' : '';
                $text .= "• {$player['name']}{$badge}\n";
            }

            if ($index < count($this->teams) - 1) {
                $text .= "\n";
            }
        }

        $this->teamsText = $text;
    }

    public function render()
    {
        $availablePlayers = Player::orderBy('name')
            ->get()
            ->filter(fn($player) => !$this->isPlayerSelected($player->id));

        // Filtrar levantadores
        $availableSetters = $availablePlayers->where('is_setter', true);
        $filteredSetters = collect();
        if (!empty($this->searchSetter)) {
            $filteredSetters = $availableSetters->filter(function ($player) {
                return stripos($player->name, $this->searchSetter) !== false;
            })->take(10);
        }

        // Filtrar jogadores de linha
        $availableLinePlayers = $availablePlayers->where('is_setter', false);
        $filteredLinePlayers = collect();
        if (!empty($this->searchPlayer)) {
            $filteredLinePlayers = $availableLinePlayers->filter(function ($player) {
                return stripos($player->name, $this->searchPlayer) !== false;
            })->take(10);
        }

        return view('livewire.team-sorter', [
            'availableSetters' => $availableSetters,
            'filteredSetters' => $filteredSetters,
            'availableLinePlayers' => $availableLinePlayers,
            'filteredLinePlayers' => $filteredLinePlayers
        ]);
    }
}