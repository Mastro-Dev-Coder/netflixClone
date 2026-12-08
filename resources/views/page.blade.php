<x-layout>
    <div class="pt-24 pb-16 px-4 md:px-16">
        <!-- Page Header -->
        <div class="max-w-4xl mx-auto mb-12">
            <h1 class="text-3xl md:text-4xl font-bold text-white mb-4">{{ $page->title }}</h1>
        </div>

        <!-- Page Content -->
        <div class="max-w-4xl mx-auto">
            <article class="prose prose-invert max-w-none">
                {!! $page->content !!}
            </article>
        </div>
    </div>
</x-layout>
