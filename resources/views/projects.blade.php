<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Проекты — ИНГТЕХ</title>
<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
<style>
  body { font-family: 'Manrope', sans-serif; }
  .mono { font-family: 'JetBrains Mono', monospace; }
  .noise {
    background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='3'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='0.035'/%3E%3C/svg%3E");
  }
  .link-underline { position: relative; }
  .link-underline::after {
    content: ''; position: absolute; left: 0; bottom: -2px;
    width: 0; height: 1px; background: currentColor;
    transition: width .25s ease;
  }
  .link-underline:hover::after { width: 100%; }
  .proj-row:hover .arrow { transform: translateX(4px); }
  .arrow { transition: transform .2s ease; }
  .filter-btn.active { background: #1c1917; color: #fafaf9; }
</style>
</head>
<body class="bg-[#f7f6f3] text-stone-900 antialiased noise">

<!-- Header (тот же) -->
<header class="border-b border-stone-200/80 bg-[#f7f6f3]/85 backdrop-blur sticky top-0 z-50">
  <div class="max-w-6xl mx-auto px-5 sm:px-8">
    <div class="flex items-center justify-between h-16">
      <a href="index.html" class="flex items-baseline gap-1">
        <span class="text-xl font-extrabold tracking-tight">ИНГТЕХ</span>
        <span class="mono text-[10px] text-stone-400 mt-1">™</span>
      </a>
      <nav class="hidden md:flex items-center gap-7 text-[13px] font-medium text-stone-600">
        <a href="index.html#services" class="link-underline hover:text-stone-900">услуги</a>
        <a href="index.html#about" class="link-underline hover:text-stone-900">подход</a>
        <a href="projects.html" class="text-stone-900">проекты</a>
        <a href="index.html#process" class="link-underline hover:text-stone-900">как работаем</a>
        <a href="index.html#contact" class="link-underline hover:text-stone-900">контакты</a>
      </nav>
      <div class="flex items-center gap-4">
        <a href="tel:+74951234567" class="hidden sm:block mono text-xs text-stone-500 hover:text-stone-900">+7 495 123-45-67</a>
        <a href="index.html#contact" class="text-[13px] font-semibold px-4 py-2 bg-stone-900 text-stone-50 rounded-md hover:bg-stone-700 transition-colors">Написать</a>
        <button id="mbtn" class="md:hidden p-1.5">
          <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
        </button>
      </div>
    </div>
  </div>
  <div id="mmenu" class="hidden md:hidden border-t border-stone-200 px-5 py-4 space-y-3 text-sm font-medium">
    <a href="index.html#services" class="block hover:text-stone-500">услуги</a>
    <a href="index.html#about" class="block hover:text-stone-500">подход</a>
    <a href="projects.html" class="block text-stone-900">проекты</a>
    <a href="index.html#process" class="block hover:text-stone-500">как работаем</a>
    <a href="index.html#contact" class="block hover:text-stone-500">контакты</a>
  </div>
</header>

<!-- Заголовок страницы -->
<section class="border-b border-stone-200">
  <div class="max-w-6xl mx-auto px-5 sm:px-8 pt-14 pb-12 sm:pt-20 sm:pb-16">
    <p class="mono text-[11px] uppercase tracking-[0.18em] text-stone-400 mb-5">портфолио · 2023–2025</p>
    <div class="grid lg:grid-cols-12 gap-8 items-end">
      <div class="lg:col-span-8">
        <h1 class="text-[34px] leading-[1.1] sm:text-[48px] sm:leading-[1.05] font-extrabold tracking-tight">
          Проекты, которые<br>можно потрогать
        </h1>
      </div>
      <div class="lg:col-span-4">
        <p class="text-sm text-stone-500 leading-relaxed">
          Не все проекты публикуем — часть под NDA. Те, что ниже, — с разрешения клиентов. Если нужен референс по конкретной отрасли, спросите, покажем.
        </p>
      </div>
    </div>
  </div>
</section>

<!-- Фильтры + список -->
<section class="py-12 sm:py-16">
  <div class="max-w-6xl mx-auto px-5 sm:px-8">

    <!-- Фильтры -->
    <div class="flex flex-wrap gap-2 mb-10 sm:mb-14" id="filters">
      <button class="filter-btn active mono text-[11px] uppercase tracking-wider px-3.5 py-1.5 rounded-full border border-stone-300 hover:border-stone-900 transition-colors" data-filter="all">все</button>
      <button class="filter-btn mono text-[11px] uppercase tracking-wider px-3.5 py-1.5 rounded-full border border-stone-300 hover:border-stone-900 transition-colors" data-filter="web">сайты</button>
      <button class="filter-btn mono text-[11px] uppercase tracking-wider px-3.5 py-1.5 rounded-full border border-stone-300 hover:border-stone-900 transition-colors" data-filter="mobile">мобильные</button>
      <button class="filter-btn mono text-[11px] uppercase tracking-wider px-3.5 py-1.5 rounded-full border border-stone-300 hover:border-stone-900 transition-colors" data-filter="devops">инфраструктура</button>
      <button class="filter-btn mono text-[11px] uppercase tracking-wider px-3.5 py-1.5 rounded-full border border-stone-300 hover:border-stone-900 transition-colors" data-filter="consulting">консалтинг</button>
    </div>

   <div id="projects-list" class="divide-y divide-stone-200 border-y border-stone-200">

  <!-- 01 — с превью -->
  <a href="#" data-cat="web" class="proj-row group flex flex-col sm:flex-row sm:items-center gap-4 sm:gap-6 py-6 hover:bg-stone-100/60 transition-colors px-2 -mx-2">
    <span class="mono text-[11px] text-stone-400 w-6 shrink-0 hidden sm:block pt-1">01</span>
    <img src="https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?w=400&q=80&auto=format&fit=crop"
         alt="Интернет-магазин ТехноМир"
         class="proj-thumb w-full sm:w-40 h-44 sm:h-24 object-cover rounded shrink-0"
         loading="lazy">
    <div class="flex-1 min-w-0">
      <div class="flex flex-wrap items-center gap-2 mb-1.5">
        <h3 class="text-lg sm:text-xl font-bold tracking-tight group-hover:text-stone-600 transition-colors">Интернет-магазин для «ТехноМир»</h3>
        <span class="mono text-[10px] uppercase tracking-wider text-stone-400 border border-stone-300 rounded px-1.5 py-0.5">e-commerce</span>
      </div>
      <p class="text-sm text-stone-500 leading-relaxed max-w-2xl">Каталог на 12 000 SKU, интеграция с 1С, оплата и логистика. Перевели с готового решения на собственный стек — сайт стал грузиться в 3 раза быстрее.</p>
      <div class="flex flex-wrap gap-x-5 gap-y-1 mt-3 mono text-[11px] text-stone-400">
        <span>Next.js</span><span>PostgreSQL</span><span>1С</span><span>2024</span>
      </div>
    </div>
    <svg class="arrow w-4 h-4 text-stone-400 shrink-0 hidden sm:block" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M5 12h14m-5-5 5 5-5 5"/></svg>
  </a>

  <!-- 02 -->
  <a href="#" data-cat="mobile" class="proj-row group flex flex-col sm:flex-row sm:items-center gap-4 sm:gap-6 py-6 hover:bg-stone-100/60 transition-colors px-2 -mx-2">
    <span class="mono text-[11px] text-stone-400 w-6 shrink-0 hidden sm:block pt-1">02</span>
    <img src="https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?w=400&q=80&auto=format&fit=crop"
         alt="Приложение Бодрый день"
         class="proj-thumb w-full sm:w-40 h-44 sm:h-24 object-cover rounded shrink-0"
         loading="lazy">
    <div class="flex-1 min-w-0">
      <div class="flex flex-wrap items-center gap-2 mb-1.5">
        <h3 class="text-lg sm:text-xl font-bold tracking-tight group-hover:text-stone-600 transition-colors">Приложение для сети кофеен «Бодрый день»</h3>
        <span class="mono text-[10px] uppercase tracking-wider text-stone-400 border border-stone-300 rounded px-1.5 py-0.5">mobile</span>
      </div>
      <p class="text-sm text-stone-500 leading-relaxed max-w-2xl">iOS и Android на Flutter. Программа лояльности, предзаказ, push-уведомления. 40 000 установок за первый год, 4,7 в App Store.</p>
      <div class="flex flex-wrap gap-x-5 gap-y-1 mt-3 mono text-[11px] text-stone-400">
        <span>Flutter</span><span>Firebase</span><span>iOS / Android</span><span>2023</span>
      </div>
    </div>
    <svg class="arrow w-4 h-4 text-stone-400 shrink-0 hidden sm:block" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M5 12h14m-5-5 5 5-5 5"/></svg>
  </a>

  <!-- 03 -->
  <a href="#" data-cat="devops" class="proj-row group flex flex-col sm:flex-row sm:items-center gap-4 sm:gap-6 py-6 hover:bg-stone-100/60 transition-colors px-2 -mx-2">
    <span class="mono text-[11px] text-stone-400 w-6 shrink-0 hidden sm:block pt-1">03</span>
    <img src="https://images.unsplash.com/photo-1558494949-ef010cbdcc31?w=400&q=80&auto=format&fit=crop"
         alt="Серверы ТрансЛайн"
         class="proj-thumb w-full sm:w-40 h-44 sm:h-24 object-cover rounded shrink-0"
         loading="lazy">
    <div class="flex-1 min-w-0">
      <div class="flex flex-wrap items-center gap-2 mb-1.5">
        <h3 class="text-lg sm:text-xl font-bold tracking-tight group-hover:text-stone-600 transition-colors">Миграция инфраструктуры «ТрансЛайн»</h3>
        <span class="mono text-[10px] uppercase tracking-wider text-stone-400 border border-stone-300 rounded px-1.5 py-0.5">infrastructure</span>
      </div>
      <p class="text-sm text-stone-500 leading-relaxed max-w-2xl">Перевели 14 сервисов с физических машин в облако. Настроили CI/CD, мониторинг, бэкапы. Downtime при переезде — 40 минут ночью в выходные.</p>
      <div class="flex flex-wrap gap-x-5 gap-y-1 mt-3 mono text-[11px] text-stone-400">
        <span>Docker</span><span>GitLab CI</span><span>Prometheus</span><span>2024</span>
      </div>
    </div>
    <svg class="arrow w-4 h-4 text-stone-400 shrink-0 hidden sm:block" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M5 12h14m-5-5 5 5-5 5"/></svg>
  </a>

  <!-- 04 -->
  <a href="#" data-cat="consulting" class="proj-row group flex flex-col sm:flex-row sm:items-center gap-4 sm:gap-6 py-6 hover:bg-stone-100/60 transition-colors px-2 -mx-2">
    <span class="mono text-[11px] text-stone-400 w-6 shrink-0 hidden sm:block pt-1">04</span>
    <img src="https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?w=400&q=80&auto=format&fit=crop"
         alt="Консалтинг Копилка"
         class="proj-thumb w-full sm:w-40 h-44 sm:h-24 object-cover rounded shrink-0"
         loading="lazy">
    <div class="flex-1 min-w-0">
      <div class="flex flex-wrap items-center gap-2 mb-1.5">
        <h3 class="text-lg sm:text-xl font-bold tracking-tight group-hover:text-stone-600 transition-colors">ТЗ и аудит для финтех-стартапа «Копилка»</h3>
        <span class="mono text-[10px] uppercase tracking-wider text-stone-400 border border-stone-300 rounded px-1.5 py-0.5">consulting</span>
      </div>
      <p class="text-sm text-stone-500 leading-relaxed max-w-2xl">Разобрали существующее ТЗ, переписали под реальные сроки и бюджет. Провели код-ревью и помогли собрать команду разработки под MVP.</p>
      <div class="flex flex-wrap gap-x-5 gap-y-1 mt-3 mono text-[11px] text-stone-400">
        <span>ТЗ</span><span>аудит</span><span>код-ревью</span><span>2023</span>
      </div>
    </div>
    <svg class="arrow w-4 h-4 text-stone-400 shrink-0 hidden sm:block" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M5 12h14m-5-5 5 5-5 5"/></svg>
  </a>

  <!-- 05 -->
  <a href="#" data-cat="web" class="proj-row group flex flex-col sm:flex-row sm:items-center gap-4 sm:gap-6 py-6 hover:bg-stone-100/60 transition-colors px-2 -mx-2">
    <span class="mono text-[11px] text-stone-400 w-6 shrink-0 hidden sm:block pt-1">05</span>
    <img src="https://images.unsplash.com/photo-1497366216548-37526070297c?w=400&q=80&auto=format&fit=crop"
         alt="Корпоративный портал СтройГарант"
         class="proj-thumb w-full sm:w-40 h-44 sm:h-24 object-cover rounded shrink-0"
         loading="lazy">
    <div class="flex-1 min-w-0">
      <div class="flex flex-wrap items-center gap-2 mb-1.5">
        <h3 class="text-lg sm:text-xl font-bold tracking-tight group-hover:text-stone-600 transition-colors">Корпоративный портал для «СтройГарант»</h3>
        <span class="mono text-[10px] uppercase tracking-wider text-stone-400 border border-stone-300 rounded px-1.5 py-0.5">corporate</span>
      </div>
      <p class="text-sm text-stone-500 leading-relaxed max-w-2xl">Внутренний портал с личными кабинетами сотрудников, базой знаний и согласованием заявок. Заменил три Excel-файла и чат в мессенджере.</p>
      <div class="flex flex-wrap gap-x-5 gap-y-1 mt-3 mono text-[11px] text-stone-400">
        <span>Vue 3</span><span>Laravel</span><span>MySQL</span><span>2025</span>
      </div>
    </div>
    <svg class="arrow w-4 h-4 text-stone-400 shrink-0 hidden sm:block" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M5 12h14m-5-5 5 5-5 5"/></svg>
  </a>

  <!-- 06 -->
  <a href="#" data-cat="mobile" class="proj-row group flex flex-col sm:flex-row sm:items-center gap-4 sm:gap-6 py-6 hover:bg-stone-100/60 transition-colors px-2 -mx-2">
    <span class="mono text-[11px] text-stone-400 w-6 shrink-0 hidden sm:block pt-1">06</span>
    <img src="https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?w=400&q=80&auto=format&fit=crop"
         alt="Приложение Быстроед"
         class="proj-thumb w-full sm:w-40 h-44 sm:h-24 object-cover rounded shrink-0"
         loading="lazy">
    <div class="flex-1 min-w-0">
      <div class="flex flex-wrap items-center gap-2 mb-1.5">
        <h3 class="text-lg sm:text-xl font-bold tracking-tight group-hover:text-stone-600 transition-colors">Приложение для доставки «Быстроед»</h3>
        <span class="mono text-[10px] uppercase tracking-wider text-stone-400 border border-stone-300 rounded px-1.5 py-0.5">mobile</span>
      </div>
      <p class="text-sm text-stone-500 leading-relaxed max-w-2xl">Приложение для клиентов и курьеров, real-time карта заказов, оплата картой. Работает офлайн в зонах плохого сигнала.</p>
      <div class="flex flex-wrap gap-x-5 gap-y-1 mt-3 mono text-[11px] text-stone-400">
        <span>React Native</span><span>Node.js</span><span>WebSocket</span><span>2024</span>
      </div>
    </div>
    <svg class="arrow w-4 h-4 text-stone-400 shrink-0 hidden sm:block" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M5 12h14m-5-5 5 5-5 5"/></svg>
  </a>

  <!-- 07 -->
  <a href="#" data-cat="devops" class="proj-row group flex flex-col sm:flex-row sm:items-center gap-4 sm:gap-6 py-6 hover:bg-stone-100/60 transition-colors px-2 -mx-2">
    <span class="mono text-[11px] text-stone-400 w-6 shrink-0 hidden sm:block pt-1">07</span>
    <img src="https://images.unsplash.com/photo-1558494949-ef010cbdcc31?w=400&q=80&auto=format&fit=crop"
         alt="Серверы ДатаПром"
         class="proj-thumb w-full sm:w-40 h-44 sm:h-24 object-cover rounded shrink-0"
         loading="lazy">
    <div class="flex-1 min-w-0">
      <div class="flex flex-wrap items-center gap-2 mb-1.5">
        <h3 class="text-lg sm:text-xl font-bold tracking-tight group-hover:text-stone-600 transition-colors">Аренда и настройка серверов для «ДатаПром»</h3>
        <span class="mono text-[10px] uppercase tracking-wider text-stone-400 border border-stone-300 rounded px-1.5 py-0.5">infrastructure</span>
      </div>
      <p class="text-sm text-stone-500 leading-relaxed max-w-2xl">Подняли кластер из 6 выделенных машин под нагрузку 2000 RPS. Настроили отказоустойчивость и мониторинг. Работаем на поддержке уже второй год.</p>
      <div class="flex flex-wrap gap-x-5 gap-y-1 mt-3 mono text-[11px] text-stone-400">
        <span>Debian</span><span>Nginx</span><span>Zabbix</span><span>с 2023</span>
      </div>
    </div>
    <svg class="arrow w-4 h-4 text-stone-400 shrink-0 hidden sm:block" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M5 12h14m-5-5 5 5-5 5"/></svg>
  </a>

  <!-- 08 -->
  <a href="#" data-cat="consulting" class="proj-row group flex flex-col sm:flex-row sm:items-center gap-4 sm:gap-6 py-6 hover:bg-stone-100/60 transition-colors px-2 -mx-2">
    <span class="mono text-[11px] text-stone-400 w-6 shrink-0 hidden sm:block pt-1">08</span>
    <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=400&q=80&auto=format&fit=crop"
         alt="Автоматизация МедСнаб"
         class="proj-thumb w-full sm:w-40 h-44 sm:h-24 object-cover rounded shrink-0"
         loading="lazy">
    <div class="flex-1 min-w-0">
      <div class="flex flex-wrap items-center gap-2 mb-1.5">
        <h3 class="text-lg sm:text-xl font-bold tracking-tight group-hover:text-stone-600 transition-colors">Автоматизация закупок для «МедСнаб»</h3>
        <span class="mono text-[10px] uppercase tracking-wider text-stone-400 border border-stone-300 rounded px-1.5 py-0.5">automation</span>
      </div>
      <p class="text-sm text-stone-500 leading-relaxed max-w-2xl">Связали 1С, склад и Telegram-бота для менеджеров. Заявки на закупку теперь создаются в один клик, время на обработку сократилось с 2 дней до 2 часов.</p>
      <div class="flex flex-wrap gap-x-5 gap-y-1 mt-3 mono text-[11px] text-stone-400">
        <span>1С</span><span>Telegram Bot API</span><span>Python</span><span>2024</span>
      </div>
    </div>
    <svg class="arrow w-4 h-4 text-stone-400 shrink-0 hidden sm:block" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M5 12h14m-5-5 5 5-5 5"/></svg>
  </a>

</div>

    <!-- Заглушка для пустого фильтра -->
    <p id="empty-msg" class="hidden text-sm text-stone-400 py-10 text-center">В этой категории пока пусто. Напишите — расскажем, что делали похожего.</p>
  </div>
</section>

<!-- CTA -->
<section class="py-16 sm:py-20 border-t border-stone-200">
  <div class="max-w-6xl mx-auto px-5 sm:px-8">
    <div class="grid lg:grid-cols-12 gap-8 items-center">
      <div class="lg:col-span-8">
        <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight leading-snug">Не нашли похожего проекта?</h2>
        <p class="text-sm text-stone-500 mt-3 max-w-xl leading-relaxed">Это нормально — половина работ под NDA. Расскажите про задачу, покажем близкие кейсы из закрытой части портфолио.</p>
      </div>
      <div class="lg:col-span-4 lg:text-right">
        <a href="index.html#contact" class="inline-flex items-center gap-2 text-[13px] font-semibold px-5 py-3 bg-stone-900 text-stone-50 rounded-md hover:bg-stone-700 transition-colors">
          Обсудить задачу
          <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M5 12h14m-5-5 5 5-5 5"/></svg>
        </a>
      </div>
    </div>
  </div>
</section>

<!-- Footer (тот же, что на главной) -->
<footer class="bg-stone-950 text-stone-400 py-12">
  <div class="max-w-6xl mx-auto px-5 sm:px-8">
    <div class="grid md:grid-cols-12 gap-8 mb-10">
      <div class="md:col-span-4">
        <p class="text-lg font-extrabold text-stone-100 mb-3">ИНГТЕХ</p>
        <p class="text-sm leading-relaxed max-w-xs">Разработка, инфраструктура и консалтинг. Работаем из Москвы, помогаем по всей России.</p>
      </div>
      <div class="md:col-span-3">
        <p class="mono text-[10px] uppercase tracking-wider text-stone-600 mb-3">разделы</p>
        <ul class="space-y-2 text-sm">
          <li><a href="index.html#services" class="hover:text-stone-200 transition-colors">Услуги</a></li>
          <li><a href="index.html#about" class="hover:text-stone-200 transition-colors">Подход</a></li>
          <li><a href="projects.html" class="hover:text-stone-200 transition-colors">Проекты</a></li>
          <li><a href="index.html#contact" class="hover:text-stone-200 transition-colors">Контакты</a></li>
        </ul>
      </div>
      <div class="md:col-span-2">
        <p class="mono text-[10px] uppercase tracking-wider text-stone-600 mb-3">мы в сети</p>
        <ul class="space-y-2 text-sm">
          <li><a href="#" class="hover:text-stone-200 transition-colors">Telegram</a></li>
          <li><a href="#" class="hover:text-stone-200 transition-colors">GitHub</a></li>
          <li><a href="#" class="hover:text-stone-200 transition-colors">VK</a></li>
        </ul>
      </div>
      <div class="md:col-span-3">
        <p class="mono text-[10px] uppercase tracking-wider text-stone-600 mb-3">реквизиты</p>
        <ul class="space-y-1.5 mono text-[11px] text-stone-500">
          <li>ООО «ИНГТЕХ»</li>
          <li>ИНН 7712345678</li>
          <li>КПП 771201001</li>
          <li>ОГРН 1177746123456</li>
        </ul>
      </div>
    </div>
    <div class="border-t border-stone-800 pt-6 flex flex-col sm:flex-row justify-between gap-3 text-xs text-stone-600">
      <p>© 2025 ООО «ИНГТЕХ». Все права защищены.</p>
      <div class="flex flex-wrap gap-x-5 gap-y-1">
        <a href="#" class="hover:text-stone-400 transition-colors">Политика конфиденциальности</a>
        <a href="#" class="hover:text-stone-400 transition-colors">Договор-оферта</a>
      </div>
    </div>
  </div>
</footer>

<script>
  document.getElementById('mbtn').addEventListener('click', () => {
    document.getElementById('mmenu').classList.toggle('hidden');
  });

  // Фильтры проектов
  const btns = document.querySelectorAll('.filter-btn');
  const rows = document.querySelectorAll('#projects-list .proj-row');
  const emptyMsg = document.getElementById('empty-msg');

  btns.forEach(btn => {
    btn.addEventListener('click', () => {
      btns.forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      const f = btn.dataset.filter;
      let visible = 0;
      rows.forEach(row => {
        const show = f === 'all' || row.dataset.cat === f;
        row.style.display = show ? '' : 'none';
        if (show) visible++;
      });
      emptyMsg.classList.toggle('hidden', visible > 0);
    });
  });
</script>
</body>
</html>