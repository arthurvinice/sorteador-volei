<div>
    <div class="container mx-auto px-4 py-8">
        <!-- Header -->
        <div class="text-center mb-8">
            <div class="flex items-center justify-center mb-4">
                <div class="relative">
                    <img src="/images/kalangus.png" alt="Logo Kalangus Vôlei"
                        class="w-20 h-20 object-contain rounded-full shadow-lg border-4 border-white bg-white p-1 mr-4">
                </div>
                <h1 class="text-4xl font-bold text-stone-50">
                    Sorteador Kalangus Vôlei
                </h1>
            </div>
            <p class="text-stone-50">Selecione os jogadores e divirta-se.</p>
        </div>

        <div class="grid lg:grid-cols-3 gap-8">
            <!-- Seleção de Jogadores -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h2 class="text-xl font-semibold text-gray-800 mb-4 flex items-center">
                        <span class="mr-2">👥</span> Selecionar Jogadores
                    </h2>

                    <!-- Select de Levantadores -->
                    <div class="mb-4 relative">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <span class="inline-flex items-center">
                                <span class="bg-purple-600 text-white px-2 py-0.5 rounded text-xs font-bold mr-2">L</span>
                                Adicionar Levantador
                            </span>
                        </label>

                        <div class="relative" x-data="{ open: @entangle('showDropdownSetter') }" @click.away="open = false; $wire.closeDropdownSetter()">
                            <div class="relative flex">
                                <input
                                    type="text"
                                    wire:model.live.debounce.300ms="searchSetter"
                                    @click="open = true; $wire.set('showDropdownSetter', true)"
                                    placeholder="Pesquisar levantador..."
                                    class="flex-1 border border-gray-300 rounded-l-lg px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                                    autocomplete="off">
                                <button
                                    type="button"
                                    @click.stop="$wire.toggleDropdownSetter()"
                                    class="px-4 border border-l-0 border-gray-300 rounded-r-lg bg-gray-50 hover:bg-gray-100 transition-colors focus:outline-none focus:ring-2 focus:ring-purple-500">
                                    <svg
                                        class="w-5 h-5 text-gray-600 transition-transform duration-200"
                                        :class="{ 'rotate-180': open }"
                                        fill="none"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                </button>
                            </div>

                            <div
                                x-show="open"
                                x-transition:enter="transition ease-out duration-200"
                                x-transition:enter-start="opacity-0 transform scale-95"
                                x-transition:enter-end="opacity-100 transform scale-100"
                                x-transition:leave="transition ease-in duration-150"
                                x-transition:leave-start="opacity-100 transform scale-100"
                                x-transition:leave-end="opacity-0 transform scale-95"
                                class="absolute z-50 w-full mt-1 bg-white border border-gray-300 rounded-lg shadow-lg max-h-60 overflow-y-auto">
                                @php
                                $settersToShow = !empty($searchSetter) ? $filteredSetters : $availableSetters->take(50);
                                @endphp

                                @if(count($settersToShow) > 0)
                                @foreach($settersToShow as $player)
                                <button
                                    type="button"
                                    wire:click="addPlayerFromSetter({{ $player->id }})"
                                    class="w-full text-left px-4 py-3 hover:bg-purple-50 transition-colors border-b border-gray-100 last:border-b-0 focus:bg-purple-50 focus:outline-none">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center space-x-3">
                                            <div class="w-8 h-8 rounded-full flex items-center justify-center text-white text-sm font-bold {{ $player->gender === 'feminino' ? 'bg-pink-500' : 'bg-blue-500' }}">
                                                <span>{{ $player->gender === 'feminino' ? '♀' : '♂' }}</span>
                                            </div>
                                            <div>
                                                <div class="font-medium text-gray-800">{{ $player->name }}</div>
                                                <div class="text-xs text-gray-500">Levantador</div>
                                            </div>
                                        </div>
                                        <svg class="w-5 h-5 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                        </svg>
                                    </div>
                                </button>
                                @endforeach
                                @else
                                <div class="px-4 py-8 text-center text-gray-500">
                                    @if(!empty($searchSetter))
                                    Nenhum levantador encontrado para "{{ $searchSetter }}"
                                    @else
                                    Nenhum levantador disponível
                                    @endif
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Select de Jogadores de Linha -->
                    <div class="mb-4 relative">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            <span class="inline-flex items-center">
                                <span class="text-yellow-500 mr-2">⭐</span>
                                Adicionar Jogador de Linha
                            </span>
                        </label>

                        <div class="relative" x-data="{ open: @entangle('showDropdownPlayer') }" @click.away="open = false; $wire.closeDropdownPlayer()">
                            <div class="relative flex">
                                <input
                                    type="text"
                                    wire:model.live.debounce.300ms="searchPlayer"
                                    @click="open = true; $wire.set('showDropdownPlayer', true)"
                                    placeholder="Pesquisar jogador..."
                                    class="flex-1 border border-gray-300 rounded-l-lg px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                    autocomplete="off">
                                <button
                                    type="button"
                                    @click.stop="$wire.toggleDropdownPlayer()"
                                    class="px-4 border border-l-0 border-gray-300 rounded-r-lg bg-gray-50 hover:bg-gray-100 transition-colors focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    <svg
                                        class="w-5 h-5 text-gray-600 transition-transform duration-200"
                                        :class="{ 'rotate-180': open }"
                                        fill="none"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                </button>
                            </div>

                            <div
                                x-show="open"
                                x-transition:enter="transition ease-out duration-200"
                                x-transition:enter-start="opacity-0 transform scale-95"
                                x-transition:enter-end="opacity-100 transform scale-100"
                                x-transition:leave="transition ease-in duration-150"
                                x-transition:leave-start="opacity-100 transform scale-100"
                                x-transition:leave-end="opacity-0 transform scale-95"
                                class="absolute z-50 w-full mt-1 bg-white border border-gray-300 rounded-lg shadow-lg max-h-60 overflow-y-auto">
                                @php
                                $playersToShow = !empty($searchPlayer) ? $filteredLinePlayers : $availableLinePlayers->take(50);
                                @endphp

                                @if(count($playersToShow) > 0)
                                @foreach($playersToShow as $player)
                                <button
                                    type="button"
                                    wire:click="addPlayerFromPlayer({{ $player->id }})"
                                    class="w-full text-left px-4 py-3 hover:bg-blue-50 transition-colors border-b border-gray-100 last:border-b-0 focus:bg-blue-50 focus:outline-none">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center space-x-3">
                                            <div class="w-8 h-8 rounded-full flex items-center justify-center text-white text-sm font-bold {{ $player->gender === 'feminino' ? 'bg-pink-500' : 'bg-blue-500' }}">
                                                <span>{{ $player->gender === 'feminino' ? '♀' : '♂' }}</span>
                                            </div>
                                            <div>
                                                <div class="font-medium text-gray-800">{{ $player->name }}</div>
                                                <div class="text-xs text-gray-500">{{ $player->skill_level }}⭐</div>
                                            </div>
                                        </div>
                                        <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                        </svg>
                                    </div>
                                </button>
                                @endforeach
                                @else
                                <div class="px-4 py-8 text-center text-gray-500">
                                    @if(!empty($searchPlayer))
                                    Nenhum jogador encontrado para "{{ $searchPlayer }}"
                                    @else
                                    Nenhum jogador disponível
                                    @endif
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Lista de jogadores selecionados -->
                    <div class="mb-4">
                        <div class="flex justify-between items-center mb-2">
                            <h3 class="font-medium text-gray-700">Jogadores Selecionados</h3>
                            <span class="text-sm {{ count($selectedPlayers) >= 12 && count($selectedPlayers) <= 18 ? 'text-green-600' : 'text-red-500' }}">
                                {{ count($selectedPlayers) }}/18
                            </span>
                        </div>

                        <div class="max-h-64 overflow-y-auto space-y-2">
                            @forelse($selectedPlayers as $player)
                            <div class="player-card bg-gray-50 rounded-lg p-2 flex items-center justify-between border hover:border-blue-300 transition-all">
                                <div class="flex items-center space-x-2">
                                    <div class="w-6 h-6 rounded-full flex items-center justify-center text-white text-xs font-bold {{ $player['gender'] === 'feminino' ? 'bg-pink-500' : 'bg-blue-500' }}">
                                        <span>{{ $player['gender'] === 'feminino' ? '♀' : '♂' }}</span>
                                    </div>
                                    <div>
                                        <div class="text-sm font-medium text-gray-800">{{ $player['name'] }}</div>
                                        <div class="text-xs text-gray-500">
                                            <span>{{ $player['is_setter'] ? 'Levantador' : $player['skill_level'] . '⭐' }}</span>
                                        </div>
                                    </div>
                                </div>
                                <button wire:click="removePlayer({{ $player['id'] }})"
                                    class="text-red-500 hover:text-red-700 p-1 rounded-full hover:bg-red-100 transition-colors">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                </button>
                            </div>

                            @empty
                            <div class="text-center py-8 text-gray-500">
                                <span class="text-4xl mb-2 block">🤷‍♂️</span>
                                Nenhum jogador selecionado
                            </div>
                            @endforelse
                        </div>
                    </div>

                    <!-- Botão de sortear -->
                    <button wire:click="generateTeams"
                        wire:loading.attr="disabled"
                        {{ !$this->canGenerateTeams() ? 'disabled' : '' }}
                        class="w-full py-3 px-4 rounded-lg font-semibold text-white transition-all duration-300 transform hover:scale-105 {{ $this->canGenerateTeams() ? 'bg-green-500 hover:bg-green-600 shadow-lg' : 'bg-gray-400 cursor-not-allowed' }}">
                        <span wire:loading.remove>🎲 Sortear Times</span>
                        <span wire:loading class="flex items-center justify-center">
                            <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            Carregando...
                        </span>
                    </button>

                    <!-- Status/validações -->
                    @if(count($selectedPlayers) > 0)
                    <div class="mt-4 text-sm">
                        <div class="space-y-1">
                            <div class="flex justify-between">
                                <span>Levantadores:</span>
                                <span class="{{ $this->getSettersCount() >= 3 ? 'text-green-600' : 'text-red-500' }}">
                                    {{ $this->getSettersCount() }}
                                </span>
                            </div>
                            <div class="flex justify-between">
                                <span>Mulheres:</span>
                                <span class="text-blue-600">{{ $this->getFemalesCount() }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span>5 Estrelas:</span>
                                <span class="text-yellow-600">{{ $this->getFiveStarsCount() }}</span>
                            </div>
                        </div>

                        @if(!$this->canGenerateTeams())
                        <div class="mt-2 p-2 bg-red-100 border border-red-300 rounded text-red-700 text-xs">
                            @if(count($selectedPlayers) < 12)
                                <div>⚠️ Mínimo 12 jogadores</div>
                        @endif
                        @if(count($selectedPlayers) > 18)
                        <div>⚠️ Máximo 18 jogadores</div>
                        @endif
                        @if($this->getSettersCount() < 3 && count($selectedPlayers)>= 12)
                            <div>⚠️ Mínimo 3 levantadores</div>
                            @endif
                    </div>
                    @endif
                </div>
                @endif
            </div>
        </div>

        <!-- Times Gerados -->
        <div class="lg:col-span-2">
            @if(empty($teams))
            <div class="text-center py-16">
                <div class="text-8xl mb-4">🏐</div>
                <h3 class="text-2xl font-semibold text-stone-50 mb-2">Times serão exibidos aqui</h3>
                <p class="text-stone-50">Selecione os jogadores e clique em "Sortear Times"</p>
            </div>
            @else
            <div class="space-y-6">
                <div class="flex justify-between items-center">
                    <h2 class="text-2xl font-semibold text-gray-800">🏆 Times Formados</h2>
                    <button wire:click="generateTeams"
                        class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                        🔄 Sortear Novamente
                    </button>
                </div>

                <div class="grid md:grid-cols-3 gap-6">
                    @foreach($teams as $index => $team)
                    <div class="team-card rounded-xl p-6 shadow-lg">
                        <div class="flex items-center justify-center mb-4">
                            <div class="w-16 h-16 rounded-full flex items-center justify-center text-white font-bold text-lg {{ $team['color'] }}">
                                <span>{{ $index + 1 }}</span>
                            </div>
                        </div>
                        <h3 class="text-xl font-bold text-center text-gray-800 mb-4">{{ $team['name'] }}</h3>

                        <div class="space-y-3">
                            @foreach($team['players'] as $player)
                            <div class="flex items-center justify-between p-3 bg-white rounded-lg shadow-sm">
                                <div class="font-medium text-gray-800">{{ $player['name'] }}</div>
                                @if($player['show_setter_badge'] ?? false)
                                <div class="bg-purple-600 text-white px-3 py-1 rounded-full text-sm font-bold">
                                    L
                                </div>
                                @endif
                            </div>
                            @endforeach
                        </div>

                        <div class="mt-4 text-xs text-gray-500 text-center">
                            <span>{{ count($team['players']) }}</span> jogadores
                        </div>
                    </div>
                    @endforeach
                </div>

                <div class="mt-8">
                    <div class="flex justify-between items-center mb-3">
                        <h3 class="text-lg font-semibold text-gray-800">📋 Texto para Compartilhar</h3>
                        <button onclick="copyToClipboard()"
                            class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg font-medium transition-colors flex items-center">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                            </svg>
                            Copiar Texto
                        </button>
                    </div>
                    <textarea id="teamsTextArea"
                        readonly
                        rows="15"
                        class="w-full p-4 border border-gray-300 rounded-lg bg-gray-50 font-mono text-sm resize-none focus:outline-none focus:ring-2 focus:ring-blue-500">{{ $teamsText }}</textarea>
                </div>
            </div>
            @endif

            <!-- Mensagem de erro -->
            @if($errorMessage)
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-4">
                <span>{{ $errorMessage }}</span>
            </div>
            @endif
        </div>
    </div>
</div>




<script>
    function copyToClipboard() {
        const textarea = document.getElementById('teamsTextArea');
        textarea.select();
        document.execCommand('copy');

        const button = event.currentTarget;
        const originalContent = button.innerHTML;
        button.innerHTML = `
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
                Copiado!
            `;
        button.classList.remove('bg-green-500', 'hover:bg-green-600');
        button.classList.add('bg-green-600');

        setTimeout(() => {
            button.innerHTML = originalContent;
            button.classList.remove('bg-green-600');
            button.classList.add('bg-green-500', 'hover:bg-green-600');
        }, 2000);
    }
</script>


<style>
    .player-card {
        transition: all 0.3s ease;
    }

    .player-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    }

    .team-card {
        background: linear-gradient(135deg, rgba(255, 255, 255, 0.9) 0%, rgba(255, 255, 255, 0.8) 100%);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }
</style>
</div>