<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <meta
        name="description"
        content="LaporAja mobile UI/UX design case study by Ainaya Nurfaddilah."
    >

    <title>
        LaporAja UI/UX Case Study | Ainaya Portfolio
    </title>

    {{-- Prevent theme flash --}}
    <script>
        (() => {
            try {
                const savedTheme =
                    localStorage.getItem('portfolio-theme');

                const theme =
                    savedTheme === 'light'
                        ? 'light'
                        : 'dark';

                document.documentElement.classList.toggle(
                    'dark',
                    theme === 'dark'
                );

                document.documentElement.style.colorScheme =
                    theme;
            } catch {
                document.documentElement.classList.add('dark');
                document.documentElement.style.colorScheme = 'dark';
            }
        })();
    </script>

    @viteReactRefresh

    @vite([
        'resources/css/app.css',
        'resources/js/app.jsx',
    ])

    <style>
        .laporaja-gallery {
            scrollbar-width: none;
            scroll-behavior: smooth;
            overscroll-behavior-inline: contain;
            cursor: grab;
        }

        .laporaja-gallery:active {
            cursor: grabbing;
        }

        .laporaja-gallery::-webkit-scrollbar {
            display: none;
        }

        body.lightbox-open {
            overflow: hidden;
        }
    </style>
</head>

<body
    class="min-h-screen overflow-x-hidden bg-[#f7faff] text-slate-950 antialiased transition-colors duration-300 dark:bg-[#08111f] dark:text-white"
