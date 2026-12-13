<div class="w-full max-w-[900px] mx-auto">
    {{-- Вопрос 1: тип сайта --}}
    <div class="mb-4 lg:mb-7 mt-8 lg:mt-0">
        <p class="text-[10px] lg:text-sm font-bold text-[#0f2a55] mb-1.5 lg:mb-3 uppercase tracking-wide">1. Какой сайт вам нужен?</p>
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-1.5 lg:gap-3">
            @foreach($siteTypes as $value => $type)
                <label class="cursor-pointer">
                    <input type="radio" wire:model.live="siteType" value="{{ $value }}" class="peer sr-only">
                    <div class="bg-white/80 backdrop-blur-md border border-white/60 rounded-lg lg:rounded-2xl p-1.5 lg:p-4 text-center shadow-lg transition-all duration-300 hover:scale-[1.02] peer-checked:border-[#d18f2d] peer-checked:bg-gradient-to-br peer-checked:from-[#f6ebca] peer-checked:to-[#e1ab62] peer-checked:shadow-[0_0_20px_rgba(229,187,115,0.5)]">
                        <div class="text-[10px] lg:text-base font-bold text-[#0f2a55] leading-tight">{{ $type['label'] }}</div>
                        <div class="text-[9px] lg:text-sm text-[#d18f2d] font-semibold mt-0.5 lg:mt-1">от {{ number_format($type['price'], 0, '', ' ') }} ₽</div>
                    </div>
                </label>
            @endforeach
        </div>
    </div>

    {{-- Вопрос 2: количество клиентов --}}
    <div class="mb-4 lg:mb-7">
        <div class="flex justify-between items-baseline mb-1 lg:mb-2">
            <p class="text-[10px] lg:text-sm font-bold text-[#0f2a55] uppercase tracking-wide">2. Сколько у вас клиентов в месяц?</p>
            <span class="text-xs lg:text-xl font-extrabold text-[#d18f2d]">{{ number_format($clients, 0, '', ' ') }}</span>
        </div>
        <input type="range" wire:model.live="clients" min="1" max="100" step="1"
               class="w-full accent-[#d18f2d] cursor-pointer">
        <div class="hidden lg:flex justify-between text-[10px] text-slate-500 font-medium mt-1">
            <span>1</span><span>50</span><span>100</span>
        </div>
    </div>

    {{-- Вопрос 3: средний чек --}}
    <div class="mb-4 lg:mb-8">
        <div class="flex justify-between items-baseline mb-1 lg:mb-2">
            <p class="text-[10px] lg:text-sm font-bold text-[#0f2a55] uppercase tracking-wide">3. Средний чек клиента?</p>
            <span class="text-xs lg:text-xl font-extrabold text-[#d18f2d]">{{ number_format($avgCheck, 0, '', ' ') }} ₽</span>
        </div>
        <input type="range" wire:model.live="avgCheck" min="1000" max="50000" step="500"
               class="w-full accent-[#d18f2d] cursor-pointer">
        <div class="hidden lg:flex justify-between text-[10px] text-slate-500 font-medium mt-1">
            <span>1 000 ₽</span><span>25 000 ₽</span><span>50 000 ₽</span>
        </div>
    </div>

    {{-- Результат --}}
    <div class="bg-gradient-to-br from-[#f6ebca] to-[#e1ab62] rounded-xl lg:rounded-[2rem] p-3 lg:p-7 text-center shadow-[0_0_30px_rgba(229,187,115,0.5)] border border-white/60 mb-2.5 lg:mb-5">
        <div class="text-[#0f2a55] text-[11px] lg:text-2xl font-extrabold leading-snug lg:leading-tight">
            Ваш сайт может окупиться и начать приносить дополнительный доход уже через
            <span class="text-[#d18f2d]">{{ $paybackDays ?? '—' }} дн.</span>!
        </div>
    </div>
    <p class="text-[8px] lg:text-xs text-slate-500 text-center font-medium mb-3 lg:mb-6 leading-relaxed">
        Расчет основан на минимальной стоимости услуги. Результат зависит от вашего продукта и привлеченного трафика
    </p>

    <div class="text-center">
        <a href="https://vk.ru/club242088678" target="_blank"
           class="inline-flex items-center gap-1.5 lg:gap-2 px-5 py-2 lg:px-8 lg:py-3.5 rounded-full bg-gradient-to-br from-[#e5bb73] to-[#d18f2d] hover:from-[#f6ebca] hover:to-[#b08951] text-[#0f2a55] font-bold text-xs lg:text-lg shadow-[0_0_30px_rgba(229,187,115,0.5)] hover:shadow-[0_0_40px_rgba(229,187,115,0.8)] hover:scale-105 transition-all duration-300">
            Хочу такой сайт
            <svg class="w-3.5 h-3.5 lg:w-6 lg:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
        </a>
    </div>
</div>
