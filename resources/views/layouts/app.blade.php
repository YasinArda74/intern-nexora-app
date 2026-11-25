<!doctype html>
<html lang="{{ app()->getLocale() }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f7f6f1">
    <title>@yield('title', 'Nexora') · Nexora</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" rel="stylesheet">
    @vite('resources/js/app.js')
</head>
<body class="min-h-screen">
    @php
        $toastMessages = [];
        $toastSources = [
            'status' => 'success',
            'warning' => 'warning',
            'error' => 'error',
        ];

        foreach ($toastSources as $sessionKey => $toastType) {
            $sessionValue = session($sessionKey);
            $sessionMessages = is_array($sessionValue) ? $sessionValue : [$sessionValue];

            foreach ($sessionMessages as $sessionMessage) {
                if (is_string($sessionMessage) && $sessionMessage !== '') {
                    $toastMessages[] = [
                        'type' => $toastType,
                        'message' => $sessionMessage,
                    ];
                }
            }
        }

        if (isset($errors)) {
            foreach ($errors->get('file') as $fileMessage) {
                if (is_string($fileMessage) && $fileMessage !== '') {
                    $toastMessages[] = [
                        'type' => 'error',
                        'message' => $fileMessage,
                    ];
                }
            }
        }

        $toastPayload = json_encode(
            $toastMessages,
            JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT | JSON_THROW_ON_ERROR,
        );
    @endphp

    <div class="pointer-events-none fixed inset-x-3 top-3 z-80 flex flex-col gap-2.5 sm:inset-x-auto sm:top-5 sm:right-5 sm:w-105" data-toast-region></div>
    <script type="application/json" id="toast-flashes">{!! $toastPayload !!}</script>

    @include('partials.header')

    <main class="mx-auto min-h-[65vh] w-full max-w-8xl px-5 py-8 sm:py-10">
        @yield('content')
    </main>

    @include('partials.footer')

    <div class="fixed inset-0 z-90 grid place-items-center p-6" data-confirm-modal hidden>
        <div class="absolute inset-0 bg-ink/45" data-confirm-dismiss></div>
        <div class="relative w-full max-w-105 rounded-[20px] border border-line bg-surface px-6.5 pt-7 pb-5.5 text-center shadow-[0_24px_60px] shadow-ink/20" role="alertdialog" aria-modal="true" aria-labelledby="confirm-modal-title" aria-describedby="confirm-modal-message">
            <span class="mx-auto mb-3.5 grid size-12 place-items-center rounded-[14px] bg-danger-light text-lg text-danger" aria-hidden="true"><i class="fa-solid fa-trash"></i></span>
            <h2 id="confirm-modal-title" class="text-[22px] font-bold" data-confirm-title>@lang('Are you sure?')</h2>
            <p id="confirm-modal-message" class="mt-2 text-[15px] leading-normal text-muted" data-confirm-message></p>
            <div class="mt-5.5 flex justify-center gap-2.5">
                <button type="button" class="min-h-10.5 min-w-28 cursor-pointer rounded-full border border-line bg-surface px-4.5 text-sm font-semibold hover:border-forest focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-forest" data-confirm-dismiss>@lang('Cancel')</button>
                <button type="button" class="min-h-10.5 min-w-28 cursor-pointer rounded-full bg-danger px-4.5 text-sm font-semibold text-white hover:bg-danger-dark focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-danger" data-confirm-accept>@lang('Confirm')</button>
            </div>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
