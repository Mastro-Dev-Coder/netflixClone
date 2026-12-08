<x-admin>
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-white">Modifica Pagina</h1>
                <p class="text-gray-400 mt-1">Modifica la pagina</p>
            </div>
            <a href="{{ route('admin.pages.index') }}"
                class="px-4 py-2 bg-gray-800 hover:bg-gray-700 text-white rounded-lg transition-colors flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
                Annulla
            </a>
        </div>
    </div>

    <form action="{{ route('admin.pages.update', $page->id) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')
        
        <div class="bg-gradient-to-br from-gray-900 via-gray-900 to-gray-800/50 rounded-2xl border border-gray-700/50 p-6">
            <h3 class="text-lg font-semibold text-white mb-4">Informazioni Pagina</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Titolo</label>
                    <input type="text" name="title" value="{{ old('title', $page->title) }}" required
                        class="w-full px-4 py-3 bg-black/40 border border-gray-600/50 rounded-xl text-white focus:outline-none focus:border-netflix-red">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Slug</label>
                    <input type="text" name="slug" value="{{ old('slug', $page->slug) }}"
                        class="w-full px-4 py-3 bg-black/40 border border-gray-600/50 rounded-xl text-white focus:outline-none focus:border-netflix-red">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Tipo Pagina</label>
                    <select name="type" required class="w-full px-4 py-3 bg-black/40 border border-gray-600/50 rounded-xl text-white focus:outline-none focus:border-netflix-red">
                        <option value="page" {{ $page->type == 'page' ? 'selected' : '' }} class="bg-gray-800">Pagina</option>
                        <option value="legal" {{ $page->type == 'legal' ? 'selected' : '' }} class="bg-gray-800">Legale</option>
                        <option value="about" {{ $page->type == 'about' ? 'selected' : '' }} class="bg-gray-800">Chi Siamo</option>
                        <option value="contact" {{ $page->type == 'contact' ? 'selected' : '' }} class="bg-gray-800">Contatti</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Ordine</label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', $page->sort_order) }}"
                        class="w-full px-4 py-3 bg-black/40 border border-gray-600/50 rounded-xl text-white focus:outline-none focus:border-netflix-red">
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-gray-900 via-gray-900 to-gray-800/50 rounded-2xl border border-gray-700/50 p-6">
            <h3 class="text-lg font-semibold text-white mb-4">Contenuto</h3>
            
            <textarea id="editor" name="content"
                class="w-full h-64 px-4 py-3 bg-black/40 border border-gray-600/50 rounded-xl text-white focus:outline-none focus:border-netflix-red">{{ old('content', $page->content) }}</textarea>
        </div>

        <div class="bg-gradient-to-br from-gray-900 via-gray-900 to-gray-800/50 rounded-2xl border border-gray-700/50 p-6">
            <h3 class="text-lg font-semibold text-white mb-4">SEO</h3>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Meta Title</label>
                    <input type="text" name="meta_title" value="{{ old('meta_title', $page->meta_title) }}"
                        class="w-full px-4 py-3 bg-black/40 border border-gray-600/50 rounded-xl text-white focus:outline-none focus:border-netflix-red">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-300 mb-2">Meta Description</label>
                    <textarea name="meta_description" rows="2"
                        class="w-full px-4 py-3 bg-black/40 border border-gray-600/50 rounded-xl text-white focus:outline-none focus:border-netflix-red">{{ old('meta_description', $page->meta_description) }}</textarea>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-gray-900 via-gray-900 to-gray-800/50 rounded-2xl border border-gray-700/50 p-6">
            <h3 class="text-lg font-semibold text-white mb-4">Impostazioni</h3>
            
            <div class="flex flex-col gap-4">
                <label class="flex items-center cursor-pointer">
                    <input type="checkbox" name="is_published" value="1" {{ $page->is_published ? 'checked' : '' }} class="sr-only peer">
                    <div class="relative w-11 h-6 bg-gray-700 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-netflix-red"></div>
                    <span class="ml-3 text-sm font-medium text-gray-300">Pubblicata</span>
                </label>
                <label class="flex items-center cursor-pointer">
                    <input type="checkbox" name="show_in_footer" value="1" {{ $page->show_in_footer ? 'checked' : '' }} class="sr-only peer">
                    <div class="relative w-11 h-6 bg-gray-700 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-0.5 after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-netflix-red"></div>
                    <span class="ml-3 text-sm font-medium text-gray-300">Mostra nel Footer</span>
                </label>
            </div>
        </div>

        <div class="flex items-center gap-4">
            <button type="submit"
                class="flex-1 py-4 bg-gradient-to-r from-netflix-red to-red-700 hover:from-netflix-red-hover hover:to-red-600 text-white font-bold rounded-xl transition-all shadow-lg shadow-netflix-red/20">
                Salva Modifiche
            </button>
        </div>
    </form>

    <script src="https://cdn.tiny.cloud/1/no-api-key/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
    <script>
        tinymce.init({
            selector: '#editor',
            height: 400,
            menubar: false,
            plugins: 'lists link image table code help wordcount',
            toolbar: 'undo redo | formatselect | bold italic backcolor | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | removeformat | help',
            content_style: 'body { font-family:Helvetica,Arial,sans-serif; font-size:14px; color: #fff; background-color: #1f1f1f; }',
            skin: 'oxide-dark',
            content_css: 'dark'
        });
    </script>
</x-admin>
