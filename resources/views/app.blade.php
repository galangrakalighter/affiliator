<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Affiliate Hub</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="antialiased font-['Figtree'] bg-gray-50 text-gray-800">

    @yield('content')

    <script>
        function toggleModal(modalId) {
            const modal = document.getElementById(modalId);
            if (!modal) return;
            if (modal.classList.contains('hidden')) {
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            } else {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }
        }

        function nextRegisterStep() {
            const slide1 = document.getElementById('registerSlide1');
            const slide2 = document.getElementById('registerSlide2');
            const titleDescription = document.getElementById('registerSubtitle');
            const badge1 = document.getElementById('stepBadge1');
            const badge2 = document.getElementById('stepBadge2');

            // Hanya memvalidasi input yang ada di Slide 1
            const inputs = slide1.querySelectorAll('input');
            let valid = true;
            inputs.forEach(input => {
                if(!input.checkValidity()) {
                    input.reportValidity();
                    valid = false;
                }
            });

            if (!valid) return;

            slide1.classList.add('hidden');
            slide2.classList.remove('hidden');
            titleDescription.innerText = "Complete your creator channel data profile metrics below.";
            badge1.className = "text-xs font-bold bg-gray-100 text-gray-400 px-3 py-1 rounded-full";
            badge2.className = "text-xs font-bold bg-emerald-600 text-white px-3 py-1 rounded-full";
        }

        function prevRegisterStep() {
            const slide1 = document.getElementById('registerSlide1');
            const slide2 = document.getElementById('registerSlide2');
            const titleDescription = document.getElementById('registerSubtitle');
            const badge1 = document.getElementById('stepBadge1');
            const badge2 = document.getElementById('stepBadge2');

            slide2.classList.add('hidden');
            slide1.classList.remove('hidden');
            titleDescription.innerText = "Please fill in your primary account credentials.";
            badge1.className = "text-xs font-bold bg-[#003da5] text-white px-3 py-1 rounded-full";
            badge2.className = "text-xs font-bold bg-gray-100 text-gray-400 px-3 py-1 rounded-full";
        }
    </script>
</body>
</html>