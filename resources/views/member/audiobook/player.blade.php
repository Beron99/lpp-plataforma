@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto py-8" x-data="audioPlayer()">
    <!-- Player Card -->
    <div class="bg-white rounded-3xl shadow-xl overflow-hidden border border-slate-100">
        <div class="p-8 md:p-12 grid md:grid-cols-2 gap-12 items-center">
            <!-- Cover -->
            <div class="aspect-square rounded-2xl overflow-hidden shadow-2xl relative">
                <img src="{{ $audiobook->capa }}" alt="{{ $audiobook->titulo }}" class="w-full h-full object-cover" :class="{'animate-pulse': isPlaying}">
            </div>

            <!-- Controls -->
            <div class="space-y-8">
                <div class="text-center md:text-left">
                    <h1 class="font-display text-3xl font-bold text-dark-900 mb-2 leading-tight">{{ $audiobook->titulo }}</h1>
                    <p class="text-lg text-dark-500">{{ $audiobook->narrador }}</p>
                </div>

                <!-- Progress -->
                <div class="space-y-2">
                    <div class="h-2 bg-gray-100 rounded-full overflow-hidden cursor-pointer" @click="seek($event)">
                        <div class="h-full bg-primary-600 relative transition-all duration-100" :style="`width: ${progress}%`"></div>
                    </div>
                    <div class="flex justify-between text-xs font-medium text-gray-400">
                        <span x-text="formatTime(currentTime)">00:00</span>
                        <span x-text="formatTime(duration)">{{ $audiobook->duracao }}</span>
                    </div>
                </div>

                <!-- Buttons -->
                <div class="flex items-center justify-center md:justify-between gap-6">
                    <button @click="skip(-15)" class="text-gray-400 hover:text-dark-900 transition-colors">
                        <span class="material-icons-round text-3xl">replay_10</span>
                    </button>
                    
                    <button @click="togglePlay" class="w-20 h-20 rounded-full bg-primary-600 text-white shadow-xl shadow-primary-500/30 flex items-center justify-center hover:scale-105 transition-transform">
                        <span class="material-icons-round text-5xl ml-1" x-text="isPlaying ? 'pause' : 'play_arrow'">play_arrow</span>
                    </button>
                    
                    <button @click="skip(15)" class="text-gray-400 hover:text-dark-900 transition-colors">
                        <span class="material-icons-round text-3xl">forward_10</span>
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Playlist / Chapters -->
        <div class="border-t border-slate-100 bg-slate-50 p-6 md:p-8 max-h-96 overflow-y-auto">
            <h3 class="font-bold text-dark-900 mb-4 px-2">Capítulos</h3>
            <div class="space-y-1">
                @foreach($audiobook->capitulos as $index => $capitulo)
                <button 
                    @click="playChapter({{ $index }})" 
                    class="w-full flex items-center justify-between p-3 rounded-xl hover:bg-white hover:shadow-sm transition-all group text-left"
                    :class="{'bg-white shadow-sm ring-1 ring-primary-500/20': currentChapter === {{ $index }}}"
                >
                    <div class="flex items-center gap-4">
                        <span class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold transition-colors"
                             :class="currentChapter === {{ $index }} ? 'bg-primary-100 text-primary-600' : 'bg-gray-200 text-gray-500'">
                             {{ $capitulo->numero }}
                        </span>
                        <div class="block">
                            <span class="block font-medium text-dark-700" :class="{'text-primary-700': currentChapter === {{ $index }}}">{{ $capitulo->titulo }}</span>
                        </div>
                    </div>
                    <span class="text-xs font-medium text-gray-400">{{ $capitulo->duracao }}</span>
                </button>
                @endforeach
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function audioPlayer() {
        return {
            isPlaying: false,
            audio: null,
            duration: {{ $audiobook->duracao_segundos }},
            currentTime: 0,
            progress: 0,
            currentChapter: 0,
            // Mock sources (In production use real asset URLs)
            sources: [
                @foreach($audiobook->capitulos as $cap)
                "https://www.soundhelix.com/examples/mp3/SoundHelix-Song-1.mp3", 
                @endforeach
            ],

            init() {
                this.audio = new Audio(this.sources[0]);
                
                this.audio.addEventListener('timeupdate', () => {
                   this.currentTime = this.audio.currentTime;
                   this.progress = (this.audio.currentTime / this.audio.duration) * 100;
                });
                
                this.audio.addEventListener('loadedmetadata', () => {
                    this.duration = this.audio.duration;
                });
                
                this.audio.addEventListener('ended', () => {
                    this.isPlaying = false;
                    if(this.currentChapter < this.sources.length - 1) {
                        this.playChapter(this.currentChapter + 1);
                    }
                });
            },

            togglePlay() {
                if (this.isPlaying) {
                    this.audio.pause();
                } else {
                    this.audio.play();
                }
                this.isPlaying = !this.isPlaying;
            },
            
            playChapter(index) {
                this.currentChapter = index;
                this.audio.src = this.sources[index];
                this.audio.load();
                this.audio.play();
                this.isPlaying = true;
            },

            skip(seconds) {
                this.audio.currentTime += seconds;
            },
            
            seek(event) {
                const rect = event.target.getBoundingClientRect();
                const x = event.clientX - rect.left;
                const width = rect.width;
                const percentage = x / width;
                this.audio.currentTime = percentage * this.audio.duration;
            },

            formatTime(seconds) {
                const date = new Date(seconds * 1000);
                const hh = date.getUTCHours();
                const mm = date.getUTCMinutes();
                const ss = date.getUTCSeconds().toString().padStart(2, '0');
                if (hh) {
                    return `${hh}:${mm.toString().padStart(2, '0')}:${ss}`;
                }
                return `${mm}:${ss}`;
            }
        }
    }
</script>
@endpush
@endsection
