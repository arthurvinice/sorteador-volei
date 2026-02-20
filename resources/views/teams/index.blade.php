<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kalangus Vôlei</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Select2 -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <style>
        .select2-container--default .select2-selection--single {
            height: 38px;
            border: 1px solid #d1d5db;
            border-radius: 0.375rem;
        }
        
        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 48px;
            padding-left: 12px;
        }
        
        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 48px;
        }

        .player-card {
            transition: all 0.3s ease;
        }
        
        .player-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }
        
        .team-card {
            background: linear-gradient(135deg, rgba(255,255,255,0.9) 0%, rgba(255,255,255,0.8) 100%);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.2);
        }
    </style>
</head>
<body class="bg-gradient-to-br from-emerald-900 to-green-500 min-h-screen">
        <div class="container mx-auto px-4 py-8" x-data="teamSorter()">
        <!-- Header -->
        <div class="text-center mb-8">
            <div class="flex items-center justify-center mb-4">
                <div class="relative">
                    <img src="/images/kalangus.png" alt="Logo Kalangus Vôlei" 
                        class="w-20 h-20 object-contain rounded-full shadow-lg border-4 border-white bg-white p-1 mr-4">
                </div>
                <h1 class="text-4xl font-bold text-gray-800">
                    Sorteador Kalangus Vôlei
                </h1>
            </div>
            <p class="text-gray-800">Selecione os jogadores e divirta-se.</p>
        </div>

        <div class="grid lg:grid-cols-3 gap-8">
            <!-- Seleção de Jogadores -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h2 class="text-xl font-semibold text-gray-800 mb-4 flex items-center">
                        <span class="mr-2">👥</span> Selecionar Jogadores
                    </h2>
                    
                    <!-- Select2 para adicionar jogadores -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Adicionar Jogador
                        </label>
                        <select id="playerSelect" class="w-full">
                            <option value="">Escolha um jogador...</option>
                            @foreach($players as $player)
                                <option value="{{ $player->id }}" 
                                        data-name="{{ $player->name }}"
                                        data-gender="{{ $player->gender }}"
                                        data-level="{{ $player->skill_level }}"
                                        data-setter="{{ $player->is_setter ? '1' : '0' }}">
                                    {{ $player->name }} - 
                                    {{ $player->gender === 'feminino' ? '♀' : '♂' }} - 
                                    {{ $player->is_setter ? 'Levantador' : $player->skill_level . '⭐' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Lista de jogadores selecionados -->
                    <div class="mb-4">
                        <div class="flex justify-between items-center mb-2">
                            <h3 class="font-medium text-gray-700">Jogadores Selecionados</h3>
                            <span class="text-sm text-gray-500" 
                                  x-text="`${selectedPlayers.length}/18`"
                                  :class="selectedPlayers.length >= 12 && selectedPlayers.length <= 18 ? 'text-green-600' : 'text-red-500'">
                            </span>
                        </div>
                        
                        <div class="max-h-96 overflow-y-auto space-y-2">
                            <template x-for="player in selectedPlayers" :key="player.id">
                                <div class="player-card bg-gray-50 rounded-lg p-3 flex items-center justify-between border hover:border-blue-300">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-8 h-8 rounded-full flex items-center justify-center text-white text-sm font-bold"
                                             :class="player.gender === 'feminino' ? 'bg-pink-500' : 'bg-blue-500'">
                                            <span x-text="player.gender === 'feminino' ? '♀' : '♂'"></span>
                                        </div>
                                        <div>
                                            <div class="font-medium text-gray-800" x-text="player.name"></div>
                                            <div class="text-sm text-gray-500">
                                                <span x-text="player.is_setter ? 'Levantador' : player.skill_level + '⭐'"></span>
                                            </div>
                                        </div>
                                    </div>
                                    <button @click="removePlayer(player.id)" 
                                            class="text-red-500 hover:text-red-700 p-1 rounded-full hover:bg-red-100 transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                    </button>
                                </div>
                            </template>
                            
                            <div x-show="selectedPlayers.length === 0" class="text-center py-8 text-gray-500">
                                <span class="text-4xl mb-2 block">🤷‍♂️</span>
                                Nenhum jogador selecionado
                            </div>
                        </div>
                    </div>

                    <!-- Botão de sortear -->
                    <button @click="generateTeams()" 
                            :disabled="!canGenerateTeams()"
                            class="w-full py-3 px-4 rounded-lg font-semibold text-white transition-all duration-300 transform hover:scale-105"
                            :class="canGenerateTeams() ? 'bg-green-500 hover:bg-green-600 shadow-lg' : 'bg-gray-400 cursor-not-allowed'">
                        <span x-show="!loading">🎲 Sortear Times</span>
                        <span x-show="loading" class="flex items-center justify-center">
                            <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            Sorteando...
                        </span>
                    </button>

                    <!-- Status/validações -->
                    <div x-show="selectedPlayers.length > 0" class="mt-4 text-sm">
                        <div class="space-y-1">
                            <div class="flex justify-between">
                                <span>Levantadores:</span>
                                <span x-text="getSettersCount()" 
                                      :class="getSettersCount() >= 3 ? 'text-green-600' : 'text-red-500'"></span>
                            </div>
                            <div class="flex justify-between">
                                <span>Mulheres:</span>
                                <span x-text="getFemalesCount()" class="text-blue-600"></span>
                            </div>
                            <div class="flex justify-between">
                                <span>5 Estrelas:</span>
                                <span x-text="getFiveStarsCount()" class="text-yellow-600"></span>
                            </div>
                        </div>
                        
                        <div x-show="!canGenerateTeams() && selectedPlayers.length > 0" class="mt-2 p-2 bg-red-100 border border-red-300 rounded text-red-700 text-xs">
                            <div x-show="selectedPlayers.length < 12">⚠️ Mínimo 12 jogadores</div>
                            <div x-show="selectedPlayers.length > 18">⚠️ Máximo 18 jogadores</div>
                            <div x-show="getSettersCount() < 3 && selectedPlayers.length >= 12">⚠️ Mínimo 3 levantadores</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Times Gerados -->
            <div class="lg:col-span-2">
                <div x-show="teams.length === 0 && !loading" class="text-center py-16">
                    <div class="text-8xl mb-4">🏐</div>
                    <h3 class="text-2xl font-semibold text-gray-800 mb-2">Times serão exibidos aqui</h3>
                    <p class="text-gray-800">Selecione os jogadores e clique em "Sortear Times"</p>
                </div>

                <div x-show="teams.length > 0" class="space-y-6">
                    <div class="flex justify-between items-center">
                        <h2 class="text-2xl font-semibold text-gray-800">🏆 Times Formados</h2>
                        <button @click="generateTeams()" 
                                class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg font-medium transition-colors">
                            🔄 Sortear Novamente
                        </button>
                    </div>

                    <div class="grid md:grid-cols-3 gap-6">
                        <template x-for="(team, index) in teams" :key="index">
                            <div class="team-card rounded-xl p-6 shadow-lg">
                                <div class="flex items-center justify-center mb-4">
                                    <div class="w-16 h-16 rounded-full flex items-center justify-center text-white font-bold text-lg"
                                         :class="team.color">
                                        <span x-text="index + 1"></span>
                                    </div>
                                </div>
                                <h3 class="text-xl font-bold text-center text-gray-800 mb-4" x-text="team.name"></h3>
                                
                                <div class="space-y-3">
                                    <template x-for="player in team.players" :key="player.id">
                                        <div class="flex items-center justify-between p-3 bg-white rounded-lg shadow-sm">
                                            <div class="font-medium text-gray-800" x-text="player.name"></div>
                                            <div x-show="player.show_setter_badge" 
                                                 class="bg-purple-600 text-white px-3 py-1 rounded-full text-sm font-bold">
                                                L
                                            </div>
                                        </div>
                                    </template>
                                </div>
                                
                                <div class="mt-4 text-xs text-gray-500 text-center">
                                    <span x-text="team.players.length"></span> jogadores
                                </div>
                            </div>
                        </template>
                    </div>

                    <div class="mt-8">
                        <div class="flex justify-between items-center mb-3">
                            <h3 class="text-lg font-semibold text-gray-800">📋 Texto para Compartilhar</h3>
                            <button @click="copyTeamsText()" 
                                    class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg font-medium transition-colors flex items-center">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                                </svg>
                                Copiar Texto
                            </button>
                        </div>
                        <textarea id="teamsTextArea" 
                                x-model="teamsText"
                                readonly
                                rows="15"
                                class="w-full p-4 border border-gray-300 rounded-lg bg-gray-50 font-mono text-sm resize-none focus:outline-none focus:ring-2 focus:ring-blue-500"
                                placeholder="Os times aparecerão aqui após o sorteio..."></textarea>
                    </div>

                </div>

                <!-- Mensagem de erro -->
                <div x-show="errorMessage" class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-4">
                    <span x-text="errorMessage"></span>
                </div>
            </div>
        </div>
    </div>

    <script>
        function teamSorter() {
            return {
                selectedPlayers: [],
                teams: [],
                loading: false,
                errorMessage: '',
                players: @json($players),
                teamsText: '',

                init() {
                    this.initSelect2();
                },

                initSelect2() {
                    $('#playerSelect').select2({
                        placeholder: 'Pesquisar jogador...',
                        allowClear: true
                    }).on('change', (e) => {
                        const playerId = e.target.value;
                        if (playerId && !this.isPlayerSelected(parseInt(playerId))) {
                            this.addPlayer(parseInt(playerId));
                            // Limpar o campo após adicionar o jogador
                            setTimeout(() => {
                                $('#playerSelect').val('').trigger('change');
                            }, 100);
                        }
                    });
                },

                updateSelect2Options() {
                    const select = $('#playerSelect');
                    
                    // Remover todas as opções exceto a primeira (placeholder)
                    select.find('option:not(:first)').remove();
                    
                    // Adicionar apenas jogadores não selecionados
                    this.players.forEach(player => {
                        if (!this.isPlayerSelected(player.id)) {
                            const genderIcon = player.gender === 'feminino' ? '♀' : '♂';
                            const skillInfo = player.is_setter ? 'Levantador' : player.skill_level + '⭐';
                            
                            select.append(new Option(
                                `${player.name} - ${genderIcon} - ${skillInfo}`,
                                player.id
                            ));
                        }
                    });
                    
                    // Atualizar o Select2 para refletir as mudanças
                    select.trigger('change');
                },

                addPlayer(playerId) {
                    if (this.selectedPlayers.length >= 18) {
                        alert('Máximo de 18 jogadores permitido');
                        return;
                    }
                    
                    const player = this.players.find(p => p.id === playerId);
                    if (player && !this.isPlayerSelected(playerId)) {
                        this.selectedPlayers.push(player);
                        // Atualizar as opções do Select2 após adicionar o jogador
                        this.updateSelect2Options();
                    }
                },

                removePlayer(playerId) {
                    this.selectedPlayers = this.selectedPlayers.filter(p => p.id !== playerId);
                    // Atualizar as opções do Select2 após remover o jogador
                    this.updateSelect2Options();
                },

                isPlayerSelected(playerId) {
                    return this.selectedPlayers.some(p => p.id === playerId);
                },

                canGenerateTeams() {
                    return this.selectedPlayers.length >= 12 && 
                           this.selectedPlayers.length <= 18 && 
                           this.getSettersCount() >= 3;
                },

                getSettersCount() {
                    return this.selectedPlayers.filter(p => p.is_setter).length;
                },

                getFemalesCount() {
                    return this.selectedPlayers.filter(p => p.gender === 'feminino').length;
                },

                getFiveStarsCount() {
                    return this.selectedPlayers.filter(p => p.skill_level === 5 && !p.is_setter).length;
                },

                generateTeamsText() {
                    if (this.teams.length === 0) {
                        this.teamsText = '';
                        return;
                    }

                    let text = '🏐 TIMES SORTEADOS 🏐\n\n';
                    
                    this.teams.forEach((team, index) => {
                        text += `=== ${team.name.toUpperCase()} ===\n`;
                        
                        team.players.forEach(player => {
                            const badge = player.show_setter_badge ? ' (L)' : '';
                            text += `• ${player.name}${badge}\n`;
                        });
                        
                        // text += `\nTotal: ${team.players.length} jogadores\n`;
                        if (index < this.teams.length - 1) text += '\n';
                    });

                    // text += '\n📊 RESUMO:\n';
                    // text += `• Total de jogadores: ${this.selectedPlayers.length}\n`;
                    // text += `• Levantadores: ${this.getSettersCount()}\n`;
                    // text += `• Mulheres: ${this.getFemalesCount()}\n`;
                    // text += `• 5 Estrelas: ${this.getFiveStarsCount()}\n`;

                    this.teamsText = text;
                },

                async copyTeamsText() {
                    try {
                        await navigator.clipboard.writeText(this.teamsText);
                        
                        // Feedback visual
                        const button = document.querySelector('button[onclick*="copyTeamsText"]');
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
                        
                    } catch (err) {
                        // Fallback: selecionar o texto
                        const textarea = document.getElementById('teamsTextArea');
                        textarea.select();
                        document.execCommand('copy');
                        alert('Times copiados para área de transferência!');
                    }
                },

                async generateTeams() {
                    if (!this.canGenerateTeams()) return;

                    this.loading = true;
                    this.errorMessage = '';
                    
                    try {
                        const response = await fetch('/generate-teams', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                            },
                            body: JSON.stringify({
                                players: this.selectedPlayers.map(p => p.id)
                            })
                        });

                        const data = await response.json();
                        
                        if (response.ok) {
                            this.teams = data.teams;
                            // Gerar texto dos times após receber os dados
                            this.$nextTick(() => {
                                this.generateTeamsText();
                            });
                        } else {
                            this.errorMessage = data.error;
                        }
                    } catch (error) {
                        this.errorMessage = 'Erro ao gerar times. Tente novamente.';
                        console.error('Erro:', error);
                    } finally {
                        this.loading = false;
                    }
                }
            }
        }
    </script>
</body>
</html>