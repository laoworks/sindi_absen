<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            Absensi Selfie - Testing Mode
        </h2>
    </x-slot>

    <!-- Banner Testing Mode -->
    <div class="max-w-3xl mx-auto mt-4 sm:px-6 lg:px-8">
        <div class="px-4 py-3 text-yellow-700 bg-yellow-100 border-l-4 border-yellow-500 rounded-md">
            <p class="font-bold">🔧 TESTING MODE - Validasi waktu DIMATIKAN</p>
            <p class="text-sm">📅 {{ \\Carbon\\Carbon::now()->locale('id')->isoFormat('dddd, D MMMM Y') }} | 🕐 {{ \\Carbon\\Carbon::now()->format('H:i:s') }} WIB</p>
            <p class="mt-1 text-xs">⚠️ Mode Testing: Anda bisa absen kapan saja tanpa batasan waktu</p>
        </div>
    </div>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                <div class="p-6">
                    @if($absensiHariIni && $absensiHariIni->waktu_masuk && $absensiHariIni->waktu_pulang)
                        <div class="px-4 py-3 mb-4 text-green-700 bg-green-100 border border-green-400 rounded">
                            ✅ Testing: Anda sudah menyelesaikan absensi hari ini (Masuk & Pulang)
                        </div>
                    @else
                        <!-- Video Camera -->
                        <div class="mb-4">
                            <video id="video" class="w-full border rounded-lg" autoplay playsinline style="transform: scaleX(-1);"></video>
                            <canvas id="canvas" style="display: none;"></canvas>
                        </div>

                        <!-- Tombol Aksi -->
                        <div class="flex gap-4">
                            <button id="captureBtn" class="flex-1 px-4 py-2 text-white bg-blue-500 rounded hover:bg-blue-600">
                                📸 Ambil Foto Selfie
                            </button>
                        </div>

                        <!-- Preview Foto -->
                        <div class="mt-4">
                            <h4 class="mb-2 font-semibold">Preview Foto:</h4>
                            <img id="preview" class="object-cover w-48 h-48 border rounded-lg">
                        </div>

                        <!-- Tombol Submit -->
                        <div class="flex gap-4 mt-4">
                            @if($bisaAbsenMasuk)
                                <button id="submitMasukBtn" class="flex-1 px-4 py-2 text-white bg-green-500 rounded hover:bg-green-600" disabled>
                                    ✅ Testing: Absen Masuk
                                </button>
                            @endif

                            @if($bisaAbsenPulang)
                                <button id="submitPulangBtn" class="flex-1 px-4 py-2 text-white bg-orange-500 rounded hover:bg-orange-600" disabled>
                                    📤 Testing: Absen Pulang
                                </button>
                            @endif
                        </div>

                        <!-- Info Status Testing -->
                        <div class="mt-4 text-sm text-gray-600">
                            @if(!$bisaAbsenMasuk && !$absensiHariIni)
                                <div class="p-3 border border-green-200 rounded bg-green-50">
                                    <p>🔧 <strong>Testing Mode: Anda bisa absen masuk SEKARANG!</strong></p>
                                    <p>✨ Tidak ada batasan waktu untuk testing</p>
                                </div>
                            @endif
                            @if($absensiHariIni && !$absensiHariIni->waktu_pulang && !$bisaAbsenPulang)
                                <div class="p-3 border border-green-200 rounded bg-green-50">
                                    <p>🔧 <strong>Testing Mode: Anda bisa absen pulang SEKARANG!</strong></p>
                                    <p>✨ Silakan ambil foto selfie dan klik tombol pulang</p>
                                </div>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        const video = document.getElementById('video');
        const canvas = document.getElementById('canvas');
        const preview = document.getElementById('preview');
        const captureBtn = document.getElementById('captureBtn');
        const submitMasukBtn = document.getElementById('submitMasukBtn');
        const submitPulangBtn = document.getElementById('submitPulangBtn');

        let capturedPhoto = null;

        // Akses kamera
        navigator.mediaDevices.getUserMedia({ video: true })
            .then(stream => {
                video.srcObject = stream;
            })
            .catch(err => {
                Swal.fire('Error', 'Tidak dapat mengakses kamera: ' + err.message, 'error');
            });

        // Ambil foto
        captureBtn.addEventListener('click', () => {
            const context = canvas.getContext('2d');
            canvas.width = video.videoWidth;
            canvas.height = video.videoHeight;
            context.translate(canvas.width, 0);
            context.scale(-1, 1);
            context.drawImage(video, 0, 0, canvas.width, canvas.height);
            context.setTransform(1, 0, 0, 1, 0, 0);

            capturedPhoto = canvas.toDataURL('image/png');
            preview.src = capturedPhoto;

            // Enable submit buttons
            if(submitMasukBtn) submitMasukBtn.disabled = false;
            if(submitPulangBtn) submitPulangBtn.disabled = false;

            Swal.fire('Sukses', 'Foto berhasil diambil! (Testing Mode)', 'success');
        });

        // Submit Absen Masuk (Testing)
        if(submitMasukBtn) {
            submitMasukBtn.addEventListener('click', () => {
                if(!capturedPhoto) {
                    Swal.fire('Error', 'Ambil foto selfie terlebih dahulu', 'error');
                    return;
                }

                Swal.fire({
                    title: 'Testing Mode',
                    text: 'Memproses absen masuk...',
                    allowOutsideClick: false,
                    didOpen: () => Swal.showLoading()
                });

                fetch('{{ route("absensi.masuk") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ foto: capturedPhoto })
                })
                .then(res => res.json())
                .then(data => {
                    if(data.success) {
                        Swal.fire('Testing Berhasil', data.message, 'success')
                            .then(() => location.reload());
                    } else {
                        Swal.fire('Testing Gagal', data.message, 'error');
                    }
                })
                .catch(error => {
                    Swal.fire('Error', 'Terjadi kesalahan: ' + error.message, 'error');
                });
            });
        }

        // Submit Absen Pulang (Testing)
        if(submitPulangBtn) {
            submitPulangBtn.addEventListener('click', () => {
                if(!capturedPhoto) {
                    Swal.fire('Error', 'Ambil foto selfie terlebih dahulu', 'error');
                    return;
                }

                Swal.fire({
                    title: 'Testing Mode',
                    text: 'Memproses absen pulang...',
                    allowOutsideClick: false,
                    didOpen: () => Swal.showLoading()
                });

                fetch('{{ route("absensi.pulang") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ foto: capturedPhoto })
                })
                .then(res => res.json())
                .then(data => {
                    if(data.success) {
                        Swal.fire('Testing Berhasil', data.message, 'success')
                            .then(() => location.reload());
                    } else {
                        Swal.fire('Testing Gagal', data.message, 'error');
                    }
                })
                .catch(error => {
                    Swal.fire('Error', 'Terjadi kesalahan: ' + error.message, 'error');
                });
            });
        }
    </script>
</x-app-layout>
