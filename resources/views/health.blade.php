<!DOCTYPE html>
<html lang="fa" dir="rtl">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="robots" content="noindex, nofollow">

        <title>وضعیت سلامت سیستم</title>

        <link rel="stylesheet" href="https://cdn.fontiran.com/font/Vazirmatn/Farsi/Vazirmatn-Variable.css">

        {{-- Styles are inline on purpose: the health page must render even when
             the front-end build is missing or broken. --}}
        <style>
            :root {
                --border: #e5e7eb;
                --muted: #4b5563;
                --healthy: #15803d;
                --failing: #b91c1c;
            }

            * {
                box-sizing: border-box;
            }

            body {
                margin: 0;
                padding: 1.5rem;
                min-height: 100vh;
                background: #f9fafb;
                color: #111827;
                font-family: 'Vazirmatn', Tahoma, sans-serif;
                line-height: 1.6;
            }

            main {
                margin: 0 auto;
                max-width: 28rem;
            }

            h1 {
                margin: 0 0 1.5rem;
                font-size: 1.5rem;
                font-weight: 600;
            }

            dl {
                margin: 0;
                border: 1px solid var(--border);
                border-radius: 0.5rem;
                background: #fff;
            }

            dl > div {
                display: flex;
                align-items: center;
                justify-content: space-between;
                padding: 1rem;
            }

            dl > div + div {
                border-top: 1px solid var(--border);
            }

            dt {
                color: var(--muted);
            }

            dd {
                margin: 0;
                font-weight: 500;
            }

            .status-healthy {
                color: var(--healthy);
            }

            .status-failing {
                color: var(--failing);
            }

            .error {
                margin-top: 1.5rem;
                border: 1px solid #fecaca;
                border-radius: 0.5rem;
                background: #fef2f2;
                padding: 1rem;
            }

            .error h2 {
                margin: 0 0 0.5rem;
                font-size: 1rem;
                font-weight: 500;
                color: #991b1b;
            }

            .error pre {
                margin: 0;
                overflow-x: auto;
                font-size: 0.875rem;
                color: #7f1d1d;
            }
        </style>
    </head>
    <body>
        <main>
            <h1>وضعیت سلامت سیستم</h1>

            <dl>
                <div>
                    <dt>دیتابیس</dt>
                    <dd class="{{ $healthy ? 'status-healthy' : 'status-failing' }}">
                        {{ $healthy ? 'سالم' : 'خطا' }}
                    </dd>
                </div>

                <div>
                    <dt>زمان پاسخ</dt>
                    <dd>
                        @if ($responseTime === null)
                            —
                        @else
                            {{ $responseTime }} میلی‌ثانیه
                        @endif
                    </dd>
                </div>

                <div>
                    <dt>محیط</dt>
                    <dd>{{ $environment }}</dd>
                </div>
            </dl>

            @if ($error !== null)
                <div class="error">
                    <h2>جزئیات خطا</h2>
                    <pre dir="ltr">{{ $error }}</pre>
                </div>
            @endif
        </main>
    </body>
</html>
