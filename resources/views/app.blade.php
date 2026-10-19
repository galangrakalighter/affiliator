<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <title>Affiliate Hub</title>
    
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Figtree', sans-serif; }
    </style>
</head>
<body class="antialiased bg-gray-50 text-gray-800 min-h-screen flex flex-col">

    <main class="flex-grow">
        @yield('content')
    </main>

    <script>
        // Fungsi Modal dengan penanganan klik di luar modal (opsional)
        function toggleModal(modalId) {
            const modal = document.getElementById(modalId);
            if (!modal) return;
            
            modal.classList.toggle('hidden');
            modal.classList.toggle('flex');
            
            // Mencegah scroll pada body saat modal terbuka (opsional namun disarankan)
            document.body.classList.toggle('overflow-hidden', !modal.classList.contains('hidden'));
        }

        // Fungsi Register dengan validasi yang lebih bersih
        function updateRegisterStep(isNext) {
            const slide1 = document.getElementById('registerSlide1');
            const slide2 = document.getElementById('registerSlide2');
            const titleDescription = document.getElementById('registerSubtitle');
            const badge1 = document.getElementById('stepBadge1');
            const badge2 = document.getElementById('stepBadge2');

            if (isNext) {
                // Validasi Slide 1
                const inputs = slide1.querySelectorAll('input[required]');
                for (let input of inputs) {
                    if (!input.checkValidity()) {
                        input.reportValidity();
                        return;
                    }
                }
                slide1.classList.add('hidden');
                slide2.classList.remove('hidden');
                titleDescription.innerText = "Complete your creator channel data profile metrics below.";
                badge1.className = "text-xs font-bold bg-gray-100 text-gray-400 px-3 py-1 rounded-full";
                badge2.className = "text-xs font-bold bg-emerald-600 text-white px-3 py-1 rounded-full";
            } else {
                slide2.classList.add('hidden');
                slide1.classList.remove('hidden');
                titleDescription.innerText = "Please fill in your primary account credentials.";
                badge1.className = "text-xs font-bold bg-[#003da5] text-white px-3 py-1 rounded-full";
                badge2.className = "text-xs font-bold bg-gray-100 text-gray-400 px-3 py-1 rounded-full";
            }
        }
    </script>
</body>
</html>