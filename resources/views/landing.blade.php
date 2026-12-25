<x-landing-layout>
        <x-slot:title>{{ $title }}</x-slot>

        <div id="main-container" class="relative w-full h-screen overflow-hidden">

            <!-- ЭКРАН 1 -->
            <div id="screen-1" class="absolute inset-0 w-full h-full transition-opacity duration-700 z-10 bg-cover bg-center bg-no-repeat overflow-hidden" style="background-image: url('{{ asset('images/landingbg.jpeg') }}');">
                <div class="w-full h-full flex flex-col-reverse lg:flex-row relative">
                    <div id="hero-photo" class="relative w-full h-[45%] lg:h-full lg:absolute lg:left-0 lg:bottom-0 lg:w-[45%] xl:w-[50%] z-10 flex justify-start lg:justify-start items-end pointer-events-none mt-4 lg:mt-0 transition-opacity duration-700">
                        <img src="{{ asset('images/landingme.png') }}" alt="Анастасия Милова" fetchpriority="high" decoding="async"
                             class="w-[85%] lg:w-full h-full object-contain object-left-bottom lg:object-left-bottom -ml-0 lg:-ml-12 translate-y-[20%] lg:translate-y-12 -mb-0 lg:-mb-20">
                    </div>
                    <div id="hero-text" class="w-full h-[55%] lg:h-full flex items-start lg:items-center justify-center lg:justify-end relative z-20 pt-20 lg:pt-24 transition-all duration-700">
                        <div class="w-full max-w-[1200px] mx-auto px-4 lg:px-12 xl:px-20 flex justify-center lg:justify-end">
                            <div class="w-full max-w-[700px] flex flex-col items-center pt-2 lg:pt-0">
                                <div class="inline-flex items-center gap-2 px-3 py-1.5 lg:px-4 lg:py-2 rounded-full bg-white/60 backdrop-blur-md border border-white/50 shadow-sm mb-2 lg:mb-6">
                                    <span class="text-[#d18f2d] text-sm">✨</span>
                                    <span class="text-xs lg:text-sm font-medium text-slate-700">Современные сайты для вашего бизнеса</span>
                                </div>
                                <h1 class="text-3xl sm:text-4xl lg:text-4xl xl:text-6xl font-extrabold text-slate-800 text-center leading-tight mb-2 lg:mb-6 w-full">
                                    Создаю сайты, <br> <span class="text-slate-600">которые открывают</span> <br>
                                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-[#d18f2d] to-[#b08951]">новые горизонты</span>
                                </h1>
                                <p class="text-sm lg:text-base xl:text-lg text-slate-600 text-center mb-4 lg:mb-8 w-full max-w-[450px] leading-relaxed font-medium">
                                    Стильные &middot; Современные &middot; Работают на ваш бизнес &middot; Приводят клиентов
                                </p>
                                <div class="w-full flex justify-center">
                                    <a href="https://vk.ru/club242088678" target="_blank"
                                       class="inline-flex items-center gap-2 px-6 py-3 lg:px-8 lg:py-4 rounded-full bg-gradient-to-br from-[#e5bb73] to-[#e1ab62] hover:from-[#f6ebca] hover:to-[#b08951] text-slate-800 font-bold text-sm lg:text-base shadow-[0_0_30px_rgba(229,187,115,0.6)] hover:shadow-[0_0_40px_rgba(229,187,115,0.8)] hover:scale-105 transition-all duration-300">
                                        Получить консультацию
                                        <svg class="w-4 h-4 lg:w-5 lg:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ПРЕИМУЩЕСТВА -->
                <div id="advantages-block" class="absolute inset-0 z-30 px-4 lg:px-8 pt-24 lg:pt-16 pb-10 opacity-0 pointer-events-none translate-y-10 transition-all duration-700 flex items-center lg:w-[55%] lg:left-auto lg:right-0">
                    <div class="relative z-10 w-full max-w-[1200px] mx-auto flex flex-col justify-center h-full">
                        <div class="mb-4 lg:mb-6 text-center lg:text-left">
                            <h2 class="text-2xl lg:text-2xl xl:text-4xl font-bold text-slate-800 mb-1 lg:mb-2">Почему выбирают <span class="text-[#d18f2d]">меня?</span></h2>
                            <p class="text-xs lg:text-sm xl:text-base text-slate-600">Я не просто делаю сайты — я помогаю бизнесу расти</p>
                        </div>
                        <div class="flex flex-col gap-3 lg:gap-4 xl:gap-5">
                            <div id="adv-row-1" class="grid grid-cols-1 lg:grid-cols-2 gap-3 lg:gap-4 xl:gap-5 w-full transition-all duration-700">
                                <div class="bg-white/90 backdrop-blur-xl rounded-xl lg:rounded-2xl xl:rounded-3xl p-4 lg:p-4 xl:p-6 border border-white/60 shadow-lg">
                                    <div class="w-8 h-8 lg:w-8 lg:h-8 xl:w-10 xl:h-10 rounded-full bg-[#d18f2d]/10 flex items-center justify-center mb-2 xl:mb-3">
                                        <svg class="w-4 h-4 lg:w-4 lg:h-4 xl:w-5 xl:h-5 text-[#d18f2d]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                                    </div>
                                    <h3 class="text-base lg:text-base xl:text-xl font-bold text-slate-800 mb-1 xl:mb-2">Индивидуальный подход</h3>
                                    <p class="text-xs lg:text-xs xl:text-base text-slate-600 leading-relaxed">Не шаблон, а решение под ваш бизнес. Сначала изучаю, что вы продаете.</p>
                                </div>
                                <div class="bg-white/90 backdrop-blur-xl rounded-xl lg:rounded-2xl xl:rounded-3xl p-4 lg:p-4 xl:p-6 border border-white/60 shadow-lg">
                                    <div class="w-8 h-8 lg:w-8 lg:h-8 xl:w-10 xl:h-10 rounded-full bg-[#d18f2d]/10 flex items-center justify-center mb-2 xl:mb-3">
                                        <svg class="w-4 h-4 lg:w-4 lg:h-4 xl:w-5 xl:h-5 text-[#d18f2d]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                                    </div>
                                    <h3 class="text-base lg:text-base xl:text-xl font-bold text-slate-800 mb-1 xl:mb-2">Прозрачные условия</h3>
                                    <p class="text-xs lg:text-xs xl:text-base text-slate-600 leading-relaxed">Работаю по договору. Вы видите каждый этап работы.</p>
                                </div>
                            </div>
                            <div id="adv-row-2" class="hidden lg:grid grid-cols-1 lg:grid-cols-2 gap-3 lg:gap-4 xl:gap-5 w-full transition-all duration-700">
                                <div class="bg-white/90 backdrop-blur-xl rounded-xl lg:rounded-2xl xl:rounded-3xl p-4 lg:p-4 xl:p-6 border border-white/60 shadow-lg">
                                    <div class="w-8 h-8 lg:w-8 lg:h-8 xl:w-10 xl:h-10 rounded-full bg-[#d18f2d]/10 flex items-center justify-center mb-2 xl:mb-3">
                                        <svg class="w-4 h-4 lg:w-4 lg:h-4 xl:w-5 xl:h-5 text-[#d18f2d]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                                    </div>
                                    <h3 class="text-base lg:text-base xl:text-xl font-bold text-slate-800 mb-1 xl:mb-2">Скорость и адаптивность</h3>
                                    <p class="text-xs lg:text-xs xl:text-base text-slate-600 leading-relaxed">Сайт идеально смотрится на любом устройстве.</p>
                                </div>
                                <div class="bg-white/90 backdrop-blur-xl rounded-xl lg:rounded-2xl xl:rounded-3xl p-4 lg:p-4 xl:p-6 border border-white/60 shadow-lg">
                                    <div class="w-8 h-8 lg:w-8 lg:h-8 xl:w-10 xl:h-10 rounded-full bg-[#d18f2d]/10 flex items-center justify-center mb-2 xl:mb-3">
                                        <svg class="w-4 h-4 lg:w-4 lg:h-4 xl:w-5 xl:h-5 text-[#d18f2d]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" /></svg>
                                    </div>
                                    <h3 class="text-base lg:text-base xl:text-xl font-bold text-slate-800 mb-1 xl:mb-2">Сайт под ключ</h3>
                                    <p class="text-xs lg:text-xs xl:text-base text-slate-600 leading-relaxed">Качественно и недорого с нуля. Вам не нужно искать дизайнеров и платить за штат программистов.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ЭКРАН 2 -->
            <div id="screen-2" class="absolute inset-0 w-full h-full z-20 opacity-0 pointer-events-none transition-opacity duration-700 bg-[#e0f2fe]">
                <img src="{{ asset('images/bglandingsky.jpeg') }}" alt="Небо" class="absolute inset-0 w-full h-full object-cover z-0">
                <div id="bird-container" class="absolute z-10 pointer-events-none transition-opacity duration-200 -top-[5%] left-[5%] w-[80%] h-[40%] lg:-top-[10%] lg:left-0 lg:w-[50%] lg:h-[50%]">
                    <img id="bird-frame-a" src="{{ asset('images/bird/1.png') }}" alt="Птица" class="absolute inset-0 w-full h-full object-contain opacity-100">
                    <img id="bird-frame-b" src="{{ asset('images/bird/1.png') }}" alt="Птица" class="absolute inset-0 w-full h-full object-contain opacity-0">
                </div>
                <div id="bird-content" class="absolute inset-0 z-20 flex flex-col items-center justify-center px-4 lg:px-6 opacity-0 translate-y-10 transition-all duration-1000 ease-out pt-20 lg:pt-28">
                    <div class="w-full max-w-[1000px] flex flex-col items-center">
                        <h2 class="text-2xl sm:text-3xl lg:text-4xl xl:text-6xl font-extrabold text-[#1e293b] text-center leading-tight mb-3 lg:mb-6 drop-shadow-sm">
                            Ваш сайт — <br>
                            <span class="text-transparent bg-clip-text bg-gradient-to-r from-[#d18f2d] to-[#b08951]">безграничный простор</span> <br> для творчества
                        </h2>
                        <div class="flex flex-col gap-2 lg:gap-4 xl:gap-5 w-full max-w-[800px] mb-6 lg:mb-10">
                            <div class="bg-white/80 backdrop-blur-xl border border-white/60 rounded-2xl lg:rounded-[2rem] p-3 lg:p-5 xl:p-8 flex flex-row items-center gap-3 lg:gap-4 xl:gap-6 shadow-xl shadow-blue-900/5 text-left transition-transform duration-300 hover:scale-[1.02]">
                                <img src="{{ asset('images/landingcomp.png') }}" alt="Иконка" class="w-10 h-10 lg:w-14 lg:h-14 xl:w-20 xl:h-20 object-contain shrink-0">
                                <p class="text-xs lg:text-base xl:text-xl text-slate-700 leading-relaxed font-medium">Настрою калькуляторы стоимости, личный кабинет, приём заказов, уведомления в мессенджеры, онлайн-запись и оплату на сайте.</p>
                            </div>
                            <div class="bg-white/80 backdrop-blur-xl border border-white/60 rounded-2xl lg:rounded-[2rem] p-3 lg:p-5 xl:p-8 flex flex-row items-center gap-3 lg:gap-4 xl:gap-6 shadow-xl shadow-blue-900/5 text-left transition-transform duration-300 hover:scale-[1.02]">
                                <img src="{{ asset('images/landinglamp.png') }}" alt="Иконка" class="w-10 h-10 lg:w-14 lg:h-14 xl:w-20 xl:h-20 object-contain shrink-0">
                                <p class="text-xs lg:text-base xl:text-xl text-slate-700 leading-relaxed font-medium">Вместе придумаем и реализуем крутую фишку сайта, которая выделит вас из толпы конкурентов и запомнится клиентам.</p>
                            </div>
                        </div>
                        <a href="https://vk.ru/club242088678" target="_blank"
                           class="inline-flex items-center gap-2 px-5 py-2.5 lg:px-8 lg:py-3.5 xl:px-10 xl:py-4 rounded-full bg-gradient-to-br from-[#e5bb73] to-[#e1ab62] hover:from-[#f6ebca] hover:to-[#b08951] text-slate-800 font-bold text-xs lg:text-base xl:text-lg shadow-[0_0_30px_rgba(229,187,115,0.6)] hover:shadow-[0_0_40px_rgba(229,187,115,0.8)] hover:scale-105 transition-all duration-300">
                            Получить бесплатную консультацию
                            <svg class="w-4 h-4 lg:w-5 lg:h-5 xl:w-6 xl:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </a>
                    </div>
                </div>
            </div>

            <!-- ЭКРАН 3 -->
            <div id="screen-3" class="absolute inset-0 w-full h-full z-30 opacity-0 pointer-events-none transition-opacity duration-700 bg-[#e0f2fe]">
                <video id="ocean-video" muted playsinline loop preload="none" class="absolute inset-0 w-full h-full object-cover z-0">
                    <source src="{{ asset('images/ocean.mp4') }}" type="video/mp4">
                </video>
                <div id="ocean-title" class="absolute inset-0 z-20 flex flex-col items-center justify-center px-4 lg:px-8 transition-all duration-700 pt-10">
                    <h2 class="text-3xl lg:text-6xl font-extrabold text-[#0f2a55] text-center leading-tight mb-2 drop-shadow-sm">Откроем океан <br> возможностей</h2>
                    <div class="text-2xl lg:text-5xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-[#d18f2d] to-[#b08951] text-center mb-6 drop-shadow-sm">для вашего бизнеса</div>
                    <div class="flex items-center gap-3 w-full max-w-[400px] opacity-70">
                        <div class="h-[2px] bg-gradient-to-r from-transparent to-[#0f2a55] flex-grow"></div>
                        <svg class="w-5 h-5 text-[#0f2a55]" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l2.4 7.2h7.6l-6 4.8 2.4 7.2-6-4.8-6 4.8 2.4-7.2-6-4.8h7.6z"/></svg>
                        <div class="h-[2px] bg-gradient-to-l from-transparent to-[#0f2a55] flex-grow"></div>
                    </div>
                </div>
                <div id="ocean-cards" class="absolute inset-0 z-20 flex flex-col items-center justify-center px-2 lg:px-8 opacity-0 translate-y-10 transition-all duration-700 pt-20 lg:pt-24">
                    <div class="w-full max-w-[1100px] xl:max-w-[1400px] flex flex-col items-center">
                        <div class="grid grid-cols-2 lg:grid-cols-3 gap-2.5 lg:gap-6 w-full mb-4 lg:mb-8">
                            <div class="bg-white/90 backdrop-blur-xl border border-white/60 rounded-xl lg:rounded-2xl p-3 lg:p-6 flex flex-col items-center text-center shadow-lg">
                                <h3 class="text-[11px] lg:text-xl font-bold text-[#0f2a55] mb-1 leading-tight">Лендинг</h3>
                                <p class="text-[9px] lg:text-sm text-slate-600 mb-2 leading-tight">Превращает посетителей в клиентов</p>
                                <div class="text-[#d18f2d] font-bold text-[10px] lg:text-lg bg-white/90 px-2 py-0.5 rounded-md shadow-sm mt-auto">от 10 000 ₽</div>
                            </div>
                            <div class="bg-white/90 backdrop-blur-xl border border-white/60 rounded-xl lg:rounded-2xl p-3 lg:p-6 flex flex-col items-center text-center shadow-lg">
                                <h3 class="text-[11px] lg:text-xl font-bold text-[#0f2a55] mb-1 leading-tight">Сайт-визитка</h3>
                                <p class="text-[9px] lg:text-sm text-slate-600 mb-2 leading-tight">Элегантная упаковка вашей экспертности</p>
                                <div class="text-[#d18f2d] font-bold text-[10px] lg:text-lg bg-white/90 px-2 py-0.5 rounded-md shadow-sm mt-auto">от 15 000 ₽</div>
                            </div>
                            <div class="bg-white/90 backdrop-blur-xl border border-white/60 rounded-xl lg:rounded-2xl p-3 lg:p-6 flex flex-col items-center text-center shadow-lg">
                                <h3 class="text-[11px] lg:text-xl font-bold text-[#0f2a55] mb-1 leading-tight">Приём клиентов</h3>
                                <p class="text-[9px] lg:text-sm text-slate-600 mb-2 leading-tight">Экономит время, нервы и деньги.</p>
                                <div class="text-[#d18f2d] font-bold text-[10px] lg:text-lg bg-white/90 px-2 py-0.5 rounded-md shadow-sm mt-auto">от 25 000 ₽</div>
                            </div>
                            <div class="bg-white/90 backdrop-blur-xl border border-white/60 rounded-xl lg:rounded-2xl p-3 lg:p-6 flex flex-col items-center text-center shadow-lg">
                                <h3 class="text-[11px] lg:text-xl font-bold text-[#0f2a55] mb-1 leading-tight">Сайт-портфолио</h3>
                                <p class="text-[9px] lg:text-sm text-slate-600 mb-2 leading-tight">Представьте работы клиентам удобно и красиво.</p>
                                <div class="text-[#d18f2d] font-bold text-[10px] lg:text-lg bg-white/90 px-2 py-0.5 rounded-md shadow-sm mt-auto">от 25 000 ₽</div>
                            </div>
                            <div class="bg-white/90 backdrop-blur-xl border border-white/60 rounded-xl lg:rounded-2xl p-3 lg:p-6 flex flex-col items-center text-center shadow-lg">
                                <h3 class="text-[11px] lg:text-xl font-bold text-[#0f2a55] mb-1 leading-tight">Интернет-магазин</h3>
                                <p class="text-[9px] lg:text-sm text-slate-600 mb-2 leading-tight">Работает и продаёт 24/7</p>
                                <div class="text-[#d18f2d] font-bold text-[10px] lg:text-lg bg-white/90 px-2 py-0.5 rounded-md shadow-sm mt-auto">от 30 000 ₽</div>
                            </div>
                            <div class="bg-white/90 backdrop-blur-xl border border-white/60 rounded-xl lg:rounded-2xl p-3 lg:p-6 flex flex-col items-center text-center shadow-lg">
                                <h3 class="text-[11px] lg:text-xl font-bold text-[#0f2a55] mb-1 leading-tight">Корпоративный сайт</h3>
                                <p class="text-[9px] lg:text-sm text-slate-600 mb-2 leading-tight">Формирует доверие к вашему бренду с первого клика</p>
                                <div class="text-[#d18f2d] font-bold text-[10px] lg:text-lg bg-white/90 px-2 py-0.5 rounded-md shadow-sm mt-auto">от 30 000 ₽</div>
                            </div>
                        </div>
                        <a href="https://vk.ru/club242088678" target="_blank"
                           class="inline-flex items-center gap-2 px-6 py-2.5 lg:px-10 lg:py-4 rounded-full bg-gradient-to-r from-[#f6ebca] to-[#d18f2d] hover:from-[#e5bb73] hover:to-[#b08951] text-[#0f2a55] font-bold text-xs lg:text-lg shadow-[0_0_30px_rgba(229,187,115,0.5)] hover:shadow-[0_0_40px_rgba(229,187,115,0.8)] hover:scale-105 transition-all duration-300">
                            Обсудить проект
                            <svg class="w-4 h-4 lg:w-6 lg:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </a>
                    </div>
                </div>
            </div>

            <!-- ЭКРАН 4 (калькулятор окупаемости) -->
            <div id="screen-4" class="absolute inset-0 w-full h-full z-40 opacity-0 pointer-events-none transition-opacity duration-700 bg-cover bg-center bg-no-repeat overflow-hidden" style="background-image: url('{{ asset('images/landingbg.jpeg') }}');">
                <div class="relative z-10 w-full h-full flex flex-col items-center px-4 lg:px-8 pt-16 lg:pt-24 pb-4 lg:pb-8 overflow-y-auto lg:overflow-hidden">
                    <div class="text-center mb-4 lg:mb-8 shrink-0 hidden lg:block">
                        <h2 class="text-2xl lg:text-5xl font-extrabold text-[#0f2a55] mb-2 drop-shadow-sm">Калькулятор окупаемости вашего сайта</h2>
                        <p class="text-xs lg:text-base text-slate-600 font-medium">Ответьте на 3 простых вопроса и посмотрите, как быстро может окупиться инвестиция в сайт</p>
                    </div>
                    <livewire:roi-calculator />
                </div>
            </div>

            <!-- ЭКРАН 5 -->
            <div id="screen-5" class="absolute inset-0 w-full h-full z-50 opacity-0 pointer-events-none transition-opacity duration-700 bg-cover bg-center bg-no-repeat overflow-hidden" style="background-image: url('{{ asset('images/landingbg.jpeg') }}');">
                <div class="relative z-10 w-full h-full flex flex-col items-center pt-20 lg:pt-28 pb-10 overflow-y-auto lg:overflow-hidden">
                    <div id="slide-carousel" class="absolute inset-0 pt-20 lg:pt-28 pb-10 flex flex-col items-center justify-center px-4 lg:px-6 transition-all duration-700 opacity-100 translate-y-0">
                        <div class="text-center mb-4 lg:mb-8">
                            <h2 class="text-2xl lg:text-6xl font-extrabold text-[#0f2a55] mb-2 drop-shadow-sm">Примеры работ</h2>
                        </div>
                        <div class="relative w-full max-w-[850px] h-[350px] lg:h-[450px] flex items-center justify-center">
                            <div id="project-arbuz" class="project-slide absolute inset-0 flex items-center justify-center transition-all duration-700 opacity-100 translate-y-0">
                                <div class="bg-white/95 backdrop-blur-xl rounded-xl lg:rounded-[2rem] p-3 lg:p-4 shadow-2xl border border-white w-full max-w-[750px]">
                                    <div class="w-full h-[200px] lg:h-[300px] bg-slate-100 rounded-lg lg:rounded-xl overflow-hidden relative mb-3 lg:mb-4">
                                        <div class="absolute top-0 left-0 w-full h-6 lg:h-8 bg-slate-200 flex items-center px-3 lg:px-4 gap-1.5 lg:gap-2 z-20 shadow-sm">
                                            <div class="w-2 h-2 lg:w-3 lg:h-3 rounded-full bg-[#c59b27]"></div>
                                            <div class="w-2 h-2 lg:w-3 lg:h-3 rounded-full bg-[#e5bb73]"></div>
                                            <div class="w-2 h-2 lg:w-3 lg:h-3 rounded-full bg-[#f6ebca]"></div>
                                        </div>
                                        <div class="carousel-container relative w-full h-full pt-6 lg:pt-8 flex overflow-hidden" data-project="arbuz">
                                            <div class="carousel-track flex w-full h-full transition-transform duration-400 ease-in-out">
                                                <img src="{{ asset('images/screenshots/arbuz/1.png') }}" class="w-full h-full object-cover object-top shrink-0" alt="Arbuz 1">
                                                <img src="{{ asset('images/screenshots/arbuz/2.jpeg') }}" class="w-full h-full object-cover object-top shrink-0" alt="Arbuz 2">
                                                <img src="{{ asset('images/screenshots/arbuz/3.jpeg') }}" class="w-full h-full object-cover object-top shrink-0" alt="Arbuz 3">
                                            </div>
                                            <button class="carousel-prev absolute top-1/2 left-1 lg:left-2 -translate-y-1/2 z-30 w-6 h-6 lg:w-10 lg:h-10 rounded-full bg-white/60 flex items-center justify-center text-[#0f2a55] hover:bg-[#d18f2d] hover:text-white transition-colors shadow-md">
                                                <svg class="w-4 h-4 lg:w-6 lg:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                                            </button>
                                            <button class="carousel-next absolute top-1/2 right-1 lg:right-2 -translate-y-1/2 z-30 w-6 h-6 lg:w-10 lg:h-10 rounded-full bg-white/60 flex items-center justify-center text-[#0f2a55] hover:bg-[#d18f2d] hover:text-white transition-colors shadow-md">
                                                <svg class="w-4 h-4 lg:w-6 lg:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="flex justify-between items-end px-1 lg:px-2">
                                        <div>
                                            <h3 class="text-sm lg:text-2xl font-bold text-[#0f2a55]">сочный-арбуз.рф</h3>
                                            <p class="text-[10px] lg:text-sm text-slate-600">Онлайн-продажа и заказ макетов для кондитерской печати.</p>
                                        </div>
                                        <a href="https://сочный-арбуз.рф" target="_blank" class="text-[10px] lg:text-base text-[#d18f2d] font-semibold hover:text-[#b08951] transition">Перейти на сайт →</a>
                                    </div>
                                </div>
                            </div>
                            <div id="project-0" class="project-slide absolute inset-0 flex items-center justify-center transition-all duration-700 opacity-0 translate-y-10 pointer-events-none">
                                <div class="bg-white/95 backdrop-blur-xl rounded-xl lg:rounded-[2rem] p-3 lg:p-4 shadow-2xl border border-white w-full max-w-[750px]">
                                    <div class="w-full h-[200px] lg:h-[300px] bg-slate-100 rounded-lg lg:rounded-xl overflow-hidden relative mb-3 lg:mb-4">
                                        <div class="absolute top-0 left-0 w-full h-6 lg:h-8 bg-slate-200 flex items-center px-3 lg:px-4 gap-1.5 lg:gap-2 z-20 shadow-sm">
                                            <div class="w-2 h-2 lg:w-3 lg:h-3 rounded-full bg-[#c59b27]"></div>
                                            <div class="w-2 h-2 lg:w-3 lg:h-3 rounded-full bg-[#e5bb73]"></div>
                                            <div class="w-2 h-2 lg:w-3 lg:h-3 rounded-full bg-[#f6ebca]"></div>
                                        </div>
                                        <div class="carousel-container relative w-full h-full pt-6 lg:pt-8 flex overflow-hidden" data-project="0">
                                            <div class="carousel-track flex w-full h-full transition-transform duration-400 ease-in-out">
                                                <img src="{{ asset('images/screenshots/milova/1.png') }}" class="w-full h-full object-cover object-top shrink-0" alt="Milova 1">
                                                <img src="{{ asset('images/screenshots/milova/2.png') }}" class="w-full h-full object-cover object-top shrink-0" alt="Milova 2">
                                                <img src="{{ asset('images/screenshots/milova/3.png') }}" class="w-full h-full object-cover object-top shrink-0" alt="Milova 3">
                                                <img src="{{ asset('images/screenshots/milova/4.png') }}" class="w-full h-full object-cover object-top shrink-0" alt="Milova 4">
                                                <img src="{{ asset('images/screenshots/milova/5.jpeg') }}" class="w-full h-full object-cover object-top shrink-0" alt="Milova 5">
                                            </div>
                                            <button class="carousel-prev absolute top-1/2 left-1 lg:left-2 -translate-y-1/2 z-30 w-6 h-6 lg:w-10 lg:h-10 rounded-full bg-white/60 flex items-center justify-center text-[#0f2a55] hover:bg-[#d18f2d] hover:text-white transition-colors shadow-md">
                                                <svg class="w-4 h-4 lg:w-6 lg:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                                            </button>
                                            <button class="carousel-next absolute top-1/2 right-1 lg:right-2 -translate-y-1/2 z-30 w-6 h-6 lg:w-10 lg:h-10 rounded-full bg-white/60 flex items-center justify-center text-[#0f2a55] hover:bg-[#d18f2d] hover:text-white transition-colors shadow-md">
                                                <svg class="w-4 h-4 lg:w-6 lg:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="flex justify-between items-end px-1 lg:px-2">
                                        <div>
                                            <h3 class="text-sm lg:text-2xl font-bold text-[#0f2a55]">milova.website</h3>
                                            <p class="text-[10px] lg:text-sm text-slate-600">Личный кабинет и система приема заказов.</p>
                                        </div>
                                        <a href="{{ route('main') }}" target="_blank" class="text-[10px] lg:text-base text-[#d18f2d] font-semibold hover:text-[#b08951] transition">Перейти на сайт →</a>
                                    </div>
                                </div>
                            </div>
                            <div id="project-1" class="project-slide absolute inset-0 flex items-center justify-center transition-all duration-700 opacity-0 translate-y-10 pointer-events-none">
                                <div class="bg-white/95 backdrop-blur-xl rounded-xl lg:rounded-[2rem] p-3 lg:p-4 shadow-2xl border border-white w-full max-w-[750px]">
                                    <div class="w-full h-[200px] lg:h-[300px] bg-slate-100 rounded-lg lg:rounded-xl overflow-hidden relative mb-3 lg:mb-4">
                                        <div class="absolute top-0 left-0 w-full h-6 lg:h-8 bg-slate-200 flex items-center px-3 lg:px-4 gap-1.5 lg:gap-2 z-20 shadow-sm">
                                            <div class="w-2 h-2 lg:w-3 lg:h-3 rounded-full bg-[#c59b27]"></div>
                                            <div class="w-2 h-2 lg:w-3 lg:h-3 rounded-full bg-[#e5bb73]"></div>
                                            <div class="w-2 h-2 lg:w-3 lg:h-3 rounded-full bg-[#f6ebca]"></div>
                                        </div>
                                        <div class="carousel-container relative w-full h-full pt-6 lg:pt-8 flex overflow-hidden" data-project="1">
                                            <div class="carousel-track flex w-full h-full transition-transform duration-400 ease-in-out">
                                                <img src="{{ asset('images/screenshots/astra/1.png') }}" class="w-full h-full object-cover object-top shrink-0" alt="Astra 1">
                                                <img src="{{ asset('images/screenshots/astra/2.png') }}" class="w-full h-full object-cover object-top shrink-0" alt="Astra 2">
                                                <img src="{{ asset('images/screenshots/astra/3.png') }}" class="w-full h-full object-cover object-top shrink-0" alt="Astra 3">
                                                <img src="{{ asset('images/screenshots/astra/4.png') }}" class="w-full h-full object-cover object-top shrink-0" alt="Astra 4">
                                                <img src="{{ asset('images/screenshots/astra/5.png') }}" class="w-full h-full object-cover object-top shrink-0" alt="Astra 5">
                                                <img src="{{ asset('images/screenshots/astra/6.png') }}" class="w-full h-full object-cover object-top shrink-0" alt="Astra 6">
                                            </div>
                                            <button class="carousel-prev absolute top-1/2 left-1 lg:left-2 -translate-y-1/2 z-30 w-6 h-6 lg:w-10 lg:h-10 rounded-full bg-white/60 flex items-center justify-center text-[#0f2a55] hover:bg-[#d18f2d] hover:text-white transition-colors shadow-md">
                                                <svg class="w-4 h-4 lg:w-6 lg:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                                            </button>
                                            <button class="carousel-next absolute top-1/2 right-1 lg:right-2 -translate-y-1/2 z-30 w-6 h-6 lg:w-10 lg:h-10 rounded-full bg-white/60 flex items-center justify-center text-[#0f2a55] hover:bg-[#d18f2d] hover:text-white transition-colors shadow-md">
                                                <svg class="w-4 h-4 lg:w-6 lg:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="flex justify-between items-end px-1 lg:px-2">
                                        <div>
                                            <h3 class="text-sm lg:text-2xl font-bold text-[#0f2a55]">Интерактивный лендинг ASTRA</h3>
                                            <p class="text-[10px] lg:text-sm text-slate-600">Сложная покадровая анимация при скролле.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div id="project-2" class="project-slide absolute inset-0 flex items-center justify-center transition-all duration-700 opacity-0 translate-y-10 pointer-events-none">
                                <div class="bg-white/95 backdrop-blur-xl rounded-xl lg:rounded-[2rem] p-3 lg:p-4 shadow-2xl border border-white w-full max-w-[750px]">
                                    <div class="w-full h-[200px] lg:h-[300px] bg-slate-100 rounded-lg lg:rounded-xl overflow-hidden relative mb-3 lg:mb-4">
                                        <div class="absolute top-0 left-0 w-full h-6 lg:h-8 bg-slate-200 flex items-center px-3 lg:px-4 gap-1.5 lg:gap-2 z-20 shadow-sm">
                                            <div class="w-2 h-2 lg:w-3 lg:h-3 rounded-full bg-[#c59b27]"></div>
                                            <div class="w-2 h-2 lg:w-3 lg:h-3 rounded-full bg-[#e5bb73]"></div>
                                            <div class="w-2 h-2 lg:w-3 lg:h-3 rounded-full bg-[#f6ebca]"></div>
                                        </div>
                                        <div class="carousel-container relative w-full h-full pt-6 lg:pt-8 flex overflow-hidden" data-project="2">
                                            <div class="carousel-track flex w-full h-full transition-transform duration-400 ease-in-out">
                                                <img src="{{ asset('images/screenshots/calendar/oct.png') }}" class="w-full h-full object-cover object-top shrink-0" alt="Calendar oct">
                                                <img src="{{ asset('images/screenshots/calendar/jan.png') }}" class="w-full h-full object-cover object-top shrink-0" alt="Calendar jan">
                                                <img src="{{ asset('images/screenshots/calendar/sep.png') }}" class="w-full h-full object-cover object-top shrink-0" alt="Calendar sep">
                                                <img src="{{ asset('images/screenshots/calendar/march.png') }}" class="w-full h-full object-cover object-top shrink-0" alt="Calendar march">
                                                <img src="{{ asset('images/screenshots/calendar/nov.png') }}" class="w-full h-full object-cover object-top shrink-0" alt="Calendar nov">
                                                <img src="{{ asset('images/screenshots/calendar/aug2.png') }}" class="w-full h-full object-cover object-top shrink-0" alt="Calendar aug2">
                                                <img src="{{ asset('images/screenshots/calendar/aug3.png') }}" class="w-full h-full object-cover object-top shrink-0" alt="Calendar aug3">
                                            </div>
                                            <button class="carousel-prev absolute top-1/2 left-1 lg:left-2 -translate-y-1/2 z-30 w-6 h-6 lg:w-10 lg:h-10 rounded-full bg-white/60 flex items-center justify-center text-[#0f2a55] hover:bg-[#d18f2d] hover:text-white transition-colors shadow-md">
                                                <svg class="w-4 h-4 lg:w-6 lg:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                                            </button>
                                            <button class="carousel-next absolute top-1/2 right-1 lg:right-2 -translate-y-1/2 z-30 w-6 h-6 lg:w-10 lg:h-10 rounded-full bg-white/60 flex items-center justify-center text-[#0f2a55] hover:bg-[#d18f2d] hover:text-white transition-colors shadow-md">
                                                <svg class="w-4 h-4 lg:w-6 lg:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="flex justify-between items-end px-1 lg:px-2">
                                        <div>
                                            <h3 class="text-sm lg:text-2xl font-bold text-[#0f2a55]">Календарь-планировщик</h3>
                                            <p class="text-[10px] lg:text-sm text-slate-600">Приложение для планирования задач.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- БЛОК "КАК МЫ БУДЕМ РАБОТАТЬ" -->
                    @php
                        $stageSteps = [
                            ['number' => 1, 'title' => 'Вы оставляете заявку', 'icon' => 'message'],
                            ['number' => 2, 'title' => 'Я предлагаю решение и согласовываю с вами', 'icon' => 'phone'],
                            ['number' => 3, 'title' => 'Утверждаем дизайн, стоимость и сроки', 'icon' => 'handshake'],
                            ['number' => 4, 'title' => 'Вы вносите предоплату', 'icon' => 'receipt'],
                            ['number' => 5, 'title' => 'Показываю результат и функционал', 'icon' => 'laptop'],
                            ['number' => 6, 'title' => 'Согласовываем и вносим правки', 'icon' => 'browser-check'],
                            ['number' => 7, 'title' => 'Вы оплачиваете остаток и получаете сайт', 'icon' => 'check'],
                        ];
                    @endphp

                    <div id="slide-stages" class="absolute inset-0 pt-10 lg:pt-14 pb-3 flex flex-col items-center justify-center px-3 lg:px-6 overflow-hidden transition-all duration-700 opacity-0 translate-y-10 pointer-events-none">
                        <h3 class="text-lg lg:text-3xl font-extrabold text-[#0f2a55] mb-5 lg:mb-8 text-center drop-shadow-sm">Как мы будем работать</h3>

                        <div class="flex w-full max-w-[1120px] flex-col lg:flex-row items-center lg:items-stretch justify-center gap-2 lg:gap-3">
                            @foreach (array_slice($stageSteps, 0, 4) as $step)
                                <div class="relative w-full lg:flex-1 rounded-2xl border border-white/70 bg-white/85 px-3 pb-3 pt-6 shadow-lg backdrop-blur-md flex flex-row items-center gap-3 text-left lg:flex-col lg:items-center lg:px-4 lg:pb-5 lg:pt-10 lg:text-center">
                                    <div class="absolute left-1/2 top-0 flex h-8 w-8 -translate-x-1/2 -translate-y-1/2 items-center justify-center rounded-full border-2 border-white bg-[#d18f2d] text-xs font-extrabold text-white shadow-md lg:h-10 lg:w-10 lg:text-base">{{ $step['number'] }}</div>
                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#d18f2d]/10 text-[#d18f2d] lg:h-14 lg:w-14">
                                        @switch($step['icon'])
                                            @case('message')
                                                <svg class="h-5 w-5 lg:h-7 lg:w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 5.5A2.5 2.5 0 016.5 3h11A2.5 2.5 0 0120 5.5v8A2.5 2.5 0 0117.5 16H12l-4 4v-4H6.5A2.5 2.5 0 014 13.5v-8z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 8.5h8M8 11.5h5"/></svg>
                                                @break
                                            @case('phone')
                                                <svg class="h-5 w-5 lg:h-7 lg:w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z"/></svg>
                                                @break
                                            @case('handshake')
                                                <svg class="h-5 w-5 lg:h-7 lg:w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m11 17 2 2a1 1 0 1 0 3-3"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m14 14 2.5 2.5a1 1 0 1 0 3-3l-3.88-3.88a3 3 0 0 0-4.24 0l-.88.88a1 1 0 1 1-3-3l2.81-2.81a5.79 5.79 0 0 1 7.06-.87l.47.28a2 2 0 0 0 1.42.25L21 4"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m21 3 1 11h-2"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 3 2 14l6.5 6.5a1 1 0 1 0 3-3"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 4h8"/></svg>
                                                @break
                                            @case('receipt')
                                                <svg class="h-5 w-5 lg:h-7 lg:w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 2v20l2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1V2l-2 1-2-1-2 1-2-1-2 1-2-1-2 1Z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 8h-6a2 2 0 1 0 0 4h4a2 2 0 1 1 0 4H8"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 17.5v-11"/></svg>
                                                @break
                                        @endswitch
                                    </div>
                                    <p class="text-xs font-semibold leading-snug text-slate-700 lg:text-sm">{{ $step['title'] }}</p>
                                </div>
                                @if (! $loop->last)
                                    <div class="mb-4 flex shrink-0 items-center justify-center self-center rotate-90 text-[#d18f2d] lg:mb-0 lg:rotate-0" aria-hidden="true">
                                        <svg class="h-5 w-5 lg:h-6 lg:w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>

                    <div id="slide-stages-2" class="absolute inset-0 pt-10 lg:pt-14 pb-3 flex flex-col items-center justify-center px-3 lg:px-6 overflow-hidden transition-all duration-700 opacity-0 translate-y-10 pointer-events-none">
                        <h3 class="text-lg lg:text-3xl font-extrabold text-[#0f2a55] mb-5 lg:mb-8 text-center drop-shadow-sm">Как мы будем работать</h3>

                        <div class="flex w-full max-w-[900px] flex-col lg:flex-row items-center lg:items-stretch justify-center gap-2 lg:gap-4">
                            @foreach (array_slice($stageSteps, 4) as $step)
                                <div class="relative w-full lg:flex-1 rounded-2xl border border-white/70 bg-white/85 px-3 pb-3 pt-6 shadow-lg backdrop-blur-md flex flex-row items-center gap-3 text-left lg:flex-col lg:items-center lg:px-5 lg:pb-6 lg:pt-10 lg:text-center">
                                    <div class="absolute left-1/2 top-0 flex h-8 w-8 -translate-x-1/2 -translate-y-1/2 items-center justify-center rounded-full border-2 border-white bg-[#d18f2d] text-xs font-extrabold text-white shadow-md lg:h-10 lg:w-10 lg:text-base">{{ $step['number'] }}</div>
                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#d18f2d]/10 text-[#d18f2d] lg:h-16 lg:w-16">
                                        @switch($step['icon'])
                                            @case('laptop')
                                                <svg class="h-5 w-5 lg:h-8 lg:w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><rect x="4" y="5" width="16" height="11" rx="1.5" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2 19h20"/><rect x="7" y="8" width="10" height="5" rx="1" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"/><circle cx="9.5" cy="9.8" r="0.8"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7.5 12.7l2.3-1.7 1.8 1.3 1.9-1.7 2.5 2.1"/></svg>
                                                @break
                                            @case('browser-check')
                                                <svg class="h-5 w-5 lg:h-8 lg:w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 9h18"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 7h.01M10 7h.01"/><circle cx="12" cy="15" r="3" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M10.5 15l1 1 2-2"/></svg>
                                                @break
                                            @case('check')
                                                <svg class="h-5 w-5 lg:h-8 lg:w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 12l2.5 2.5L16 9"/></svg>
                                                @break
                                        @endswitch
                                    </div>
                                    <p class="text-xs font-semibold leading-snug text-slate-700 lg:text-sm">{{ $step['title'] }}</p>
                                </div>
                                @if (! $loop->last)
                                    <div class="mb-4 flex shrink-0 items-center justify-center self-center rotate-90 text-[#d18f2d] lg:mb-0 lg:rotate-0" aria-hidden="true">
                                        <svg class="h-5 w-5 lg:h-6 lg:w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>

                    <div id="slide-contacts" class="absolute inset-0 pt-14 lg:pt-24 pb-4 flex flex-col items-center justify-center px-4 lg:px-6 overflow-y-auto transition-all duration-700 opacity-0 translate-y-10 pointer-events-none">
                        <h3 class="text-2xl sm:text-4xl lg:text-5xl font-extrabold text-[#0f2a55] mb-3 lg:mb-8 text-center drop-shadow-sm">Готовы обсудить проект?</h3>
                        <p class="text-xs sm:text-sm lg:text-lg text-slate-700 mb-4 lg:mb-10 text-center max-w-lg font-medium">Оставьте заявку на консультацию, и я перезвоню в ближайшее время.</p>

                        <livewire:callback-form />

                        <p class="text-[11px] sm:text-sm lg:text-base text-slate-700 mt-6 lg:mt-12 mb-4 lg:mb-8 text-center max-w-md font-medium">или напишите мне в удобный мессенджер. Отвечу на все вопросы и предложу лучшее решение</p>
                        <a href="https://vk.ru/club242088678" target="_blank"
                           class="inline-flex items-center gap-2 px-5 py-2.5 lg:px-8 lg:py-4 rounded-full bg-gradient-to-r from-[#e5bb73] to-[#d18f2d] hover:from-[#f6ebca] hover:to-[#b08951] text-[#0f2a55] font-bold text-xs lg:text-lg shadow-[0_0_30px_rgba(229,187,115,0.5)] hover:shadow-[0_0_40px_rgba(229,187,115,0.8)] hover:scale-105 transition-all duration-300 mb-6 lg:mb-10">
                            Написать в ВК
                            <svg class="w-4 h-4 lg:w-5 lg:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </a>
                        <div class="flex items-center gap-6 lg:gap-10">
                            <a href="https://t.me/Jenny_Doe" target="_blank" title="Telegram" class="transition-transform duration-200 hover:scale-125">
                                <img src="{{ asset('images/networks/telegram.png') }}" class="w-8 h-8 lg:w-10 lg:h-10 opacity-80 hover:opacity-100 drop-shadow-md" alt="Telegram">
                            </a>
                            <a href="https://max.ru/u/f9LHodD0cOK5E08_341IUeGWGIZaW7UNAyYN9ELdq4aKM2jZBUaXw3hu9VM" target="_blank" title="MAX" class="transition-transform duration-200 hover:scale-125">
                                <img src="{{ asset('images/networks/max.png') }}" class="w-8 h-8 lg:w-10 lg:h-10 opacity-80 hover:opacity-100 drop-shadow-md" alt="MAX">
                            </a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
</x-landing-layout>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const screen1 = document.getElementById('screen-1');
    const screen2 = document.getElementById('screen-2');
    const screen3 = document.getElementById('screen-3');
    const screen4 = document.getElementById('screen-4');
    const screen5 = document.getElementById('screen-5');

    document.querySelectorAll('img').forEach(img => {
        img.decoding = 'async';
        if (!img.closest('#screen-1')) img.loading = 'lazy';
    });

    const heroText = document.getElementById('hero-text');
    const heroPhoto = document.getElementById('hero-photo');
    const advantagesBlock = document.getElementById('advantages-block');
    const advRow1 = document.getElementById('adv-row-1');
    const advRow2 = document.getElementById('adv-row-2');

    const birdContent = document.getElementById('bird-content');
    const oceanTitle = document.getElementById('ocean-title');
    const oceanCards = document.getElementById('ocean-cards');
    const oceanVideo = document.getElementById('ocean-video');

    const slideCarousel = document.getElementById('slide-carousel');
    const slideStages = document.getElementById('slide-stages');
    const slideStagesSecond = document.getElementById('slide-stages-2');
    const slideContacts = document.getElementById('slide-contacts');
    const projects = [
        document.getElementById('project-arbuz'),
        document.getElementById('project-0'),
        document.getElementById('project-1'),
        document.getElementById('project-2')
    ];

    const birdA = document.getElementById('bird-frame-a');
    const birdB = document.getElementById('bird-frame-b');
    const birdContainer = birdA.parentElement;
    const birdFrames = Array.from({ length: 41 }, (_, i) => `{{ asset('images/bird') }}/${i + 1}.png`);

    let currentFrameIndex = 0;
    let isLayerAActive = true;
    let birdRafId = null;
    let birdProgress = 0;
    let isBirdFlying = false;
    let birdFramesLoaded = false;
    let birdPreloadPromise = null;

    const preloadBirdFrames = () => {
        if (!birdPreloadPromise) {
            birdPreloadPromise = Promise.all(birdFrames.map(src => new Promise(resolve => {
                const img = new Image();
                img.onload = () => { (img.decode ? img.decode() : Promise.resolve()).catch(() => {}).finally(resolve); };
                img.onerror = resolve;
                img.src = src;
            })));
        }
        return birdPreloadPromise;
    };

    const ensureBirdFramesLoaded = () => {
        if (birdFramesLoaded) return;
        preloadBirdFrames().then(() => { birdFramesLoaded = true; });
    };

    const flyBird = () => {
        if (!isBirdFlying) return;
        birdProgress += 0.008;
        if (birdProgress >= 1) {
            birdProgress = 1;
            isBirdFlying = false;
            birdA.src = birdFrames[birdFrames.length - 1];
            birdA.style.opacity = '1'; birdB.style.opacity = '0';
            birdContainer.style.opacity = '0';
            return;
        }
        const totalFrames = birdFrames.length;
        const targetIndex = Math.min(Math.floor(birdProgress * totalFrames), totalFrames - 1);
        if (targetIndex !== currentFrameIndex && targetIndex >= 0) {
            const nextIndex = Math.min(targetIndex + 1, totalFrames - 1);
            const showLayer = isLayerAActive ? birdB : birdA;
            const hideLayer = isLayerAActive ? birdA : birdB;
            if (Number(showLayer.dataset.frameIndex) !== targetIndex) {
                showLayer.dataset.frameIndex = targetIndex;
                showLayer.src = birdFrames[targetIndex];
            }
            showLayer.style.opacity = '1'; hideLayer.style.opacity = '0';
            hideLayer.dataset.frameIndex = nextIndex;
            hideLayer.src = birdFrames[nextIndex];
            isLayerAActive = !isLayerAActive; currentFrameIndex = targetIndex;
        }
        birdRafId = requestAnimationFrame(flyBird);
    };

    const startBirdFlight = () => {
        if (!birdContainer) return;
        const run = () => {
            cancelAnimationFrame(birdRafId);
            birdContainer.style.opacity = '1';
            isBirdFlying = true;
            birdProgress = 0;
            currentFrameIndex = 0;
            birdA.dataset.frameIndex = 0;
            birdA.src = birdFrames[0];
            birdB.dataset.frameIndex = Math.min(1, birdFrames.length - 1);
            birdB.src = birdFrames[birdB.dataset.frameIndex];
            birdA.style.opacity = '1'; birdB.style.opacity = '0'; isLayerAActive = true;
            flyBird();
        };
        if (birdFramesLoaded) run();
        else preloadBirdFrames().then(() => { birdFramesLoaded = true; run(); });
    };

    const stopBirdFlight = () => { isBirdFlying = false; cancelAnimationFrame(birdRafId); };

    let currentState = 0;
    let isAnimating = false;
    let instantNav = false;
    let currentProject = 0;

    const lockFor = (ms) => {
        isAnimating = true;
        setTimeout(() => { isAnimating = false; }, ms);
    };

    const scrollDown = () => {
        if (isAnimating && !instantNav) return;

        if (currentState === 0) {
            isAnimating = true;
            heroText.classList.add('opacity-0', 'translate-y-10'); heroText.classList.remove('opacity-100');
            if (window.innerWidth < 1024 && heroPhoto) heroPhoto.style.opacity = '0';
            advantagesBlock.classList.remove('opacity-0', 'pointer-events-none', 'translate-y-10');
            advantagesBlock.classList.add('opacity-100', 'pointer-events-auto', 'translate-y-0');
            advRow1.classList.remove('hidden'); advRow1.classList.add('grid');
            if (window.innerWidth < 1024) { advRow2.classList.add('hidden'); advRow2.classList.remove('grid'); }
            else { advRow2.classList.remove('hidden'); advRow2.classList.add('grid'); }
            ensureBirdFramesLoaded();
            currentState = 1; lockFor(800);
        }
        else if (currentState === 1) {
            if (window.innerWidth < 1024) {
                isAnimating = true;
                advRow1.classList.add('hidden'); advRow1.classList.remove('grid');
                advRow2.classList.remove('hidden'); advRow2.classList.add('grid');
                currentState = 2; lockFor(800);
            } else {
                isAnimating = true;
                screen1.classList.add('opacity-0', 'pointer-events-none'); screen2.classList.remove('opacity-0', 'pointer-events-none');
                currentState = 3;
                startBirdFlight();
                setTimeout(() => {
                    birdContent.classList.remove('opacity-0', 'translate-y-10');
                    birdContent.classList.add('opacity-100', 'translate-y-0');
                }, 800);
                lockFor(800);
            }
        }
        else if (currentState === 2) {
            isAnimating = true;
            screen1.classList.add('opacity-0', 'pointer-events-none'); screen2.classList.remove('opacity-0', 'pointer-events-none');
            currentState = 3;
            startBirdFlight();
            setTimeout(() => {
                birdContent.classList.remove('opacity-0', 'translate-y-10');
                birdContent.classList.add('opacity-100', 'translate-y-0');
            }, 800);
            lockFor(800);
        }
        else if (currentState === 3) {
            isAnimating = true;
            screen2.classList.add('opacity-0', 'pointer-events-none'); screen3.classList.remove('opacity-0', 'pointer-events-none');
            birdContent.classList.add('opacity-0', 'translate-y-10'); birdContent.classList.remove('opacity-100', 'translate-y-0');
            if (oceanVideo) oceanVideo.play();
            oceanTitle.classList.remove('opacity-0', 'translate-y-10'); oceanTitle.classList.add('opacity-100', 'translate-y-0');
            currentState = 4; lockFor(800);
        }
        else if (currentState === 4) {
            isAnimating = true;
            oceanTitle.classList.add('opacity-0', 'translate-y-10'); oceanTitle.classList.remove('opacity-100', 'translate-y-0');
            oceanCards.classList.remove('opacity-0', 'translate-y-10'); oceanCards.classList.add('opacity-100', 'translate-y-0');
            currentState = 5; lockFor(800);
        }
        else if (currentState === 5) {
            isAnimating = true;
            screen3.classList.add('opacity-0', 'pointer-events-none'); screen4.classList.remove('opacity-0', 'pointer-events-none');
            if (oceanVideo) oceanVideo.pause();
            currentState = 6; lockFor(800);
        }
        else if (currentState === 6) {
            isAnimating = true;
            screen4.classList.add('opacity-0', 'pointer-events-none'); screen5.classList.remove('opacity-0', 'pointer-events-none');
            slideCarousel.classList.remove('opacity-0', 'translate-y-10', 'pointer-events-none');
            slideCarousel.classList.add('opacity-100', 'translate-y-0');
            currentState = 7; lockFor(800);
        }
        else if (currentState === 7) {
            if (currentProject < projects.length - 1) {
                isAnimating = true;
                projects[currentProject].classList.add('opacity-0', 'translate-y-10', 'pointer-events-none');
                projects[currentProject].classList.remove('opacity-100', 'translate-y-0');
                currentProject++;
                projects[currentProject].classList.remove('opacity-0', 'translate-y-10', 'pointer-events-none');
                projects[currentProject].classList.add('opacity-100', 'translate-y-0');
                lockFor(800);
            } else {
                isAnimating = true;
                slideCarousel.classList.add('opacity-0', 'translate-y-10', 'pointer-events-none'); slideCarousel.classList.remove('opacity-100', 'translate-y-0');
                slideStages.classList.remove('opacity-0', 'translate-y-10', 'pointer-events-none'); slideStages.classList.add('opacity-100', 'translate-y-0');
                currentState = 8; lockFor(800);
            }
        }
        else if (currentState === 8) {
            isAnimating = true;
            slideStages.classList.add('opacity-0', 'translate-y-10', 'pointer-events-none'); slideStages.classList.remove('opacity-100', 'translate-y-0');
            slideStagesSecond.classList.remove('opacity-0', 'translate-y-10', 'pointer-events-none'); slideStagesSecond.classList.add('opacity-100', 'translate-y-0');
            currentState = 9; lockFor(800);
        }
        else if (currentState === 9) {
            isAnimating = true;
            slideStagesSecond.classList.add('opacity-0', 'translate-y-10', 'pointer-events-none'); slideStagesSecond.classList.remove('opacity-100', 'translate-y-0');
            slideContacts.classList.remove('opacity-0', 'translate-y-10', 'pointer-events-none'); slideContacts.classList.add('opacity-100', 'translate-y-0');
            currentState = 10; lockFor(800);
        }
    };

    const scrollUp = () => {
        if (isAnimating && !instantNav) return;

        if (currentState === 10) {
            isAnimating = true;
            slideStagesSecond.classList.remove('opacity-0', 'translate-y-10', 'pointer-events-none'); slideStagesSecond.classList.add('opacity-100', 'translate-y-0');
            slideContacts.classList.add('opacity-0', 'translate-y-10', 'pointer-events-none'); slideContacts.classList.remove('opacity-100', 'translate-y-0');
            currentState = 9; lockFor(800);
        }
        else if (currentState === 9) {
            isAnimating = true;
            slideStages.classList.remove('opacity-0', 'translate-y-10', 'pointer-events-none'); slideStages.classList.add('opacity-100', 'translate-y-0');
            slideStagesSecond.classList.add('opacity-0', 'translate-y-10', 'pointer-events-none'); slideStagesSecond.classList.remove('opacity-100', 'translate-y-0');
            currentState = 8; lockFor(800);
        }
        else if (currentState === 8) {
            isAnimating = true;
            slideCarousel.classList.remove('opacity-0', 'translate-y-10', 'pointer-events-none'); slideCarousel.classList.add('opacity-100', 'translate-y-0');
            slideStages.classList.add('opacity-0', 'translate-y-10', 'pointer-events-none'); slideStages.classList.remove('opacity-100', 'translate-y-0');
            currentState = 7; lockFor(800);
        }
        else if (currentState === 7) {
            if (currentProject > 0) {
                isAnimating = true;
                projects[currentProject].classList.add('opacity-0', 'translate-y-10', 'pointer-events-none');
                projects[currentProject].classList.remove('opacity-100', 'translate-y-0');
                currentProject--;
                projects[currentProject].classList.remove('opacity-0', 'translate-y-10', 'pointer-events-none');
                projects[currentProject].classList.add('opacity-100', 'translate-y-0');
                lockFor(800);
            } else {
                isAnimating = true;
                screen4.classList.remove('opacity-0', 'pointer-events-none'); screen5.classList.add('opacity-0', 'pointer-events-none');
                slideCarousel.classList.add('opacity-0', 'translate-y-10', 'pointer-events-none'); slideCarousel.classList.remove('opacity-100', 'translate-y-0');
                currentState = 6; lockFor(800);
            }
        }
        else if (currentState === 6) {
            isAnimating = true;
            screen3.classList.remove('opacity-0', 'pointer-events-none'); screen4.classList.add('opacity-0', 'pointer-events-none');
            if (oceanVideo) oceanVideo.play();
            currentState = 5; lockFor(800);
        }
        else if (currentState === 5) {
            isAnimating = true;
            oceanTitle.classList.remove('opacity-0', 'translate-y-10'); oceanTitle.classList.add('opacity-100', 'translate-y-0');
            oceanCards.classList.add('opacity-0', 'translate-y-10'); oceanCards.classList.remove('opacity-100', 'translate-y-0');
            currentState = 4; lockFor(800);
        }
        else if (currentState === 4) {
            isAnimating = true;
            screen2.classList.remove('opacity-0', 'pointer-events-none'); screen3.classList.add('opacity-0', 'pointer-events-none');
            oceanTitle.classList.add('opacity-0', 'translate-y-10'); oceanTitle.classList.remove('opacity-100', 'translate-y-0');
            if (oceanVideo) oceanVideo.pause();
            startBirdFlight();
            setTimeout(() => {
                birdContent.classList.remove('opacity-0', 'translate-y-10');
                birdContent.classList.add('opacity-100', 'translate-y-0');
            }, 200);
            currentState = 3; lockFor(800);
        }
        else if (currentState === 3) {
            isAnimating = true;
            screen1.classList.remove('opacity-0', 'pointer-events-none'); screen2.classList.add('opacity-0', 'pointer-events-none');
            birdContent.classList.add('opacity-0', 'translate-y-10'); birdContent.classList.remove('opacity-100', 'translate-y-0');
            stopBirdFlight();
            if (window.innerWidth < 1024) {
                advRow1.classList.add('hidden'); advRow1.classList.remove('grid');
                advRow2.classList.remove('hidden'); advRow2.classList.add('grid');
                currentState = 2;
            } else {
                advRow1.classList.remove('hidden'); advRow1.classList.add('grid');
                advRow2.classList.remove('hidden'); advRow2.classList.add('grid');
                currentState = 1;
            }
            lockFor(800);
        }
        else if (currentState === 2) {
            isAnimating = true;
            advRow1.classList.remove('hidden'); advRow1.classList.add('grid');
            advRow2.classList.add('hidden'); advRow2.classList.remove('grid');
            currentState = 1; lockFor(800);
        }
        else if (currentState === 1) {
            isAnimating = true;
            heroText.classList.remove('opacity-0', 'translate-y-10'); heroText.classList.add('opacity-100');
            if (heroPhoto) heroPhoto.style.opacity = '1';
            advantagesBlock.classList.add('opacity-0', 'pointer-events-none', 'translate-y-10'); advantagesBlock.classList.remove('opacity-100', 'pointer-events-auto', 'translate-y-0');
            currentState = 0; lockFor(800);
        }
    };

    const jumpToState = (target) => {
        if (target === currentState || instantNav) return;
        instantNav = true;
        const mc = document.getElementById('main-container');
        mc.classList.add('nav-jump');
        const step = () => {
            if (currentState < target) scrollDown();
            else if (currentState > target) scrollUp();
            if (currentState === target) {
                setTimeout(() => {
                    instantNav = false;
                    mc.classList.remove('nav-jump');
                }, 750);
                return;
            }
            setTimeout(step, 60);
        };
        step();
    };

    const navTargets = { advantages: 1, ocean: 4, portfolio: 7, stages: 8 };
    document.querySelectorAll('.nav-link[data-target]').forEach((link) => {
        link.addEventListener('click', (e) => {
            e.preventDefault();
            const target = navTargets[link.dataset.target];
            if (target !== undefined) jumpToState(target);
        });
    });

    window.addEventListener('wheel', (e) => {
        if (window.innerWidth >= 1024) {
            if (e.deltaY > 0) scrollDown();
            else if (e.deltaY < 0) scrollUp();
        }
    }, { passive: false });

    const container = document.getElementById('main-container');
    let touchStartY = 0;
    let touchStartX = 0;
    let touchLock = false;

    container.addEventListener('touchstart', (e) => {
        if (window.innerWidth >= 1024) return;
        const t = e.touches[0];
        touchStartY = t.clientY;
        touchStartX = t.clientX;
        touchLock = false;
    }, { passive: true });

    container.addEventListener('touchmove', (e) => {
        if (window.innerWidth >= 1024 || touchLock) return;
        const t = e.touches[0];
        const deltaY = touchStartY - t.clientY;
        const deltaX = touchStartX - t.clientX;

        if (Math.abs(deltaX) > Math.abs(deltaY)) return;

        if (Math.abs(deltaY) > 50) {
            touchLock = true;
            if (deltaY > 0) scrollDown();
            else scrollUp();
            setTimeout(() => { touchLock = false; }, 450);
        }
    }, { passive: true });

    container.addEventListener('touchend', (e) => {
        if (window.innerWidth >= 1024) return;
        if (touchLock) return;
        const t = e.changedTouches[0];
        const deltaY = touchStartY - t.clientY;
        const deltaX = touchStartX - t.clientX;

        if (Math.abs(deltaX) > Math.abs(deltaY)) return;

        if (Math.abs(deltaY) > 50) {
            touchLock = true;
            if (deltaY > 0) scrollDown();
            else scrollUp();
            setTimeout(() => { touchLock = false; }, 450);
        }
    }, { passive: true });

    document.querySelectorAll('.carousel-container').forEach(container => {
        let currentIndex = 0;
        const track = container.querySelector('.carousel-track');
        const images = track.querySelectorAll('img');
        const prevBtn = container.querySelector('.carousel-prev');
        const nextBtn = container.querySelector('.carousel-next');
        const updateCarousel = () => { track.style.transform = `translateX(-${currentIndex * 100}%)`; };
        nextBtn.addEventListener('click', (e) => { e.stopPropagation(); currentIndex = (currentIndex + 1) % images.length; updateCarousel(); });
        prevBtn.addEventListener('click', (e) => { e.stopPropagation(); currentIndex = (currentIndex - 1 + images.length) % images.length; updateCarousel(); });
        let touchStartX = 0, touchEndX = 0;
        container.addEventListener('touchstart', (e) => { touchStartX = e.changedTouches[0].screenX; }, { passive: true });
        container.addEventListener('touchend', (e) => { touchEndX = e.changedTouches[0].screenX; handleSwipe(); }, { passive: true });
        const handleSwipe = () => {
            if (touchEndX < touchStartX - 50) { currentIndex = (currentIndex + 1) % images.length; updateCarousel(); }
            if (touchEndX > touchStartX + 50) { currentIndex = (currentIndex - 1 + images.length) % images.length; updateCarousel(); }
        };
    });

    window.maskPhoneInput = (el) => {
        if (el.value === '') {
            return;
        }
        let d = el.value.replace(/\D/g, '');
        if (d.startsWith('8')) d = '7' + d.slice(1);
        if (d.startsWith('7')) d = d.slice(1);
        d = d.slice(0, 10);
        const pad = (s, n) => s + '_'.repeat(Math.max(0, n - s.length));
        el.value = '+7(' + pad(d.slice(0, 3), 3) + ')' + pad(d.slice(3, 6), 3) + '-' + pad(d.slice(6, 8), 2) + '-' + pad(d.slice(8, 10), 2);
        const n = d.length;
        const caret = n === 0 ? 3 : n <= 3 ? 3 + n : n <= 6 ? 7 + (n - 3) : n <= 8 ? 11 + (n - 6) : 14 + (n - 8);
        try { el.setSelectionRange(caret, caret); } catch (e) {}
    };

    let lastTime = 0;
    const throttleDelay = 30;
    document.addEventListener('mousemove', (e) => {
        const now = Date.now(); if (now - lastTime < throttleDelay) return; lastTime = now; createBubble(e.clientX, e.clientY);
    });
    document.addEventListener('touchmove', (e) => {
        const now = Date.now(); if (now - lastTime < throttleDelay) return; lastTime = now; const touch = e.touches[0]; createBubble(touch.clientX, touch.clientY);
    }, { passive: true });
    function createBubble(x, y) {
        const bubble = document.createElement('div'); bubble.classList.add('cursor-bubble');
        const size = Math.random() * 10 + 5; bubble.style.width = `${size}px`; bubble.style.height = `${size}px`;
        bubble.style.left = `${x - size / 2}px`; bubble.style.top = `${y - size / 2}px`;
        document.body.appendChild(bubble); setTimeout(() => { bubble.remove(); }, 1500);
    }
});
</script>

<style>
    #main-container.nav-jump * {
        transition: none !important;
    }
    .cursor-bubble {
        position: fixed; pointer-events: none; border-radius: 50%;
        background: radial-gradient(circle at 30% 30%, rgba(255, 255, 255, 0.9), rgba(212, 175, 55, 0.4) 60%, rgba(212, 175, 55, 0) 100%);
        box-shadow: 0 0 10px rgba(246, 235, 202, 0.5); z-index: 9999;
        animation: bubbleFloat 1.5s ease-out forwards;
    }
    @keyframes bubbleFloat {
        0% { transform: translateY(0) scale(1); opacity: 1; }
        100% { transform: translateY(-30px) scale(0.5); opacity: 0; }
    }
</style>