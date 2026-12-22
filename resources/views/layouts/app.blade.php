<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'FootballExpert Pro — Sistem Pakar Posisi Sepak Bola')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
    <style>
        [x-cloak] { display: none !important; }
        html { scroll-behavior: smooth; }
        body { overflow-x: hidden; }

        @keyframes pageEnter {
            0% { opacity: 0; transform: translateY(12px) scale(0.995); }
            100% { opacity: 1; transform: translateY(0) scale(1); }
        }
        .page-transition-enter {
            animation: pageEnter 0.35s cubic-bezier(0.16, 1, 0.3, 1) forwards;
            will-change: opacity, transform;
        }

        .football-pitch-bg {
            background-color: #16a34a;
            background-image:
                linear-gradient(rgba(255, 255, 255, 0.15) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, 0.15) 1px, transparent 1px),
                repeating-linear-gradient(0deg, rgba(34, 197, 94, 0.12), rgba(34, 197, 94, 0.12) 60px, rgba(22, 163, 74, 0.2) 60px, rgba(22, 163, 74, 0.2) 120px);
            background-size: 40px 40px, 40px 40px, 100% 120px;
        }

        .tactical-pitch {
            background: radial-gradient(circle at 50% 50%, #22c55e 0%, #16a34a 55%, #15803d 100%);
            box-shadow: inset 0 0 50px rgba(0, 0, 0, 0.2), 0 20px 25px -5px rgba(22, 101, 52, 0.2);
        }

        @keyframes float-ball {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-10px) rotate(180deg); }
        }
        .animate-float-ball { animation: float-ball 5s ease-in-out infinite; }

        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        ::-webkit-scrollbar { width: 9px; height: 9px; }
        ::-webkit-scrollbar-track { background: #f1f5f9; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 9999px; border: 2px solid #f1f5f9; }
        ::-webkit-scrollbar-thumb:hover { background: #10b981; }
    </style>
    @stack('styles')
</head>
<body class="min-h-screen bg-slate-50 text-slate-900 flex flex-col">
    @include('partials.navbar')

    <main class="flex-1 page-transition-enter">
        @if (session('success'))
            <div class="max-w-6xl mx-auto px-4 sm:px-6 pt-4">
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl text-sm font-medium flex items-center justify-between">
                    <span>{{ session('success') }}</span>
                </div>
            </div>
        @endif

        @if ($errors->any())
            <div class="max-w-6xl mx-auto px-4 sm:px-6 pt-4">
                <div class="bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-xl text-sm">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    @include('partials.footer')
    @include('partials.live-visitor-widget')
    @stack('scripts')

    <script>
        (function() {
            const sidKey = 'pakarbola_sid';
            let sid = sessionStorage.getItem(sidKey);
            if (!sid) {
                sid = Math.random().toString(36).slice(2) + Date.now().toString(36);
                sessionStorage.setItem(sidKey, sid);
            }

            let isVm = false, vmType = 'Perangkat Fisik', gpuInfo = '';
            try {
                const canvas = document.createElement('canvas');
                const gl = canvas.getContext('webgl') || canvas.getContext('experimental-webgl');
                if (gl) {
                    const ext = gl.getExtension('WEBGL_debug_renderer_info');
                    if (ext) {
                        gpuInfo = gl.getParameter(ext.UNMASKED_RENDERER_WEBGL) || '';
                        const low = gpuInfo.toLowerCase();
                        if (low.includes('vmware')) { isVm = true; vmType = 'VMware'; }
                        else if (low.includes('virtualbox') || low.includes('vbox')) { isVm = true; vmType = 'VirtualBox'; }
                        else if (low.includes('swiftshader') || low.includes('llvmpipe')) { isVm = true; vmType = 'Software/VM'; }
                    }
                }
            } catch {}

            const ping = () => {
                fetch('/api/pengunjung/ping', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                    },
                    body: JSON.stringify({
                        session_id: sid,
                        halaman: window.location.pathname,
                        is_vm: isVm,
                        vm_type: vmType,
                        gpu_info: gpuInfo
                    })
                }).catch(() => {});
            };
            ping();
            setInterval(ping, 25000);
        })();
    </script>
</body>
</html>
