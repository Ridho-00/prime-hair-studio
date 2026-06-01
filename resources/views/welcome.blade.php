<!DOCTYPE html>
<html class="dark" lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Admin Login | PRIME HAIR STUDIO</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;600;700;800&amp;family=Inter:wght@400;700&amp;display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "primary-fixed": "#c1ecd4",
                        "inverse-on-surface": "#313030",
                        "on-secondary-fixed-variant": "#574500",
                        "tertiary-container": "#3c3c3c",
                        "surface-bright": "#393939",
                        "surface-container-high": "#2a2a2a",
                        "inverse-surface": "#e5e2e1",
                        "on-tertiary": "#303030",
                        "surface-container-low": "#1c1b1b",
                        "secondary-fixed": "#ffe088",
                        "secondary-container": "#af8d11",
                        "surface-container-lowest": "#0e0e0e",
                        "surface-dim": "#131313",
                        "on-secondary-fixed": "#241a00",
                        "on-tertiary-container": "#a8a6a6",
                        "on-surface-variant": "#c1c8c2",
                        "outline-variant": "#414844",
                        "on-tertiary-fixed": "#1b1c1c",
                        "on-surface": "#e5e2e1",
                        "on-error": "#690005",
                        "secondary-fixed-dim": "#e9c349",
                        "surface-container": "#201f1f",
                        "primary-container": "#1b4332",
                        "on-primary-container": "#86af99",
                        "surface-container-highest": "#353534",
                        "on-primary-fixed": "#002114",
                        "on-background": "#e5e2e1",
                        "error": "#ffb4ab",
                        "on-secondary-container": "#342800",
                        "on-error-container": "#ffdad6",
                        "surface-tint": "#a5d0b9",
                        "outline": "#8b938d",
                        "on-primary-fixed-variant": "#274e3d",
                        "tertiary-fixed-dim": "#c8c6c6",
                        "tertiary-fixed": "#e4e2e1",
                        "secondary": "#e9c349",
                        "surface": "#131313",
                        "tertiary": "#c8c6c6",
                        "surface-variant": "#353534",
                        "on-tertiary-fixed-variant": "#474747",
                        "error-container": "#93000a",
                        "background": "#131313",
                        "primary": "#a5d0b9",
                        "on-primary": "#0e3727",
                        "on-secondary": "#3c2f00",
                        "inverse-primary": "#3f6653",
                        "primary-fixed-dim": "#a5d0b9"
                    },
                    borderRadius: {
                        DEFAULT: "0.125rem",
                        lg: "0.25rem",
                        xl: "0.5rem",
                        full: "0.75rem"
                    },
                    spacing: {
                        "stack-sm": "4px",
                        gutter: "16px",
                        "container-margin": "24px",
                        "card-padding": "20px",
                        "stack-lg": "24px",
                        base: "8px",
                        "stack-md": "12px"
                    },
                    fontFamily: {
                        "headline-md": ["Manrope"],
                        "body-sm": ["Inter"],
                        "label-bold": ["Inter"],
                        "title-sm": ["Manrope"],
                        "display-lg": ["Manrope"],
                        "body-md": ["Inter"]
                    },
                    fontSize: {
                        "headline-md": ["24px", { lineHeight: "1.3", fontWeight: "600" }],
                        "body-sm": ["14px", { lineHeight: "1.5", fontWeight: "400" }],
                        "label-bold": ["12px", { lineHeight: "1", letterSpacing: "0.05em", fontWeight: "700" }],
                        "title-sm": ["18px", { lineHeight: "1.4", fontWeight: "600" }],
                        "display-lg": ["32px", { lineHeight: "1.2", letterSpacing: "-0.02em", fontWeight: "700" }],
                        "body-md": ["16px", { lineHeight: "1.6", fontWeight: "400" }]
                    }
                }
            }
        }
    </script>
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            display: inline-block;
            line-height: 1;
        }
        body {
            background-color: #121212;
            color: #e5e2e1;
        }
        .login-card {
            background: #1e1e1e;
            border: 1px solid #2d2d2d;
        }
        .inner-stroke {
            box-shadow: inset 0 0 0 1px rgba(212, 175, 55, 0.2);
        }
    </style>
    <style>
        body {
            min-height: max(884px, 100dvh);
        }
    </style>
