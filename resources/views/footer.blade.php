
    <script>
        function toggleModal(modalId) {
            const modal = document.getElementById(modalId);
            
            if (modal.classList.contains('hidden')) {
                // Buka Modal
                modal.classList.remove('hidden');
                modal.classList.add('flex');
                // Efek animasi masuk (opsional)
                setTimeout(() => {
                    modal.querySelector('.transform').classList.remove('scale-95');
                    modal.querySelector('.transform').classList.add('scale-100');
                }, 10);
            } else {
                // Tutup Modal
                modal.querySelector('.transform').classList.remove('scale-100');
                modal.querySelector('.transform').classList.add('scale-95');
                setTimeout(() => {
                    modal.classList.remove('flex');
                    modal.classList.add('hidden');
                }, 150); // Menunggu animasi transisi selesai
            }
        }

        // Menutup modal secara otomatis jika pengguna klik di luar area box putih
        window.onclick = function(event) {
            const registerModal = document.getElementById('registerModal');
            const loginModal = document.getElementById('loginModal');
            if (event.target === registerModal) toggleModal('registerModal');
            if (event.target === loginModal) toggleModal('loginModal');
        }
    </script>
    </div>
</body>
</html>