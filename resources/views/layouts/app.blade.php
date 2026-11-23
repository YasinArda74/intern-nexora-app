<!doctype html>
<html lang="{{ app()->getLocale() }}">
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
<body class="@yield('body-class', 'min-h-screen')">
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

    <div class="toast-region" data-toast-region></div>
    <script type="application/json" id="toast-flashes">{!! $toastPayload !!}</script>

    @include('partials.header')

    <main class="mx-auto min-h-[65vh] w-full max-w-8xl px-5 py-8 sm:py-10">
        @yield('content')
    </main>

    @include('partials.footer')

    <div class="confirm-modal" data-confirm-modal hidden>
        <div class="confirm-modal-backdrop" data-confirm-dismiss></div>
        <div class="confirm-modal-panel" role="alertdialog" aria-modal="true" aria-labelledby="confirm-modal-title" aria-describedby="confirm-modal-message">
            <span class="confirm-modal-icon" aria-hidden="true"><i class="fa-solid fa-trash"></i></span>
            <h2 id="confirm-modal-title" data-confirm-title>@lang('Are you sure?')</h2>
            <p id="confirm-modal-message" data-confirm-message></p>
            <div class="confirm-modal-actions">
                <button type="button" class="confirm-modal-button confirm-modal-button-secondary" data-confirm-dismiss>@lang('Cancel')</button>
                <button type="button" class="confirm-modal-button confirm-modal-button-danger" data-confirm-accept>@lang('Confirm')</button>
            </div>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
