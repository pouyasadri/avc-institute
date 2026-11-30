{{-- Language Switcher Component --}}
@props(['desktop' => false])

@php
    $urlBuilder = app(\App\Services\LocaleSwitcherUrlBuilder::class);
@endphp

@if($desktop)
    {{-- Desktop Language Switcher --}}
    <div class="desktop-language-switcher">
        <div class="dropdown">
            <button class="lang-dropdown-toggle" type="button" aria-label="{{ __('layout.language') }}">
                <i class='bx bx-globe'></i>
                {{ strtoupper(app()->getLocale()) }}
                <i class='bx bx-chevron-down'></i>
            </button>
            <div class="lang-dropdown-menu">
                @foreach(config('seo.locales') as $localeCode => $localeData)
                    <a href="{{ $urlBuilder->urlForLocale($localeCode) }}" class="{{ app()->getLocale() === $localeCode ? 'active' : '' }}">
                        {{ $localeData['name'] }}
                    </a>
                @endforeach
            </div>
        </div>
    </div>
@else
    {{-- Mobile Language Switcher --}}
    <div class="mobile-language-switcher">
        <span class="language-label">{{ __('layout.language') }}</span>
        <div class="language-buttons">
            @foreach(config('seo.locales') as $localeCode => $localeData)
                <a href="{{ $urlBuilder->urlForLocale($localeCode) }}" class="lang-btn {{ app()->getLocale() === $localeCode ? 'active' : '' }}">
                    {{ $localeData['name'] }}
                </a>
            @endforeach
        </div>
    </div>
@endif
