<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>

    <link
        rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU90FeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEWIH"
        crossorigin="anonymous">

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body>
    <div id="alert-container" class="fixed top-5 left-1/2 -translate-x-1/2 z-50 w-full max-w-sm">
        @if (session('success'))
        <div id="alert-message" class="flex items-center justify-between p-4 mb-4 text-sm font-semibold text-green-100 bg-green-600 rounded-lg shadow-lg" role="alert">
            <span>{{ session('success') }}</span>
            <button id="close-alert-button" type="button" class="ml-4 -mr-1 p-1">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                </svg>
            </button>
        </div>
        @endif

        @if (session('error'))
        <div id="alert-message" class="flex items-center justify-between p-4 mb-4 text-sm font-semibold text-red-100 bg-red-600 rounded-lg shadow-lg" role="alert">
            <span>{{ session('error') }}</span>
            <button id="close-alert-button" type="button" class="ml-4 -mr-1 p-1">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                </svg>
            </button>
        </div>
        @endif
    </div>
    @yield('content')

    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY31HB60NNkmXc5s9fDVZLESAAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous">

    </script>
    <script>
        const alertMessage = document.getElementById('alert-message');
        const closeButton = document.getElementById('close-alert-button');

        // Fade Out
        const hideAlert = () => {
            if (alertMessage) {
                alertMessage.style.transition = 'opacity 0.5s ease-out';
                alertMessage.style.opacity = '0';
                // Hapus elemen setelah transisi selesai
                setTimeout(() => {
                    alertMessage.remove();
                }, 500);
            }
        };

        // Jika notifikasi ada, atur timer untuk menghilangkannya secara otomatis
        if (alertMessage) {
            const autoCloseTimer = setTimeout(hideAlert, 4000);

            if (closeButton) {
                closeButton.addEventListener('click', () => {
                    clearTimeout(autoCloseTimer);
                    hideAlert();
                });
            }
        }
    </script>
</body>

</html>