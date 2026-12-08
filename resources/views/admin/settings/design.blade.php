<x-admin>
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-white">Impostazioni Design</h1>
        <p class="text-gray-400 mt-1">Personalizza colors e logo del sito</p>
    </div>

    <form action="{{ route('admin.settings.updateDesign') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        <!-- Colors -->
        <div class="bg-gradient-to-br from-gray-900 via-gray-900 to-gray-800/50 rounded-2xl border border-gray-700/50 p-6">
            <h3 class="text-lg font-semibold text-white mb-4 flex items-center">
                <svg class="w-5 h-5 mr-2 text-netflix-red" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"></path>
                </svg>
                Colori del Sito
            </h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Colore Primario</label>
                    <div class="flex gap-3">
                        <input type="color" name="primary_color" value="{{ $settings['primary_color'] ?? '#E50914' }}"
                            class="h-12 w-12 rounded-lg cursor-pointer bg-transparent border-0">
                        <input type="text" name="primary_color_text" value="{{ $settings['primary_color'] ?? '#E50914' }}"
                            class="flex-1 px-4 py-3 bg-black/40 border border-gray-600/50 rounded-xl text-white focus:outline-none focus:border-netflix-red"
                            placeholder="#E50914">
                    </div>
                    <p class="text-xs text-gray-500 mt-1">Colore principale del sito (default: Netflix Red #E50914)</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Colore Secondario</label>
                    <div class="flex gap-3">
                        <input type="color" name="secondary_color" value="{{ $settings['secondary_color'] ?? '#141414' }}"
                            class="h-12 w-12 rounded-lg cursor-pointer bg-transparent border-0">
                        <input type="text" name="secondary_color_text" value="{{ $settings['secondary_color'] ?? '#141414' }}"
                            class="flex-1 px-4 py-3 bg-black/40 border border-gray-600/50 rounded-xl text-white focus:outline-none focus:border-netflix-red"
                            placeholder="#141414">
                    </div>
                    <p class="text-xs text-gray-500 mt-1">Colore di sfondo (default: Netflix Black #141414)</p>
                </div>
            </div>

            <!-- Preview -->
            <div class="mt-6 p-4 rounded-xl" style="background-color: {{ $settings['secondary_color'] ?? '#141414' }}">
                <h4 class="text-sm font-medium text-gray-400 mb-3">Anteprima</h4>
                <div class="flex items-center gap-4">
                    <button type="button" class="px-4 py-2 rounded text-white font-bold"
                        style="background-color: {{ $settings['primary_color'] ?? '#E50914' }}">
                        Bottone Primario
                    </button>
                    <span class="text-white">Testo normale</span>
                    <span class="text-gray-400">Testo secondario</span>
                </div>
            </div>
        </div>

        <!-- Logo -->
        <div class="bg-gradient-to-br from-gray-900 via-gray-900 to-gray-800/50 rounded-2xl border border-gray-700/50 p-6">
            <h3 class="text-lg font-semibold text-white mb-4 flex items-center">
                <svg class="w-5 h-5 mr-2 text-netflix-red" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
                Logo e Favicon
            </h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Logo Upload -->
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Carica Logo</label>
                    
                    <!-- Current Logo -->
                    @if(!empty($settings['logo_url']))
                    <div class="mb-3 p-4 bg-black/30 rounded-xl border border-gray-700/50">
                        <p class="text-xs text-gray-500 mb-2">Logo attuale:</p>
                        <div class="flex items-center justify-center h-20">
                            <img src="{{ $settings['logo_url'] }}" alt="Logo" class="max-h-16 object-contain" onerror="this.style.display='none'">
                        </div>
                    </div>
                    @endif
                    
                    <!-- Upload Area -->
                    <div class="relative">
                        <input type="file" name="logo" id="logo" accept="image/*" 
                            class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10"
                            onchange="previewImage(this, 'logo-preview')">
                        <div id="logo-preview-area"
                            class="border-2 border-dashed border-gray-600 hover:border-netflix-red rounded-xl p-6 text-center transition-colors">
                            <svg class="w-10 h-10 mx-auto text-gray-500 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                            </svg>
                            <p class="text-sm text-gray-400">Clicca per caricare il logo</p>
                            <p class="text-xs text-gray-600 mt-1">PNG, JPG, SVG, WebP (max 2MB)</p>
                        </div>
                    </div>
                    <p class="text-xs text-gray-500 mt-2">Consigliato: 200x60px</p>
                </div>

                <!-- Favicon Upload -->
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Carica Favicon</label>
                    
                    <!-- Current Favicon -->
                    @if(!empty($settings['favicon_url']))
                    <div class="mb-3 p-4 bg-black/30 rounded-xl border border-gray-700/50">
                        <p class="text-xs text-gray-500 mb-2">Favicon attuale:</p>
                        <div class="flex items-center justify-center h-16">
                            <img src="{{ $settings['favicon_url'] }}" alt="Favicon" class="w-8 h-8" onerror="this.style.display='none'">
                        </div>
                    </div>
                    @endif
                    
                    <!-- Upload Area -->
                    <div class="relative">
                        <input type="file" name="favicon" id="favicon" accept="image/*" 
                            class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10"
                            onchange="previewImage(this, 'favicon-preview')">
                        <div id="favicon-preview-area"
                            class="border-2 border-dashed border-gray-600 hover:border-netflix-red rounded-xl p-6 text-center transition-colors">
                            <svg class="w-10 h-10 mx-auto text-gray-500 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                            </svg>
                            <p class="text-sm text-gray-400">Clicca per caricare la favicon</p>
                            <p class="text-xs text-gray-600 mt-1">PNG, JPG, ICO, SVG (max 1MB)</p>
                        </div>
                    </div>
                    <p class="text-xs text-gray-500 mt-2">Consigliato: 32x32px</p>
                </div>
            </div>
        </div>

        <button type="submit"
            class="w-full py-4 rounded-xl bg-netflix-red hover:bg-netflix-red-hover text-white font-bold transition-colors shadow-lg shadow-netflix-red/20">
            Salva Impostazioni Design
        </button>
    </form>

    <script>
        // Color sync
        document.querySelector('input[type="color"][name="primary_color"]').addEventListener('input', function(e) {
            document.querySelector('input[name="primary_color_text"]').value = e.target.value;
        });
        document.querySelector('input[name="primary_color_text"]').addEventListener('input', function(e) {
            if(e.target.value.match(/^#[0-9A-F]{6}$/i)) {
                document.querySelector('input[type="color"][name="primary_color"]').value = e.target.value;
            }
        });
        
        document.querySelector('input[type="color"][name="secondary_color"]').addEventListener('input', function(e) {
            document.querySelector('input[name="secondary_color_text"]').value = e.target.value;
        });
        document.querySelector('input[name="secondary_color_text"]').addEventListener('input', function(e) {
            if(e.target.value.match(/^#[0-9A-F]{6}$/i)) {
                document.querySelector('input[type="color"][name="secondary_color"]').value = e.target.value;
            }
        });

        // File upload preview
        function previewImage(input, previewId) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const area = document.getElementById(previewId + '-area');
                    area.innerHTML = `
                        <img src="${e.target.result}" class="max-h-20 mx-auto object-contain" alt="Preview">
                        <p class="text-xs text-green-500 mt-2">Clicca per cambiare</p>
                    `;
                    area.classList.add('border-green-500');
                };
                reader.readAsDataURL(input.files[0]);
            }
        }

        // Add hover effect to file inputs
        document.querySelectorAll('input[type="file"]').forEach(input => {
            input.addEventListener('mouseenter', function() {
                this.parentElement.querySelector('.border-gray-600').classList.add('border-netflix-red');
            });
            input.addEventListener('mouseleave', function() {
                this.parentElement.querySelector('.border-gray-600').classList.remove('border-netflix-red');
            });
        });
    </script>
</x-admin>
