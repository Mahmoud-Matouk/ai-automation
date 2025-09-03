{{-- @if (app()->environment('production')) --}}
    {{-- @if (config('site.marketing.gtm_id') && config('site.marketing.gtm_id') != '') --}}
        <script data-navigate-track>
            (function(w, d, s, l, i) {
                w[l] = w[l] || [];
                w[l].push({
                    'gtm.start': new Date().getTime(),
                    event: 'gtm.js'
                });
                var f = d.getElementsByTagName(s)[0],
                    j = d.createElement(s),
                    dl = l != 'dataLayer' ? '&l=' + l : '';
                j.async = true;
                j.src =
                    'https://www.googletagmanager.com/gtm.js?id=' + i + dl;
                f.parentNode.insertBefore(j, f);
            })(window, document, 'script', 'dataLayer', '{{ config('site.marketing.gtm_id') }}');
        </script>
    {{-- @endif --}}
{{-- @endif --}}
