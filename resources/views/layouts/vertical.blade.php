<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="ltr">
<head>
    @include('layouts.shared.title-meta', ['title' => $title])

    @include('layouts.shared.head-css')

    @stack('custom-css')
    @stack('head-script')
</head>

<body>

@include('layouts.shared.topbar')

<div class="page-content">
    @include('layouts.shared.left-sidebar')

    <div class="content-wrapper">
        <div class="content-inner">
            @include('layouts.shared.page-header')

            <div class="content">
                @yield('content')
            </div>
        </div>
    </div>

</div>

@yield('modal')
@stack('modal')

{{-- Notification pannel --}}
@include('layouts.shared.notification')

@include('layouts.shared.alert')

{{-- Footer custom scripts --}}
@stack('footer-script')

<script>
    $(document).ready(function () {
        $(".alert").slideDown(500).delay(5000).slideUp(300);
    });
</script>

<script>
    function askConfirmation(message, agree = 'Yes, Proceed!') {
        return Swal.fire({
            text: message,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: agree,
            draggable: true,
        }).then((result) => result.isConfirmed);
    }

    function alertSuccess(title = 'Success', message) {
        Swal.fire({
            title: title,
            text: message,
            icon: 'success',
            timer: 1500
        });
    }

    function alertError(title = 'Error', message) {
        Swal.fire({
            title: title,
            text: message,
            icon: 'error',
            timer: 2000
        });
    }

    function toastSuccess(message) {
        if (!message) return;
        new Noty({
            text: message,
            type: 'success'
        }).show();
    }

    function toastError(message) {
        if (!message) return;
        new Noty({
            text: message,
            type: 'error'
        }).show();
    }

    function toastWarning(message) {
        if (!message) return;
        new Noty({
            text: message,
            type: 'warning'
        }).show();
    }

    function toastInfo(message) {
        if (!message) return;
        new Noty({
            text: message,
            type: 'info'
        }).show();
    }
</script>
<script>
    const phoneInput = document.getElementById('phone-input');

    // Check if phoneInput exists before adding the event listener
    if (phoneInput) {
        phoneInput.addEventListener('input', function (e) {
            let value = e.target.value;

            // Only format if there is input
            if (value) {
                // Remove all non-digit characters except the "+"
                value = value.replace(/(?!^\+)\D/g, '');

                // Format the value with spaces for better readability
                if (value.length > 1) {
                    value = value.replace(/^(\+\d{1,3})(\d{1,3})?(\d{1,4})?(\d{1,4})?/, function (_, c1, c2, c3,
                                                                                                  c4) {
                        return [c1, c2, c3, c4].filter(Boolean).join(' ');
                    });
                }
            }

            e.target.value = value;
        });
    }
    $(document).ready(function () {
        $(".alert").slideDown(500).delay(5000).slideUp(300);
    });


    // SweetAlert2 for success messages
    document.addEventListener('DOMContentLoaded', function () {
        @if (session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Success!',
            text: '{{ session('success') }}',
            confirmButtonColor: '#001f3f',
            confirmButtonText: 'Ok'
        });
        @endif

        @if (session('error'))
        Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: '{{ session('error') }}',
            confirmButtonColor: '#ff0000',
            confirmButtonText: 'Ok'
        });
        @endif
    });
</script>


<script>
    // Trigger an installation prompt to the user
    if ('serviceWorker' in navigator && 'beforeinstallprompt' in window) {
        window.addEventListener('beforeinstallprompt', (event) => {
            event.preventDefault();
            const installPrompt = event;
            const installButton = document.createElement('button');
            installButton.textContent = 'Install App';
            installButton.classList.add('btn', 'btn-main', 'w-100', 'py-2', 'mb-3');
            installButton.addEventListener('click', () => {
                installPrompt.prompt();
                installPrompt.userChoice.then((choiceResult) => {
                    if (choiceResult.outcome === 'accepted') {
                        console.log('User accepted the install prompt');
                    } else {
                        console.log('User dismissed the install prompt');
                    }
                    installPrompt = null;
                });
            });
            document.querySelector('.login-card .card-body').appendChild(installButton);
        });
    }
</script>
</body>
</html>
