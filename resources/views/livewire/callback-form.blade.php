<div class="w-full max-w-md mx-auto">
    @if ($sent)
        <div class="bg-white/90 backdrop-blur-xl border border-white/60 rounded-2xl px-5 py-4 text-center shadow-lg">
            <p class="text-sm lg:text-base font-bold text-[#0f2a55]">Заявка отправлена!</p>
            <p class="text-xs lg:text-sm text-slate-600 mt-1">Я свяжусь с вами в ближайшее время.</p>
            <button type="button" wire:click="resetForm" class="mt-2 text-xs lg:text-sm text-[#d18f2d] font-semibold hover:text-[#b08951] transition">Отправить ещё одну заявку</button>
        </div>
    @else
        <form wire:submit="submit" class="flex flex-col gap-2">
            <div class="flex flex-col sm:flex-row gap-2">
                <input
                    type="text"
                    wire:model="name"
                    placeholder="Имя"
                    autocomplete="name"
                    class="w-full sm:flex-1 bg-white/80 backdrop-blur-md border border-white/60 rounded-xl px-4 py-2.5 text-sm lg:text-base text-slate-700 placeholder:text-slate-400 shadow-lg focus:outline-none focus:ring-2 focus:ring-[#d18f2d]/60 focus:border-[#d18f2d]/60 transition"
                >
                <input
                    type="tel"
                    wire:model="phone"
                    placeholder="+7(999)999-99-99"
                    inputmode="tel"
                    autocomplete="tel"
                    onfocus="if (!this.value) { this.value = '+7(___)___-__-__'; try { this.setSelectionRange(3, 3); } catch (e) {} }"
                    oninput="window.maskPhoneInput && window.maskPhoneInput(this)"
                    class="w-full sm:flex-[1.4] bg-white/80 backdrop-blur-md border border-white/60 rounded-xl px-4 py-2.5 text-sm lg:text-base text-slate-700 placeholder:text-slate-400 shadow-lg focus:outline-none focus:ring-2 focus:ring-[#d18f2d]/60 focus:border-[#d18f2d]/60 transition"
                >
            </div>

            <label class="flex items-start gap-2 text-left cursor-pointer select-none">
                <input
                    type="checkbox"
                    wire:model.live="consent"
                    class="mt-0.5 w-4 h-4 shrink-0 rounded border-white/60 bg-white/80 text-[#d18f2d] focus:ring-[#d18f2d]/60 focus:ring-offset-0 accent-[#d18f2d]"
                >
                <span class="text-[11px] lg:text-sm text-slate-600 leading-snug font-medium">
                    Я согласен с <a href="{{ route('privacy') }}" target="_blank" class="text-[#d18f2d] underline hover:text-[#b08951] transition">политикой обработки персональных данных</a>
                </span>
            </label>
            @error('consent')
                <p class="text-xs text-red-500 font-medium">Необходимо согласие на обработку персональных данных</p>
            @enderror

            @error('name')
                <p class="text-xs text-red-500 font-medium">{{ $message }}</p>
            @enderror
            @error('phone')
                <p class="text-xs text-red-500 font-medium">{{ $message }}</p>
            @enderror

            <button
                type="submit"
                @disabled(! $consent)
                wire:loading.attr="disabled"
                wire:target="submit"
                class="w-full lg:mt-6 inline-flex items-center justify-center gap-2 px-6 py-2.5 lg:py-3 rounded-full bg-gradient-to-br from-[#e5bb73] to-[#e1ab62] hover:from-[#f6ebca] hover:to-[#b08951] text-slate-800 font-bold text-sm lg:text-base shadow-[0_0_30px_rgba(229,187,115,0.6)] hover:shadow-[0_0_40px_rgba(229,187,115,0.8)] hover:scale-[1.02] transition-all duration-300 disabled:opacity-60"
            >
                <span wire:loading.remove wire:target="submit">Отправить заявку</span>
                <span wire:loading wire:target="submit">Отправляю...</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
            </button>
        </form>
    @endif
</div>
