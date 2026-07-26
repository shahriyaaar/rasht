<!DOCTYPE html>
<html lang="fa" dir="rtl">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="robots" content="noindex, nofollow">

        <title>وضعیت سلامت سیستم</title>

        <link rel="stylesheet" href="https://cdn.fontiran.com/font/Vazirmatn/Farsi/Vazirmatn-Variable.css">

        @vite(['resources/css/app.css'])

        <style>
            body {
                font-family: 'Vazirmatn', Tahoma, sans-serif;
            }
        </style>
    </head>
    <body class="min-h-screen bg-gray-50 p-6 text-gray-900">
        <main class="mx-auto max-w-md">
            <h1 class="mb-6 text-2xl font-semibold">وضعیت سلامت سیستم</h1>

            <dl class="divide-y divide-gray-200 rounded-lg border border-gray-200 bg-white">
                <div class="flex items-center justify-between p-4">
                    <dt class="text-gray-600">دیتابیس</dt>
                    <dd class="font-medium {{ $healthy ? 'text-green-700' : 'text-red-700' }}">
                        {{ $healthy ? 'سالم' : 'خطا' }}
                    </dd>
                </div>

                <div class="flex items-center justify-between p-4">
                    <dt class="text-gray-600">زمان پاسخ</dt>
                    <dd class="font-medium">
                        @if ($responseTime === null)
                            —
                        @else
                            {{ $responseTime }} میلی‌ثانیه
                        @endif
                    </dd>
                </div>

                <div class="flex items-center justify-between p-4">
                    <dt class="text-gray-600">محیط</dt>
                    <dd class="font-medium">{{ $environment }}</dd>
                </div>
            </dl>

            @if ($error !== null)
                <div class="mt-6 rounded-lg border border-red-200 bg-red-50 p-4">
                    <h2 class="mb-2 font-medium text-red-800">جزئیات خطا</h2>
                    <pre class="overflow-x-auto text-left text-sm text-red-900" dir="ltr">{{ $error }}</pre>
                </div>
            @endif
        </main>
    </body>
</html>
