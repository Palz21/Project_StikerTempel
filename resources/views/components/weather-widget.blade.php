@props([
    'variant' => 'public',
])

<div
    data-ca-weather
    class="ca-weather ca-weather-{{ $variant }}"
    aria-label="Informasi cuaca lokal Sidoarjo"
>
    <div class="ca-weather-icon-wrap" data-weather-glow="sunny">
        <svg class="ca-weather-svg" data-weather-svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="12" cy="12" r="4" />
            <path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41" />
        </svg>
    </div>

    <div class="ca-weather-body">
        <div class="ca-weather-top">
            <span class="ca-weather-temp mono" data-weather-temp>30°C</span>
            <span class="ca-weather-cond" data-weather-cond>Cerah Berawan</span>
        </div>
        <div class="ca-weather-meta">
            <span>Sidoarjo, ID</span>
            <span style="opacity:0.45;" aria-hidden="true">|</span>
            <span class="mono" data-weather-extra>72% Lembap</span>
            <span style="opacity:0.45;" aria-hidden="true">|</span>
            <span class="mono" data-weather-clock>WIB</span>
        </div>
    </div>
</div>

@once
    <style>
        .ca-weather {
            position: relative;
            overflow: hidden;
            display: inline-flex;
            align-items: center;
            gap: 11px;
            padding: 8px 14px;
            border-radius: 14px;
            background: rgba(255, 255, 255, 0.78);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border: 1.5px solid rgba(2, 132, 199, 0.24);
            box-shadow:
                0 8px 22px -12px rgba(2, 132, 199, 0.26),
                inset 0 1px 0 rgba(255, 255, 255, 0.92);
            transition: transform 420ms cubic-bezier(0.34, 1.56, 0.64, 1), border-color 220ms ease;
        }
        .ca-weather:hover {
            transform: translateY(-2px);
            border-color: rgba(2, 132, 199, 0.42);
        }
        .dark .ca-weather-admin {
            background: rgba(17, 28, 48, 0.80);
            border-color: rgba(56, 189, 248, 0.34);
            box-shadow: 0 8px 24px -12px rgba(0, 0, 0, 0.48);
        }
        .ca-weather-icon-wrap {
            width: 36px;
            height: 36px;
            border-radius: 11px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
            color: #d97706;
            box-shadow: 0 4px 12px -4px rgba(217, 119, 6, 0.38);
        }
        .ca-weather-icon-wrap[data-weather-glow="cloudy"] {
            background: linear-gradient(135deg, #e0f2fe 0%, #bae6fd 100%);
            color: #0284c7;
            box-shadow: 0 4px 12px -4px rgba(2, 132, 199, 0.34);
        }
        .ca-weather-icon-wrap[data-weather-glow="rain"] {
            background: linear-gradient(135deg, #cffafe 0%, #a5f3fc 100%);
            color: #0369a1;
            box-shadow: 0 4px 12px -4px rgba(3, 105, 161, 0.36);
        }
        .ca-weather-svg {
            width: 20px;
            height: 20px;
        }
        .ca-weather-body {
            display: flex;
            flex-direction: column;
            min-width: 0;
            line-height: 1.2;
        }
        .ca-weather-top {
            display: flex;
            align-items: baseline;
            gap: 7px;
        }
        .ca-weather-temp {
            font-size: 16px;
            font-weight: 700;
            color: #0f172a;
            letter-spacing: -0.02em;
        }
        .dark .ca-weather-admin .ca-weather-temp {
            color: #f1f5f9;
        }
        .ca-weather-cond {
            font-size: 12px;
            font-weight: 600;
            color: #0369a1;
            white-space: nowrap;
        }
        .dark .ca-weather-admin .ca-weather-cond {
            color: #7dd3fc;
        }
        .ca-weather-meta {
            margin-top: 3px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 5px;
            font-size: 11px;
            font-weight: 500;
            color: #334155;
            white-space: nowrap;
        }
        .dark .ca-weather-admin .ca-weather-meta {
            color: #e2e8f0;
        }
    </style>

    <script data-navigate-once>
        (function () {
            const CACHE_KEY = 'ca_sidoarjo_weather_v1';
            const CACHE_TTL_MS = 15 * 60 * 1000;

            const describeCode = (code) => {
                if (code === 0) return { label: 'Cerah', type: 'sunny' };
                if (code === 1 || code === 2) return { label: 'Cerah Berawan', type: 'sunny' };
                if (code === 3) return { label: 'Berawan', type: 'cloudy' };
                if (code === 45 || code === 48) return { label: 'Berkabut', type: 'cloudy' };
                if ((code >= 51 && code <= 67) || (code >= 80 && code <= 82)) {
                    return { label: code >= 63 ? 'Hujan Deras' : 'Hujan Ringan', type: 'rain' };
                }
                if (code >= 95) return { label: 'Badai Petir', type: 'rain' };
                return { label: 'Cerah Berawan', type: 'cloudy' };
            };

            const iconMarkup = (type) => {
                if (type === 'rain') {
                    return '<path d="M4 14.899A7 7 0 1 1 15.71 8h1.79a4.5 4.5 0 0 1 2.5 8.242" /><path d="M8 19v2M12 17v4M16 19v2" />';
                }
                if (type === 'cloudy') {
                    return '<path d="M17.5 19H9a7 7 0 1 1 6.71-9h1.79a4.5 4.5 0 1 1 0 9Z" />';
                }
                return '<circle cx="12" cy="12" r="4" /><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41" />';
            };

            const formatWibTime = () => {
                try {
                    const fmt = new Intl.DateTimeFormat('id-ID', {
                        timeZone: 'Asia/Jakarta',
                        hour: '2-digit',
                        minute: '2-digit',
                        hour12: false,
                    });
                    return fmt.format(new Date()).replace(':', '.') + ' WIB';
                } catch (_) {
                    return 'WIB';
                }
            };

            const applyWeatherToWidgets = (data) => {
                const temp = Math.round(Number(data?.temperature ?? 30));
                const humidity = Math.round(Number(data?.humidity ?? 72));
                const wind = Math.round(Number(data?.wind ?? 11));
                const info = describeCode(Number(data?.code ?? 1));
                const timeText = formatWibTime();

                document.querySelectorAll('[data-ca-weather]').forEach((el) => {
                    const tempEl = el.querySelector('[data-weather-temp]');
                    const condEl = el.querySelector('[data-weather-cond]');
                    const extraEl = el.querySelector('[data-weather-extra]');
                    const clockEl = el.querySelector('[data-weather-clock]');
                    const glowEl = el.querySelector('[data-weather-glow]');
                    const svgEl = el.querySelector('[data-weather-svg]');

                    if (tempEl) tempEl.textContent = `${temp}°C`;
                    if (condEl) condEl.textContent = info.label;
                    if (extraEl) extraEl.textContent = `${humidity}% Lembap | ${wind} km/j`;
                    if (clockEl) clockEl.textContent = timeText;
                    if (glowEl) glowEl.setAttribute('data-weather-glow', info.type);
                    if (svgEl) svgEl.innerHTML = iconMarkup(info.type);
                });
            };

            const hydrateWeather = () => {
                const widgets = document.querySelectorAll('[data-ca-weather]');
                if (widgets.length === 0) return;

                let cached = null;
                try {
                    const raw = window.localStorage.getItem(CACHE_KEY);
                    if (raw) {
                        const parsed = JSON.parse(raw);
                        if (parsed && (Date.now() - parsed.ts) < CACHE_TTL_MS) {
                            cached = parsed.data;
                        }
                    }
                } catch (_) {
                    // Ignore storage restrictions
                }

                if (cached) {
                    applyWeatherToWidgets(cached);
                    return;
                }

                applyWeatherToWidgets({ temperature: 30, humidity: 72, wind: 11, code: 1 });

                if (typeof window.fetch !== 'function') return;
                window.fetch('https://api.open-meteo.com/v1/forecast?latitude=-7.369&longitude=112.753&current=temperature_2m,relative_humidity_2m,weather_code,wind_speed_10m&timezone=Asia%2FJakarta')
                    .then((res) => (res.ok ? res.json() : null))
                    .then((json) => {
                        if (!json || !json.current) return;
                        const payload = {
                            temperature: json.current.temperature_2m,
                            humidity: json.current.relative_humidity_2m,
                            code: json.current.weather_code,
                            wind: json.current.wind_speed_10m,
                        };
                        try {
                            window.localStorage.setItem(CACHE_KEY, JSON.stringify({ ts: Date.now(), data: payload }));
                        } catch (_) {}
                        applyWeatherToWidgets(payload);
                    })
                    .catch(() => {
                        // Offline fallback already rendered
                    });
            };

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', hydrateWeather, { once: true });
            } else {
                hydrateWeather();
            }
            document.addEventListener('livewire:navigated', hydrateWeather);
            if (!window.__caWeatherClockInterval) {
                window.__caWeatherClockInterval = window.setInterval(() => {
                    const t = formatWibTime();
                    document.querySelectorAll('[data-weather-clock]').forEach((el) => {
                        el.textContent = t;
                    });
                }, 30000);
            }
        })();
    </script>
@endonce
