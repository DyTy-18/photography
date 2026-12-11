{{-- Blog en la portada: los tres relatos más nuevos y el enlace a /blog. Variables: $posts, $p; opcional $wrap. --}}
@php $wrap ??= 'mx-auto w-full max-w-[1280px] px-4 md:px-10'; @endphp
@if ($posts->isNotEmpty())
<section id="blog" data-nav="light" aria-labelledby="t-blog" class="bg-paper pb-24 text-ink md:pb-38">
    <div class="{{ $wrap }} border-t border-rule-light pt-24 md:pt-38">
        <div class="flex items-baseline justify-between gap-6">
            <x-section-label>Blog</x-section-label>
            <a href="{{ route('blog') }}" class="text-caption underline underline-offset-4 transition-opacity duration-200 ease-out hover:opacity-60">Ver todos los relatos</a>
        </div>
        <h2 id="t-blog" class="mt-10 max-w-[14ch] text-statement font-light" data-reveal>Relatos del camino.</h2>

        <ul class="mt-16 grid gap-x-8 gap-y-16 md:mt-24 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($posts as $post)
                <li data-reveal="{{ ($loop->index % 3) * .08 }}">
                    @include('partials.blog-card', ['post' => $post])
                </li>
            @endforeach
        </ul>
    </div>
</section>
@endif
