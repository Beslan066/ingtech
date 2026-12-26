@extends('layouts.main')

@section('content')
<main class="max-w-4xl mx-auto px-5 sm:px-8 py-16 md:py-24">
    <div class="mb-14">
        <p class="mono text-[11px] uppercase tracking-widest text-stone-400 mb-3">пресс-центр и релизы</p>
        <h1 class="text-4xl sm:text-5xl font-extrabold tracking-tight text-stone-900 leading-[1.1]">
            Новости <span class="text-stone-400">ИНГТЕХ</span>
        </h1>
        <p class="mt-4 text-base text-stone-600">
            Запуски собственных продуктов, инженерные кейсы и новости компании.
        </p>
    </div>

    <div class="divide-y divide-stone-200 border-y border-stone-200">
        @foreach($news as $item)
            <article class="py-8 group">
                <div class="flex items-center gap-3 mono text-xs text-stone-400 mb-3">
                    <span>{{ $item['date'] }}</span>
                    <span>•</span>
                    <span class="uppercase">{{ $item['tag'] }}</span>
                </div>

                <h2 class="text-xl sm:text-2xl font-bold text-stone-900 leading-snug">
                    <a href="{{ route('news.show', $item['slug']) }}" class="group-hover:text-stone-600 transition-colors">
                        {{ $item['title'] }}
                    </a>
                </h2>

                <p class="mt-3 text-sm sm:text-base text-stone-600 leading-relaxed">
                    {{ $item['excerpt'] }}
                </p>

                <div class="mt-4">
                    <a href="{{ route('news.show', $item['slug']) }}" class="mono text-xs font-medium text-stone-900 link-underline">
                        читать полностью →
                    </a>
                </div>
            </article>
        @endforeach
    </div>
</main>
@endsection
