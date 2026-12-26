@extends('layouts.main')

@section('content')
<main class="max-w-3xl mx-auto px-5 sm:px-8 py-16 md:py-24">
    <!-- Хлебные крошки -->
    <nav class="mono text-xs text-stone-400 mb-8 flex items-center gap-2">
        <a href="{{ route('home') }}" class="hover:text-stone-900">главная</a>
        <span>/</span>
        <a href="{{ route('news.index') }}" class="hover:text-stone-900">новости</a>
        <span>/</span>
        <span class="text-stone-500 truncate max-w-[200px]">{{ $article['tag'] }}</span>
    </nav>

    <article>
        <div class="flex items-center gap-3 mono text-xs text-stone-400 mb-4">
            <time datetime="{{ $article['iso_date'] }}">{{ $article['date'] }}</time>
            <span>•</span>
            <span class="uppercase">{{ $article['tag'] }}</span>
        </div>

        <h1 class="text-2xl sm:text-4xl font-extrabold tracking-tight text-stone-900 leading-[1.15] mb-8">
            {{ $article['title'] }}
        </h1>

        <div class="space-y-5 text-base text-stone-700 leading-relaxed">
            @foreach($article['paragraphs'] as $p)
                @if(str_starts_with($p, '«'))
                    <blockquote class="my-7 p-6 bg-white/80 border-l-2 border-stone-900 text-stone-800 italic">
                        {{ $p }}
                    </blockquote>
                @else
                    <p>{{ $p }}</p>
                @endif
            @endforeach
        </div>

        <div class="mt-12 pt-8 border-t border-stone-200 flex flex-wrap items-center justify-between gap-4">
            <a href="{{ route('news.index') }}" class="mono text-xs text-stone-500 hover:text-stone-900">
                ← ко всем новостям
            </a>

            @if(!empty($article['project_url']))
                <a href="{{ $article['project_url'] }}" target="_blank" rel="noopener"
                   class="inline-flex items-center gap-2 text-[13px] font-semibold px-5 py-2.5 bg-stone-900 text-stone-50 rounded-md hover:bg-stone-700 transition-colors">
                    <span>Открыть платформу ЛентаИИ</span>
                    <span>↗</span>
                </a>
            @endif
        </div>
    </article>
</main>
@endsection