>
    {{-- ====================================================== --}}
    {{-- NAVIGATION --}}
    {{-- ====================================================== --}}

    <nav
        class="fixed inset-x-0 top-0 z-[100] px-4 pt-3 sm:px-6"
    >
        <div
            class="mx-auto flex h-[72px] max-w-6xl items-center justify-between rounded-[1.35rem] border border-slate-200/80 bg-white/90 px-4 shadow-[0_15px_45px_rgba(15,23,42,0.08)] backdrop-blur-2xl sm:px-5 dark:border-white/10 dark:bg-[#0d1726]/90"
        >
            <a
                href="{{ route('home') }}"
                class="group flex items-center gap-3"
            >
                <span
                    class="grid h-11 w-11 place-items-center rounded-2xl bg-slate-950 text-sm font-black text-white shadow-lg transition group-hover:-rotate-3 dark:bg-white dark:text-slate-950"
                >
                    AN
                </span>

                <span class="hidden sm:block">
                    <span
                        class="block text-lg font-black leading-none tracking-[-0.04em] text-slate-950 dark:text-white"
                    >
                        Ainaya<span class="text-blue-500">.</span>
                    </span>

                    <span
                        class="mt-1 block text-[10px] font-bold uppercase tracking-[0.2em] text-slate-400"
                    >
                        Design Case Study
                    </span>
                </span>
            </a>

            <div class="flex items-center gap-2">
                <a
                    href="{{ route('home') }}#projects"
                    class="hidden items-center gap-2 rounded-full border border-slate-200 bg-white px-5 py-2.5 text-sm font-black text-slate-700 transition hover:-translate-y-0.5 hover:border-blue-400 hover:text-blue-600 sm:inline-flex dark:border-white/10 dark:bg-white/5 dark:text-white dark:hover:text-blue-300"
                >
                    <span>←</span>
                    Back to Projects
                </a>

                <button
                    type="button"
                    id="theme-toggle"
                    aria-label="Toggle theme"
                    class="grid h-11 w-11 place-items-center rounded-2xl border border-slate-200 bg-white text-slate-700 shadow-sm transition hover:rotate-6 hover:border-blue-400 hover:text-blue-600 dark:border-white/10 dark:bg-white/5 dark:text-slate-300"
                >
                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                        class="h-5 w-5 dark:hidden"
                    >
                        <path
                            d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79Z"
                        />
                    </svg>

                    <svg
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                        class="hidden h-5 w-5 dark:block"
                    >
                        <circle cx="12" cy="12" r="4"></circle>

                        <path
                            d="M12 2v2M12 20v2M4.93 4.93l1.42 1.42M17.66 17.66l1.41 1.41M2 12h2M20 12h2M4.93 19.07l1.42-1.42M17.66 6.34l1.41-1.41"
                        ></path>
                    </svg>
                </button>
            </div>
        </div>
    </nav>

    {{-- ====================================================== --}}
    {{-- MAIN --}}
    {{-- ====================================================== --}}

    <main class="px-5 pb-24 pt-32 sm:px-6">
        <div class="mx-auto max-w-6xl">
            {{-- Breadcrumb --}}
            <div
                class="flex flex-wrap items-center gap-2 text-sm font-bold text-slate-400"
            >
                <a
                    href="{{ route('home') }}"
                    class="transition hover:text-blue-500"
                >
                    Home
                </a>

                <span>/</span>

                <a
                    href="{{ route('home') }}#projects"
                    class="transition hover:text-blue-500"
                >
                    Projects
                </a>

                <span>/</span>

                <span
                    class="text-blue-600 dark:text-blue-400"
                >
                    LaporAja
                </span>
            </div>

            {{-- ================================================== --}}
            {{-- HERO --}}
            {{-- ================================================== --}}

            <section
                class="mt-10 grid items-start gap-10 lg:grid-cols-[1fr_360px]"
            >
                <div>
                    <div class="flex flex-wrap items-center gap-3">
                        <span
                            class="rounded-full bg-blue-100 px-4 py-2 text-sm font-black text-blue-700 dark:bg-blue-400/10 dark:text-blue-300"
                        >
                            UI/UX Case Study
                        </span>

                        <span
                            class="rounded-full border border-slate-200 bg-white px-4 py-2 text-sm font-bold text-slate-500 dark:border-white/10 dark:bg-white/5 dark:text-slate-400"
                        >
                            Mobile Application
                        </span>

                        <span
                            class="rounded-full border border-slate-200 bg-white px-4 py-2 text-sm font-bold text-slate-500 dark:border-white/10 dark:bg-white/5 dark:text-slate-400"
                        >
                            Figma Design
                        </span>
                    </div>

                    <h1
                        class="mt-7 max-w-4xl text-4xl font-black leading-[1.03] tracking-[-0.055em] text-slate-950 sm:text-6xl lg:text-[4.3rem] dark:text-white"
                    >
                        LaporAja

                        <span
                            class="bg-gradient-to-r from-blue-500 via-sky-500 to-cyan-400 bg-clip-text text-transparent"
                        >
                            Mobile App
                        </span>

                        Design.
                    </h1>

                    <p
                        class="mt-7 max-w-3xl text-lg leading-8 text-slate-600 dark:text-slate-400"
                    >
                        A mobile application design for reporting
                        industrial machine damage, monitoring report
                        progress, checking maintenance queues, and
                        reviewing completed maintenance history.
                    </p>

                    <div class="mt-8 flex flex-wrap gap-2">
                        @foreach ([
                            'Figma',
                            'UI Design',
                            'UX Flow',
                            'Wireframe',
                            'Prototype',
                            'Mobile Design'
                        ] as $tag)
                            <span
                                class="rounded-full border border-blue-200 bg-blue-50 px-4 py-2 text-sm font-black text-blue-700 dark:border-blue-400/15 dark:bg-blue-400/[0.07] dark:text-blue-300"
                            >
                                {{ $tag }}
                            </span>
                        @endforeach
                    </div>
                </div>

                {{-- Project information --}}
                <aside
                    class="rounded-[1.75rem] border border-slate-200 bg-white p-6 shadow-[0_18px_60px_rgba(15,23,42,0.07)] dark:border-white/10 dark:bg-[#0f1b2b] dark:shadow-none"
                >
                    <p
                        class="font-mono text-xs font-black uppercase tracking-[0.22em] text-blue-600 dark:text-blue-400"
                    >
                        Explore Design
                    </p>

                    <h2
                        class="mt-3 text-2xl font-black text-slate-950 dark:text-white"
                    >
                        Figma Project
                    </h2>

                    <a
                        href="https://www.figma.com/design/Xj5Ru7uD6FqAFEcbK9lrGt/LaporAja?node-id=1-4&t=4xf2nDFp8Fj0J8g1-1"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="group mt-6 flex w-full items-center justify-between rounded-xl bg-blue-600 px-5 py-4 font-black text-white transition hover:-translate-y-0.5 hover:bg-blue-700 dark:bg-blue-500 dark:hover:bg-blue-400"
                    >
                        <div class="flex items-center gap-3">
                            <span
                                class="grid h-9 w-9 place-items-center rounded-lg bg-white/15 text-xs"
                            >
                                FG
                            </span>

                            <div>
                                <span class="block text-sm">
                                    Open Figma Design
                                </span>

                                <span
                                    class="mt-0.5 block text-[10px] font-semibold opacity-70"
                                >
                                    View screens and prototype
                                </span>
                            </div>
                        </div>

                        <span
                            class="transition group-hover:translate-x-1 group-hover:-translate-y-1"
                        >
                            ↗
                        </span>
                    </a>

                    <div
                        class="mt-6 space-y-4 border-t border-slate-200 pt-6 dark:border-white/10"
                    >
                        <div
                            class="flex items-center justify-between gap-4"
                        >
                            <span class="text-sm text-slate-400">
                                My Role
                            </span>

                            <span
                                class="text-right text-sm font-black text-slate-900 dark:text-white"
                            >
                                UI/UX Designer
                            </span>
                        </div>

                        <div
                            class="flex items-center justify-between gap-4"
                        >
                            <span class="text-sm text-slate-400">
                                Deliverable
                            </span>

                            <span
                                class="text-right text-sm font-black text-slate-900 dark:text-white"
                            >
                                High-Fidelity UI
                            </span>
                        </div>

                        <div
                            class="flex items-center justify-between gap-4"
                        >
                            <span class="text-sm text-slate-400">
                                Platform
                            </span>

                            <span
                                class="text-right text-sm font-black text-slate-900 dark:text-white"
                            >
                                Mobile Application
                            </span>
                        </div>

                        <div
                            class="flex items-center justify-between gap-4"
                        >
                            <span class="text-sm text-slate-400">
                                Status
                            </span>

                            <span
                                class="text-right text-sm font-black text-blue-600 dark:text-blue-400"
                            >
                                Design Case Study
                            </span>
                        </div>
                    </div>
                </aside>
            </section>

            {{-- ================================================== --}}
            {{-- PROJECT COVER --}}
            {{-- ================================================== --}}

            <section
                class="mt-14 overflow-hidden rounded-[2rem] border border-slate-200 bg-white p-3 shadow-[0_25px_80px_rgba(15,23,42,0.1)] dark:border-white/10 dark:bg-[#0f1b2b]"
            >
                <div
                    class="relative overflow-hidden rounded-[1.5rem] bg-gradient-to-br from-blue-100 via-sky-50 to-cyan-100 dark:from-blue-500/15 dark:via-[#0f1b2b] dark:to-cyan-500/15"
                >
                    <img
                        src="{{ asset('images/laporaja/laporaja-cover.png') }}"
                        alt="LaporAja mobile application design"
                        class="block aspect-[16/8] w-full object-cover object-center"
                        onerror="
                            this.style.display = 'none';
                            this.nextElementSibling.style.display = 'grid';
                        "
                    >

                    {{-- Fallback jika cover belum dimasukkan --}}
                    <div
                        class="hidden aspect-[16/8] place-items-center"
                    >
                        <div class="px-8 text-center">
                            <div
                                class="mx-auto grid h-20 w-20 place-items-center rounded-3xl bg-white text-3xl font-black text-blue-600 shadow-xl dark:bg-white/10 dark:text-blue-300"
                            >
                                LA
                            </div>

                            <h2
                                class="mt-6 text-3xl font-black text-slate-950 dark:text-white"
                            >
                                LaporAja Mobile App
                            </h2>

                            <p
                                class="mt-2 text-slate-500 dark:text-slate-400"
                            >
                                Add laporaja-cover.png to display the
                                project cover.
                            </p>
                        </div>
                    </div>
                </div>
            </section>

            {{-- ================================================== --}}
            {{-- OVERVIEW --}}
            {{-- ================================================== --}}

            <section
                class="mt-24 grid gap-8 lg:grid-cols-[0.38fr_1fr]"
            >
                <div>
                    <p
                        class="font-mono text-sm font-black uppercase tracking-[0.28em] text-blue-600 dark:text-blue-400"
                    >
                        Project Overview
                    </p>

                    <h2
                        class="mt-4 text-3xl font-black tracking-tight text-slate-950 sm:text-4xl dark:text-white"
                    >
                        A simpler machine damage reporting experience.
                    </h2>
                </div>

                <div
                    class="rounded-[1.75rem] border border-slate-200 bg-white p-7 sm:p-9 dark:border-white/10 dark:bg-[#0f1b2b]"
                >
                    <p
                        class="text-lg leading-9 text-slate-600 dark:text-slate-400"
                    >
                        LaporAja is designed to help employees report
                        machine problems directly through a mobile
                        application. Users select a machine, describe
                        the issue, upload supporting evidence, and send
                        the report to the maintenance team.
                    </p>

                    <p
                        class="mt-5 text-lg leading-9 text-slate-600 dark:text-slate-400"
                    >
                        The application also provides queue and history
                        information so users can monitor whether a
                        report is waiting, being processed, or already
                        completed.
                    </p>
                </div>
            </section>

            {{-- ================================================== --}}
            {{-- DESIGN GOALS --}}
            {{-- ================================================== --}}

            @php
                $goals = [
                    [
                        'number' => '01',
                        'title' => 'Simple Reporting',
                        'description' =>
                            'Provide a short and understandable reporting process for employees.',
                    ],
                    [
                        'number' => '02',
                        'title' => 'Clear Status',
                        'description' =>
                            'Show waiting, processing, and completed reports using clear visual indicators.',
                    ],
                    [
                        'number' => '03',
                        'title' => 'Visual Evidence',
                        'description' =>
                            'Allow users to upload files or take photos of damaged machines.',
                    ],
                    [
                        'number' => '04',
                        'title' => 'Accessible History',
                        'description' =>
                            'Make previous reports and machine maintenance history easier to access.',
                    ],
                ];
            @endphp

            <section class="mt-24">
                <p
                    class="font-mono text-sm font-black uppercase tracking-[0.28em] text-blue-600 dark:text-blue-400"
                >
                    Design Goals
                </p>

                <h2
                    class="mt-4 text-3xl font-black tracking-tight text-slate-950 sm:text-5xl dark:text-white"
                >
                    Designed for clarity and efficiency.
                </h2>

                <div
                    class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-4"
                >
                    @foreach ($goals as $goal)
                        <article
                            class="rounded-[1.5rem] border border-slate-200 bg-white p-6 transition duration-300 hover:-translate-y-1 hover:border-blue-300 hover:shadow-lg dark:border-white/10 dark:bg-[#0f1b2b] dark:hover:border-blue-400/30"
                        >
                            <span
                                class="font-mono text-sm font-black text-blue-500"
                            >
                                {{ $goal['number'] }}
                            </span>

                            <h3
                                class="mt-5 text-xl font-black text-slate-950 dark:text-white"
                            >
                                {{ $goal['title'] }}
                            </h3>

                            <p
                                class="mt-3 leading-7 text-slate-600 dark:text-slate-400"
                            >
                                {{ $goal['description'] }}
                            </p>
                        </article>
                    @endforeach
                </div>
            </section>

            {{-- ================================================== --}}
            {{-- MAIN FEATURES --}}
            {{-- ================================================== --}}

            @php
                $features = [
                    [
                        'title' => 'Home Dashboard',
                        'description' =>
                            'Displays report statistics and the latest machine maintenance history.',
                    ],
                    [
                        'title' => 'Damage Report Form',
                        'description' =>
                            'Users select a machine, describe the problem, and upload supporting evidence.',
                    ],
                    [
                        'title' => 'Queue & History',
                        'description' =>
                            'Shows reports grouped by waiting, processing, and completed status.',
                    ],
                    [
                        'title' => 'Report Details',
                        'description' =>
                            'Displays report ID, machine, submission date, description, status, and photo.',
                    ],
                    [
                        'title' => 'Success & Error Feedback',
                        'description' =>
                            'Provides confirmation when a report is sent successfully or fails to submit.',
                    ],
                    [
                        'title' => 'User Profile',
                        'description' =>
                            'Allows users to view and update personal account information.',
                    ],
                ];
            @endphp

            <section class="mt-24">
                <p
                    class="font-mono text-sm font-black uppercase tracking-[0.28em] text-blue-600 dark:text-blue-400"
                >
                    Main Features
                </p>

                <h2
                    class="mt-4 text-3xl font-black tracking-tight text-slate-950 sm:text-5xl dark:text-white"
                >
                    Core application screens.
                </h2>

                <div class="mt-10 grid gap-5 sm:grid-cols-2">
                    @foreach ($features as $index => $feature)
                        <article
                            class="group flex gap-5 rounded-[1.5rem] border border-slate-200 bg-white p-6 transition duration-300 hover:-translate-y-1 hover:border-blue-300 hover:shadow-lg dark:border-white/10 dark:bg-[#0f1b2b] dark:hover:border-blue-400/30"
                        >
                            <div
                                class="grid h-14 w-14 shrink-0 place-items-center rounded-2xl bg-blue-50 font-mono text-sm font-black text-blue-600 dark:bg-blue-400/[0.07] dark:text-blue-300"
                            >
                                {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                            </div>

                            <div>
                                <h3
                                    class="text-xl font-black text-slate-950 dark:text-white"
                                >
                                    {{ $feature['title'] }}
                                </h3>

                                <p
                                    class="mt-3 leading-7 text-slate-600 dark:text-slate-400"
                                >
                                    {{ $feature['description'] }}
                                </p>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>

            {{-- ====================================================== --}}
{{-- LANDSCAPE DESIGN GALLERY --}}
{{-- ====================================================== --}}

@php
    $gallery = [
        [
            'image' => 'images/laporaja/laporaja-1.png',
            'title' => 'Splash Screen',
            'category' => 'Brand Introduction',
        ],
        [
            'image' => 'images/laporaja/laporaja-2.png',
            'title' => 'Home & Profile',
            'category' => 'Main Interface',
        ],
        [
            'image' => 'images/laporaja/laporaja-3.png',
            'title' => 'Admin & User Form',
            'category' => 'Reporting Workflow',
        ],
        [
            'image' => 'images/laporaja/laporaja-4.png',
            'title' => 'User Form & Details',
            'category' => 'Submission Flow',
        ],
        [
            'image' => 'images/laporaja/laporaja-5.png',
            'title' => 'Admin Report View',
            'category' => 'Report Monitoring',
        ],
    ];
@endphp

<section
    class="relative mt-24 overflow-hidden border-t border-slate-200 pt-20 dark:border-white/10"
>
    {{-- Gallery heading --}}
    <div
        class="flex flex-col justify-between gap-6 sm:flex-row sm:items-end"
    >
        <div>
            <p
                class="font-mono text-sm font-black uppercase tracking-[0.28em] text-blue-600 dark:text-blue-400"
            >
                Design Gallery
            </p>

            <h2
                class="mt-4 text-3xl font-black tracking-[-0.045em] text-slate-950 sm:text-5xl dark:text-white"
            >
                A closer look.
            </h2>

            <p
                class="mt-4 max-w-xl leading-7 text-slate-600 dark:text-slate-400"
            >
                Explore five UI/UX showcase posters from the
                LaporAja mobile application.
            </p>
        </div>

        {{-- Navigation --}}
        <div class="flex items-center gap-3">
            <span
                id="gallery-counter"
                class="mr-2 hidden font-mono text-xs font-black text-slate-400 sm:block"
            >
                01 / {{ str_pad(count($gallery), 2, '0', STR_PAD_LEFT) }}
            </span>

            <button
                id="gallery-prev"
                type="button"
                aria-label="Previous design"
                class="grid h-11 w-11 place-items-center rounded-full border border-slate-200 bg-white text-lg font-black text-slate-700 shadow-sm transition hover:-translate-y-1 hover:border-blue-400 hover:bg-blue-500 hover:text-white dark:border-white/10 dark:bg-white/5 dark:text-white"
            >
                ←
            </button>

            <button
                id="gallery-next"
                type="button"
                aria-label="Next design"
                class="grid h-11 w-11 place-items-center rounded-full bg-slate-950 text-lg font-black text-white shadow-lg transition hover:-translate-y-1 hover:bg-blue-500 dark:bg-white dark:text-slate-950 dark:hover:bg-blue-300"
            >
                →
            </button>
        </div>
    </div>

    {{-- Landscape slider --}}
    <div
        id="laporaja-gallery"
        class="laporaja-gallery mt-10 flex snap-x snap-mandatory gap-5 overflow-x-auto pb-6"
    >
        @foreach ($gallery as $index => $item)
            <button
                type="button"
                data-gallery-item
                data-image="{{ asset($item['image']) }}"
                data-title="{{ $item['title'] }}"
                data-category="{{ $item['category'] }}"
                data-index="{{ $index }}"
                class="group relative w-[88%] shrink-0 snap-start text-left sm:w-[65%] md:w-[52%] lg:w-[38%] xl:w-[34%]"
            >
                <article
                    class="overflow-hidden rounded-[1.4rem] border border-slate-200 bg-white p-2 shadow-[0_12px_35px_rgba(15,23,42,0.07)] transition duration-500 group-hover:-translate-y-1.5 group-hover:border-blue-400 group-hover:shadow-[0_20px_50px_rgba(15,23,42,0.13)] dark:border-white/10 dark:bg-[#0f1b2b]"
                >
                    <div
                        class="relative aspect-[16/10] overflow-hidden rounded-[1.1rem] bg-slate-100 dark:bg-white/5"
                    >
                        <img
                            src="{{ asset($item['image']) }}"
                            alt="{{ $item['title'] }}"
                            loading="lazy"
                            class="h-full w-full object-cover object-center transition duration-700 group-hover:scale-[1.025]"
                            onerror="
                                this.style.display = 'none';
                                this.nextElementSibling.style.display = 'grid';
                            "
                        >

                        {{-- Fallback --}}
                        <div
                            class="absolute inset-0 hidden place-items-center bg-gradient-to-br from-blue-100 via-sky-50 to-cyan-100 dark:from-blue-500/10 dark:via-[#0f1b2b] dark:to-cyan-500/10"
                        >
                            <div class="px-5 text-center">
                                <span
                                    class="font-mono text-3xl font-black text-blue-500"
                                >
                                    {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                                </span>

                                <p
                                    class="mt-3 font-black text-slate-900 dark:text-white"
                                >
                                    {{ $item['title'] }}
                                </p>
                            </div>
                        </div>

                        {{-- Gradient overlay --}}
                        <div
                            class="pointer-events-none absolute inset-0 bg-gradient-to-t from-slate-950/85 via-slate-950/5 to-transparent"
                        ></div>

                        {{-- Number --}}
                        <span
                            class="absolute left-4 top-4 rounded-full border border-white/20 bg-slate-950/65 px-3 py-1.5 font-mono text-[10px] font-black text-white backdrop-blur-xl"
                        >
                            {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                        </span>

                        {{-- Open icon --}}
                        <span
                            class="absolute right-4 top-4 grid h-9 w-9 translate-y-2 place-items-center rounded-full bg-white text-xs font-black text-slate-950 opacity-0 shadow-xl transition duration-300 group-hover:translate-y-0 group-hover:opacity-100"
                        >
                            ↗
                        </span>

                        {{-- Caption --}}
                        <div
                            class="absolute inset-x-0 bottom-0 p-4"
                        >
                            <p
                                class="font-mono text-[9px] font-black uppercase tracking-[0.2em] text-blue-300"
                            >
                                {{ $item['category'] }}
                            </p>

                            <h3
                                class="mt-1 text-base font-black leading-tight text-white sm:text-lg"
                            >
                                {{ $item['title'] }}
                            </h3>
                        </div>
                    </div>
                </article>
            </button>
        @endforeach
    </div>
</section>
            {{-- ================================================== --}}
            {{-- CTA --}}
            {{-- ================================================== --}}

            <section
                class="relative mt-24 overflow-hidden rounded-[2rem] bg-gradient-to-br from-blue-600 via-sky-600 to-cyan-500 p-8 text-white sm:p-12"
            >
                <div
                    class="pointer-events-none absolute -right-20 -top-20 h-72 w-72 rounded-full bg-white/15 blur-[80px]"
                ></div>

                <div class="relative">
                    <p
                        class="font-mono text-sm font-black uppercase tracking-[0.25em] text-blue-100"
                    >
                        Explore More
                    </p>

                    <div
                        class="mt-5 flex flex-col justify-between gap-8 sm:flex-row sm:items-end"
                    >
                        <h2
                            class="max-w-3xl text-3xl font-black tracking-tight sm:text-5xl"
                        >
                            Discover more projects in my portfolio.
                        </h2>

                        <a
                            href="{{ route('home') }}#projects"
                            class="inline-flex w-fit shrink-0 items-center gap-3 rounded-full bg-white px-7 py-3.5 font-black text-slate-950 transition hover:-translate-y-1"
                        >
                            Back to Projects
                            <span>→</span>
                        </a>
                    </div>
                </div>
            </section>
        </div>
    </main>

    {{-- ====================================================== --}}
    {{-- FOOTER --}}
    {{-- ====================================================== --}}

    <footer
        class="border-t border-slate-200 bg-white px-6 py-8 dark:border-white/10 dark:bg-[#08111f]"
    >
        <div
            class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-4 text-center text-sm text-slate-500 sm:flex-row sm:text-left"
        >
            <p>
                © {{ date('Y') }} Ainaya Nurfaddilah.
            </p>

            <p>
                LaporAja UI/UX Design Case Study.
            </p>
        </div>
    </footer>

    {{-- ====================================================== --}}
    {{-- LIGHTBOX --}}
    {{-- ====================================================== --}}

    <div
        id="gallery-lightbox"
        class="fixed inset-0 z-[9999] hidden items-center justify-center bg-slate-950/95 p-4 backdrop-blur-xl sm:p-6"
        aria-hidden="true"
        role="dialog"
        aria-modal="true"
    >
        <div
            class="absolute inset-x-0 top-0 z-30 flex items-center justify-between gap-4 p-4 sm:p-6"
        >
            <button
                id="lightbox-back"
                type="button"
                class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-5 py-2.5 text-sm font-black text-white backdrop-blur-xl transition hover:bg-white hover:text-slate-950"
            >
                <span>←</span>
                Back to Gallery
            </button>

            <button
                id="lightbox-close"
                type="button"
                aria-label="Close design"
                class="grid h-11 w-11 place-items-center rounded-full border border-white/15 bg-white/10 text-xl font-black text-white backdrop-blur-xl transition hover:rotate-90 hover:bg-white hover:text-slate-950"
            >
                ✕
            </button>
        </div>

        <button
            id="lightbox-prev"
            type="button"
            aria-label="Previous design"
            class="absolute left-3 top-1/2 z-30 grid h-11 w-11 -translate-y-1/2 place-items-center rounded-full border border-white/15 bg-white/10 text-xl font-black text-white backdrop-blur-xl transition hover:bg-white hover:text-slate-950 sm:left-6"
        >
            ←
        </button>

        <button
            id="lightbox-next"
            type="button"
            aria-label="Next design"
            class="absolute right-3 top-1/2 z-30 grid h-11 w-11 -translate-y-1/2 place-items-center rounded-full border border-white/15 bg-white/10 text-xl font-black text-white backdrop-blur-xl transition hover:bg-white hover:text-slate-950 sm:right-6"
        >
            →
        </button>

        <div
            class="relative flex max-h-[90vh] w-full max-w-6xl flex-col items-center justify-center pt-16"
        >
            <div
                class="flex max-h-[76vh] w-full items-center justify-center overflow-hidden rounded-[1.5rem] border border-white/10 bg-black/30"
            >
                <img
                    id="lightbox-image"
                    src=""
                    alt=""
                    class="max-h-[76vh] max-w-full object-contain"
                >
            </div>

            <div
                class="mt-4 flex w-full justify-between gap-4"
            >
                <div>
                    <p
                        id="lightbox-category"
                        class="font-mono text-[10px] font-black uppercase tracking-[0.22em] text-blue-400"
                    ></p>

                    <h3
                        id="lightbox-title"
                        class="mt-1 text-lg font-black text-white"
                    ></h3>
                </div>

                <p
                    id="lightbox-counter"
                    class="font-mono text-xs font-black text-slate-400"
                ></p>
            </div>
        </div>
    </div>

    {{-- ====================================================== --}}
    {{-- JAVASCRIPT --}}
    {{-- ====================================================== --}}

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const themeButton =
                document.getElementById('theme-toggle');

            themeButton?.addEventListener('click', () => {
                const isDark =
                    document.documentElement.classList.toggle('dark');

                const theme =
                    isDark ? 'dark' : 'light';

                document.documentElement.style.colorScheme =
                    theme;

                localStorage.setItem(
                    'portfolio-theme',
                    theme
                );
            });

            const slider =
                document.getElementById('laporaja-gallery');

            const previousButton =
                document.getElementById('gallery-prev');

            const nextButton =
                document.getElementById('gallery-next');

            const galleryCounter =
                document.getElementById('gallery-counter');

            const galleryItems = Array.from(
                document.querySelectorAll('[data-gallery-item]')
            );

            const getScrollAmount = () => {
                const firstItem = galleryItems[0];

                if (!slider || !firstItem) {
                    return 0;
                }

                const style =
                    window.getComputedStyle(slider);

                const gap =
                    Number.parseFloat(
                        style.columnGap ||
                        style.gap ||
                        '0'
                    );

                return firstItem.offsetWidth + gap;
            };

            const updateCounter = () => {
                if (
                    !slider ||
                    !galleryCounter ||
                    galleryItems.length === 0
                ) {
                    return;
                }

                const amount = getScrollAmount();

                const index =
                    amount > 0
                        ? Math.round(slider.scrollLeft / amount)
                        : 0;

                const safeIndex =
                    Math.min(
                        Math.max(index, 0),
                        galleryItems.length - 1
                    );

                galleryCounter.textContent =
                    `${String(safeIndex + 1).padStart(2, '0')} / ` +
                    `${String(galleryItems.length).padStart(2, '0')}`;
            };

            previousButton?.addEventListener('click', () => {
                slider?.scrollBy({
                    left: -getScrollAmount(),
                    behavior: 'smooth',
                });
            });

            nextButton?.addEventListener('click', () => {
                slider?.scrollBy({
                    left: getScrollAmount(),
                    behavior: 'smooth',
                });
            });

            slider?.addEventListener(
                'scroll',
                updateCounter,
                { passive: true }
            );

            const lightbox =
                document.getElementById('gallery-lightbox');

            const lightboxImage =
                document.getElementById('lightbox-image');

            const lightboxTitle =
                document.getElementById('lightbox-title');

            const lightboxCategory =
                document.getElementById('lightbox-category');

            const lightboxCounter =
                document.getElementById('lightbox-counter');

            const lightboxBack =
                document.getElementById('lightbox-back');

            const lightboxClose =
                document.getElementById('lightbox-close');

            const lightboxPrevious =
                document.getElementById('lightbox-prev');

            const lightboxNext =
                document.getElementById('lightbox-next');

            let activeIndex = 0;

            const updateLightbox = () => {
                const item = galleryItems[activeIndex];

                if (!item || !lightboxImage) {
                    return;
                }

                const image =
                    item.dataset.image || '';

                const title =
                    item.dataset.title || 'Design Screen';

                const category =
                    item.dataset.category || 'Design Gallery';

                lightboxImage.src = image;
                lightboxImage.alt = title;

                if (lightboxTitle) {
                    lightboxTitle.textContent = title;
                }

                if (lightboxCategory) {
                    lightboxCategory.textContent = category;
                }

                if (lightboxCounter) {
                    lightboxCounter.textContent =
                        `${String(activeIndex + 1).padStart(2, '0')} / ` +
                        `${String(galleryItems.length).padStart(2, '0')}`;
                }
            };

            const openLightbox = (index) => {
                if (!lightbox) {
                    return;
                }

                activeIndex = index;
                updateLightbox();

                lightbox.classList.remove('hidden');
                lightbox.classList.add('flex');

                document.body.classList.add('lightbox-open');
            };

            const closeLightbox = () => {
                if (!lightbox || !lightboxImage) {
                    return;
                }

                lightbox.classList.add('hidden');
                lightbox.classList.remove('flex');

                lightboxImage.src = '';

                document.body.classList.remove('lightbox-open');
            };

            const showPrevious = () => {
                activeIndex =
                    activeIndex === 0
                        ? galleryItems.length - 1
                        : activeIndex - 1;

                updateLightbox();
            };

            const showNext = () => {
                activeIndex =
                    activeIndex === galleryItems.length - 1
                        ? 0
                        : activeIndex + 1;

                updateLightbox();
            };

            galleryItems.forEach((item, index) => {
                item.addEventListener(
                    'click',
                    () => openLightbox(index)
                );
            });

            lightboxBack?.addEventListener(
                'click',
                closeLightbox
            );

            lightboxClose?.addEventListener(
                'click',
                closeLightbox
            );

            lightboxPrevious?.addEventListener(
                'click',
                showPrevious
            );

            lightboxNext?.addEventListener(
                'click',
                showNext
            );

            document.addEventListener('keydown', (event) => {
                if (
                    !lightbox?.classList.contains('flex')
                ) {
                    return;
                }

                if (event.key === 'Escape') {
                    closeLightbox();
                }

                if (event.key === 'ArrowLeft') {
                    showPrevious();
                }

                if (event.key === 'ArrowRight') {
                    showNext();
                }
            });

            updateCounter();
        });
    </script>
</body>
</html>