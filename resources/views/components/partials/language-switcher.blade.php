<div
    class="inline-flex rounded-lg border border-gray-300 dark:border-gray-700 p-1 text-xs bg-gray-100/70 dark:bg-gray-800/70 shadow-sm backdrop-blur-sm">
    @foreach (LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
        <a href="{{ LaravelLocalization::getLocalizedURL($localeCode, null, [], true) }}" rel="alternate"
            hreflang="{{ $localeCode }}"
            class="relative px-2 py-1.5 rounded-md transition-all duration-300 ease-out
                {{ $localeCode === app()->getLocale()
                    ? 'bg-white dark:bg-gray-700 text-accent font-medium shadow-sm dark:shadow-gray-900/30 z-10'
                    : 'text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white hover:bg-gray-200/50 dark:hover:bg-gray-700/50' }}">
            @if ($localeCode === app()->getLocale())
                <span class="absolute inset-0 rounded-md bg-accent/5 animate-pulse"></span>
            @endif
            <span class="relative">{{ strtoupper($localeCode) }}</span>
        </a>
    @endforeach
</div>