</head>
<body class="font-body-md text-body-md min-h-screen flex flex-col justify-between">
    <header class="bg-neutral-950 dark:bg-[#121212] border-b border-[#2D2D2D] flex justify-center items-center w-full h-16 px-6 fixed top-0 z-50">
        <div class="flex items-center gap-3">
            <img src="{{ asset('images/logo.png') }}" alt="Logo" class="w-8 h-8 object-contain">
            <h1 class="font-manrope font-bold tracking-widest uppercase text-xl font-black text-white tracking-tighter">PRIME HAIR STUDIO</h1>
        </div>
    </header>

    <main class="flex-grow flex items-center justify-center px-container-margin py-24 pt-28">
        <div class="w-full max-w-[440px] flex flex-col gap-stack-lg">
            <div class="flex flex-col items-center gap-stack-md mb-4">
                <div class="w-24 h-24 border-2 border-secondary overflow-hidden bg-surface-container-highest flex items-center justify-center p-2 rounded-xl">
                    <img class="w-full h-full object-contain" src="{{ asset('images/logo.png') }}" alt="Prime Hair Studio Logo" />
                </div>
            </div>

            <div class="login-card p-8 rounded-xl shadow-2xl relative overflow-hidden">
                <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-transparent via-secondary to-transparent opacity-50"></div>
                <div class="text-center mb-8">
                    <h2 class="font-display-lg text-display-lg text-on-surface mb-2">Welcome to PRIME HAIR STUDIO</h2>
                    <p class="font-body-sm text-body-sm text-on-surface-variant">Access the management portal or continue as a guest.</p>
                </div>

                @auth
                    <a href="{{ url('/dashboard') }}" class="w-full py-4 bg-primary-container text-white font-manrope font-bold uppercase tracking-widest rounded-lg inner-stroke hover:brightness-110 active:scale-[0.98] transition-all flex items-center justify-center gap-2 shadow-lg mb-4">
                        <span>Open Dashboard</span>
                        <span class="material-symbols-outlined" data-icon="login">login</span>
                    </a>
                @else
                    <div class="flex flex-col gap-stack-lg">
                        <a href="{{ route('login') }}" class="w-full py-4 bg-primary-container text-white font-manrope font-bold uppercase tracking-widest rounded-lg inner-stroke hover:brightness-110 active:scale-[0.98] transition-all flex items-center justify-center gap-2 shadow-lg">
                            <span>Login</span>
                            <span class="material-symbols-outlined" data-icon="login">login</span>
                        </a>
                        <a href="{{ route('dashboard') }}" class="w-full py-4 bg-transparent border border-outline-variant text-on-surface-variant hover:text-white rounded-lg font-body-sm font-medium uppercase tracking-[0.18em] transition-colors text-center">
                            Masuk Sebagai Tamu
                        </a>
                        @if (Route::has('register'))
                            <div class="mt-6 text-center text-on-surface-variant">
                                Belum punya akun? 
                                <a href="{{ route('register') }}" class="text-secondary hover:underline">Register</a>
                            </div>
                        @endif
                    </div>
                @endauth
            </div>
        </div>
    </main>

    <footer class="bg-neutral-950 dark:bg-[#121212] border-t border-[#2D2D2D] flex flex-col md:flex-row justify-between items-center w-full py-8 px-12 gap-4">
        <div class="flex items-center gap-4">
            <span class="text-[#1B4332] font-bold font-manrope text-[10px] uppercase tracking-widest">PRIME HAIR STUDIO</span>
            <span class="font-manrope text-[10px] uppercase tracking-widest text-neutral-500">© 2026 PRIME HAIR STUDIO. PRECISION &amp; PRESTIGE.</span>
        </div>
        <div class="flex gap-6">
            <a class="font-manrope text-[10px] uppercase tracking-widest text-neutral-500 hover:text-white transition-colors" href="#">Privacy Policy</a>
            <a class="font-manrope text-[10px] uppercase tracking-widest text-neutral-500 hover:text-white transition-colors" href="#">Terms of Service</a>
            <a class="font-manrope text-[10px] uppercase tracking-widest text-neutral-500 hover:text-white transition-colors" href="#">Admin Support</a>
        </div>
    </footer>
</body>
</html>