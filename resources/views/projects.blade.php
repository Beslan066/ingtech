@extends('layouts.app')

@section('content')
<main class="max-w-6xl mx-auto px-5 sm:px-8 py-16 md:py-24">
    <!-- Заголовок страницы -->
    <div class="max-w-3xl mb-16">
        <p class="mono text-[11px] uppercase tracking-widest text-stone-400 mb-3">портфолио и собственные продукты</p>
        <h1 class="text-4xl sm:text-5xl font-extrabold tracking-tight text-stone-900 leading-[1.1]">
            Проекты, которые мы <span class="text-stone-400">спроектировали и запустили</span>
        </h1>
        <p class="mt-5 text-base sm:text-lg text-stone-600 leading-relaxed">
            Создаём собственные SaaS-платформы и заказные цифровые продукты: от архитектуры баз данных и серверной инфраструктуры до интерфейсов и платежных шлюзов.
        </p>
    </div>

    <!-- Список проектов -->
    <div class="space-y-14">
        @foreach($projects as $index => $project)
            <article class="proj-row bg-white/70 border border-stone-200 rounded-2xl p-6 sm:p-10 transition-colors hover:border-stone-400">
                <div class="grid lg:grid-cols-12 gap-8 lg:gap-10 items-center">
                    
                    <!-- Скриншот проекта -->
                    <div class="lg:col-span-6">
                        <a href="{{ $project['url'] }}" target="_blank" rel="noopener" class="block overflow-hidden rounded-xl border border-stone-200 bg-stone-100 shadow-sm">
                            <img src="{{ $project['image'] }}"
                                 alt="{{ $project['title'] }} — разработка ООО «ИНГТЕХ»"
                                 class="proj-thumb w-full h-auto object-cover aspect-[16/10]">
                        </a>
                    </div>

                    <!-- Описание проекта -->
                    <div class="lg:col-span-6 space-y-5">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <span class="mono text-xs text-stone-400">0{{ $index + 1 }} / {{ $project['category'] }}</span>
                            <span class="mono text-xs px-2.5 py-0.5 rounded bg-stone-100 text-stone-600">{{ $project['year'] }}</span>
                        </div>

                        <div>
                            <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-stone-900">
                                {{ $project['title'] }}
                            </h2>
                            <a href="{{ $project['url'] }}" target="_blank" rel="noopener" class="mono text-xs text-stone-500 hover:text-stone-900 link-underline inline-block mt-1">
                                {{ $project['display_url'] }} ↗
                            </a>
                        </div>

                        <p class="text-sm sm:text-base text-stone-600 leading-relaxed">
                            {{ $project['summary'] }}
                        </p>

                        <!-- Ключевые возможности -->
                        <ul class="space-y-2 text-sm text-stone-700 border-t border-stone-200/80 pt-4">
                            @foreach($project['highlights'] as $item)
                                <li class="flex items-start gap-2.5">
                                    <span class="mono text-xs text-stone-400 mt-0.5">—</span>
                                    <span>{{ $item }}</span>
                                </li>
                            @endforeach
                        </ul>

                        <!-- Стек технологий -->
                        <div class="flex flex-wrap gap-1.5 pt-1">
                            @foreach($project['stack'] as $tech)
                                <span class="mono text-[11px] px-2.5 py-1 rounded-md bg-stone-100 text-stone-600 border border-stone-200/70">
                                    {{ $tech }}
                                </span>
                            @endforeach
                        </div>

                        <div class="pt-2">
                            <a href="{{ $project['url'] }}" target="_blank" rel="noopener"
                               class="inline-flex items-center gap-2 text-[13px] font-semibold px-5 py-2.5 bg-stone-900 text-stone-50 rounded-md hover:bg-stone-700 transition-colors">
                                <span>Перейти на сайт проекта</span>
                                <span class="arrow">→</span>
                            </a>
                        </div>
                    </div>
                </div>
            </article>
        @endforeach
    </div>

    <!-- Призыв к действию -->
    <div class="mt-20 border-t border-stone-200 pt-12 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-6">
        <div>
            <h3 class="text-xl font-bold text-stone-900">Нужен похожий сервис или разработка под ключ?</h3>
            <p class="text-sm text-stone-500 mt-1">Спроектируем архитектуру, напишем код и развернем на серверах в РФ.</p>
        </div>
        <a href="{{ route('home') }}#contact" class="px-5 py-3 bg-stone-900 text-stone-50 text-[13px] font-semibold rounded-md hover:bg-stone-700 transition-colors">
            Обсудить задачу
        </a>
    </div>
</main>
@endsection
