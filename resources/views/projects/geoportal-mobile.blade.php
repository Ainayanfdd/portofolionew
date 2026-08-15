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
        content="Geoportal Perkimtan Mobile case study by Ainaya Nurfaddilah."
    >

    <title>
        Geoportal Perkimtan Mobile | Ainaya Portfolio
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
        'resources/js/app.jsx'
    ])

    <style>
        .geo-gallery {
            scrollbar-width: none;
            scroll-behavior: smooth;
            overscroll-behavior-inline: contain;
            cursor: grab;
        }

        .geo-gallery:active {
            cursor: grabbing;
        }

        .geo-gallery::-webkit-scrollbar {
            display: none;
        }

        body.lightbox-open {
            overflow: hidden;
        }
    </style>
</head>

<body
    class="min-h-screen overflow-x-hidden bg-[#f8fafc] text-slate-950 antialiased transition-colors duration-300 dark:bg-[#0b0f19] dark:text-white"
>
    {{-- ====================================================== --}}
    {{-- NAVIGATION --}}
    {{-- ====================================================== --}}

    <nav
        class="fixed inset-x-0 top-0 z-[100] px-4 pt-3 sm:px-6"
    >
        <div
            class="mx-auto flex h-[72px] max-w-6xl items-center justify-between rounded-[1.35rem] border border-slate-200/80 bg-white/90 px-4 shadow-[0_15px_45px_rgba(15,23,42,0.08)] backdrop-blur-2xl sm:px-5 dark:border-white/10 dark:bg-[#101522]/90"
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
                        Ainaya<span class="text-emerald-500">.</span>
                    </span>

                    <span
                        class="mt-1 block text-[10px] font-bold uppercase tracking-[0.2em] text-slate-400"
                    >
                        Project Case Study
                    </span>
                </span>
            </a>

            <div class="flex items-center gap-2">
                <a
                    href="{{ route('home') }}#projects"
                    class="hidden items-center gap-2 rounded-full border border-slate-200 bg-white px-5 py-2.5 text-sm font-black text-slate-700 transition hover:-translate-y-0.5 hover:border-emerald-400 hover:text-emerald-600 sm:inline-flex dark:border-white/10 dark:bg-white/5 dark:text-white dark:hover:text-emerald-300"
                >
                    <span>←</span>
                    Back to Projects
                </a>

                <button
                    type="button"
                    id="theme-toggle"
                    aria-label="Toggle theme"
                    class="grid h-11 w-11 place-items-center rounded-2xl border border-slate-200 bg-white text-slate-700 shadow-sm transition hover:rotate-6 hover:border-emerald-400 hover:text-emerald-600 dark:border-white/10 dark:bg-white/5 dark:text-slate-300"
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
    {{-- MAIN CONTENT --}}
    {{-- ====================================================== --}}

    <main class="px-5 pb-24 pt-32 sm:px-6">
        <div class="mx-auto max-w-6xl">
            {{-- Breadcrumb --}}
            <div
                class="flex flex-wrap items-center gap-2 text-sm font-bold text-slate-400"
            >
                <a
                    href="{{ route('home') }}"
                    class="transition hover:text-emerald-500"
                >
                    Home
                </a>

                <span>/</span>

                <a
                    href="{{ route('home') }}#projects"
                    class="transition hover:text-emerald-500"
                >
                    Projects
                </a>

                <span>/</span>

                <span
                    class="text-emerald-600 dark:text-emerald-400"
                >
                    Geoportal Mobile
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
                            class="rounded-full bg-emerald-100 px-4 py-2 text-sm font-black text-emerald-700 dark:bg-emerald-400/10 dark:text-emerald-300"
                        >
                            Mobile Development
                        </span>

                        <span
                            class="rounded-full border border-slate-200 bg-white px-4 py-2 text-sm font-bold text-slate-500 dark:border-white/10 dark:bg-white/5 dark:text-slate-400"
                        >
                            PBL Project
                        </span>

                        <span
                            class="rounded-full border border-slate-200 bg-white px-4 py-2 text-sm font-bold text-slate-500 dark:border-white/10 dark:bg-white/5 dark:text-slate-400"
                        >
                            2025
                        </span>
                    </div>

                    <h1
                        class="mt-7 max-w-4xl text-4xl font-black leading-[1.03] tracking-[-0.055em] text-slate-950 sm:text-6xl lg:text-[4.3rem] dark:text-white"
                    >
                        Geoportal

                        <span
                            class="bg-gradient-to-r from-emerald-500 via-teal-500 to-sky-500 bg-clip-text text-transparent"
                        >
                            Perkimtan
                        </span>

                        Mobile.
                    </h1>

                    <p
                        class="mt-7 max-w-3xl text-lg leading-8 text-slate-600 dark:text-slate-400"
                    >
                        A mobile geographic information system designed
                        to provide accessible and centralized spatial
                        information about housing, settlements,
                        infrastructure, and public utilities in Batam.
                    </p>

                    <div class="mt-8 flex flex-wrap gap-2">
                        @foreach ([
                            'Flutter',
                            'Dart',
                            'Firebase',
                            'Firebase Auth',
                            'Supabase Storage',
                            'Agile Scrum'
                        ] as $technology)
                            <span
                                class="rounded-full border border-emerald-200 bg-emerald-50 px-4 py-2 text-sm font-black text-emerald-700 dark:border-emerald-400/15 dark:bg-emerald-400/[0.07] dark:text-emerald-300"
                            >
                                {{ $technology }}
                            </span>
                        @endforeach
                    </div>
                </div>

              {{-- Project information --}}
<aside
    class="rounded-[1.75rem] border border-slate-200 bg-white p-6 shadow-[0_18px_60px_rgba(15,23,42,0.07)] dark:border-white/10 dark:bg-[#111724] dark:shadow-none"
>
    <p
        class="font-mono text-xs font-black uppercase tracking-[0.22em] text-emerald-600 dark:text-emerald-400"
    >
        Explore Project
    </p>

    <h2
        class="mt-3 text-2xl font-black text-slate-950 dark:text-white"
    >
        Project Links
    </h2>

    <div class="mt-6 space-y-3">
        {{-- GitHub --}}
        <a
            href="https://github.com/fadliaditya06/Geoportal-Mobile"
            target="_blank"
            rel="noopener noreferrer"
            class="group flex w-full items-center justify-between rounded-xl bg-slate-950 px-5 py-4 font-black text-white transition duration-300 hover:-translate-y-0.5 hover:bg-emerald-500 dark:bg-white dark:text-slate-950 dark:hover:bg-emerald-300"
        >
            <div class="flex items-center gap-3">
                <span
                    class="grid h-9 w-9 place-items-center rounded-lg bg-white/10 text-sm dark:bg-slate-950/10"
                >
                    GH
                </span>

                <div>
                    <span class="block text-sm">
                        GitHub Repository
                    </span>

                    <span
                        class="mt-0.5 block text-[10px] font-semibold opacity-60"
                    >
                        View source code
                    </span>
                </div>
            </div>

            <span
                class="transition duration-300 group-hover:translate-x-1 group-hover:-translate-y-1"
            >
                ↗
            </span>
        </a>

        {{-- Figma --}}
        <a
            href="https://www.figma.com/design/gSMkXfxqkDFYhTHjld6d7g/GeoportalParkimtan?node-id=32-5&t=SmYlGC60DgISuI0E-1"
            target="_blank"
            rel="noopener noreferrer"
            class="group flex w-full items-center justify-between rounded-xl border border-slate-200 bg-white px-5 py-4 font-black text-slate-800 transition duration-300 hover:-translate-y-0.5 hover:border-violet-400 hover:bg-violet-500 hover:text-white dark:border-white/10 dark:bg-white/5 dark:text-white dark:hover:border-violet-400 dark:hover:bg-violet-500"
        >
            <div class="flex items-center gap-3">
                <span
                    class="grid h-9 w-9 place-items-center rounded-lg bg-violet-100 text-sm text-violet-600 transition group-hover:bg-white/15 group-hover:text-white dark:bg-violet-400/10 dark:text-violet-300"
                >
                    FG
                </span>

                <div>
                    <span class="block text-sm">
                        Figma Design
                    </span>

                    <span
                        class="mt-0.5 block text-[10px] font-semibold opacity-60"
                    >
                        View prototype and UI
                    </span>
                </div>
            </div>

            <span
                class="transition duration-300 group-hover:translate-x-1 group-hover:-translate-y-1"
            >
                ↗
            </span>
        </a>
    </div>

    <div
        class="mt-6 space-y-4 border-t border-slate-200 pt-6 dark:border-white/10"
    >
        <div
            class="flex items-center justify-between gap-3"
        >
            <span class="text-sm text-slate-400">
                My Role
            </span>

            <span
                class="text-right text-sm font-black text-slate-900 dark:text-white"
            >
                UI/UX & Frontend
            </span>
        </div>

        <div
            class="flex items-center justify-between gap-3"
        >
            <span class="text-sm text-slate-400">
                Method
            </span>

            <span
                class="text-right text-sm font-black text-slate-900 dark:text-white"
            >
                Agile Scrum
            </span>
        </div>

        <div
            class="flex items-center justify-between gap-3"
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
            class="flex items-center justify-between gap-3"
        >
            <span class="text-sm text-slate-400">
                Team
            </span>

            <span
                class="text-right text-sm font-black text-slate-900 dark:text-white"
            >
                4 Members
            </span>
        </div>
    </div>
</aside>
            </section>

            {{-- ================================================== --}}
            {{-- PROJECT COVER --}}
            {{-- ================================================== --}}

            <section
                class="mt-14 overflow-hidden rounded-[2rem] border border-slate-200 bg-white p-3 shadow-[0_25px_80px_rgba(15,23,42,0.1)] dark:border-white/10 dark:bg-[#111724]"
            >
                <div
                    class="relative overflow-hidden rounded-[1.5rem] bg-gradient-to-br from-emerald-100 via-teal-50 to-sky-100 dark:from-emerald-500/15 dark:via-[#111724] dark:to-sky-500/15"
                >
                    <img
                        src="{{ asset('images/geoportal/geoportal cover.png') }}"
                        alt="Geoportal Perkimtan Mobile preview"
                        class="block aspect-[16/8] w-full object-cover object-center"
                        onerror="
                            this.style.display = 'none';
                            this.nextElementSibling.style.display = 'grid';
                        "
                    >

                    <div
                        class="hidden aspect-[16/8] place-items-center"
                    >
                        <div class="text-center">
                            <div
                                class="mx-auto grid h-20 w-20 place-items-center rounded-3xl bg-white text-3xl font-black text-emerald-600 shadow-xl dark:bg-white/10 dark:text-emerald-300"
                            >
                                GP
                            </div>

                            <h2
                                class="mt-6 text-3xl font-black text-slate-950 dark:text-white"
                            >
                                Geoportal Perkimtan Mobile
                            </h2>

                            <p
                                class="mt-2 text-slate-500 dark:text-slate-400"
                            >
                                Add geoportal cover.png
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
                        class="font-mono text-sm font-black uppercase tracking-[0.28em] text-emerald-600 dark:text-emerald-400"
                    >
                        Project Overview
                    </p>

                    <h2
                        class="mt-4 text-3xl font-black tracking-tight text-slate-950 sm:text-4xl dark:text-white"
                    >
                        Spatial information in one mobile platform.
                    </h2>
                </div>

                <div
                    class="rounded-[1.75rem] border border-slate-200 bg-white p-7 sm:p-9 dark:border-white/10 dark:bg-[#111724]"
                >
                    <p
                        class="text-lg leading-9 text-slate-600 dark:text-slate-400"
                    >
                        Geoportal Perkimtan was developed to centralize
                        housing and settlement data and make spatial
                        information easier to access through mobile
                        devices.
                    </p>

                    <p
                        class="mt-5 text-lg leading-9 text-slate-600 dark:text-slate-400"
                    >
                        The application presents an interactive map,
                        location information, housing data,
                        infrastructure information, and public utility
                        data to support planning and evaluation in
                        Batam.
                    </p>
                </div>
            </section>

            {{-- ================================================== --}}
            {{-- MY CONTRIBUTION --}}
            {{-- ================================================== --}}

            <section class="mt-24">
                <p
                    class="font-mono text-sm font-black uppercase tracking-[0.28em] text-emerald-600 dark:text-emerald-400"
                >
                    My Contribution
                </p>

                <h2
                    class="mt-4 max-w-4xl text-3xl font-black tracking-tight text-slate-950 sm:text-5xl dark:text-white"
                >
                    From system analysis to frontend implementation.
                </h2>

                @php
                    $contributions = [
                        [
                            'number' => '01',
                            'title' => 'Requirement Analysis',
                            'description' =>
                                'Contributed to functional and non-functional requirements and the overall system concept.',
                        ],
                        [
                            'number' => '02',
                            'title' => 'System Modelling',
                            'description' =>
                                'Created use cases, use case scenarios, ERD, and the relational database schema.',
                        ],
                        [
                            'number' => '03',
                            'title' => 'UI/UX Design',
                            'description' =>
                                'Created wireframes, high-fidelity mockups, and an interactive application prototype.',
                        ],
                        [
                            'number' => '04',
                            'title' => 'Frontend Development',
                            'description' =>
                                'Implemented several user interfaces and application flows using Flutter.',
                        ],
                        [
                            'number' => '05',
                            'title' => 'Testing Documentation',
                            'description' =>
                                'Prepared application testing documentation and supported product evaluation.',
                        ],
                        [
                            'number' => '06',
                            'title' => 'Product Demonstration',
                            'description' =>
                                'Produced the application demo video and contributed to the final PBL report.',
                        ],
                    ];
                @endphp

                <div
                    class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-3"
                >
                    @foreach ($contributions as $item)
                        <article
                            class="rounded-[1.5rem] border border-slate-200 bg-white p-6 transition duration-300 hover:-translate-y-1 hover:border-emerald-300 hover:shadow-lg dark:border-white/10 dark:bg-[#111724] dark:hover:border-emerald-400/30"
                        >
                            <span
                                class="font-mono text-sm font-black text-emerald-500"
                            >
                                {{ $item['number'] }}
                            </span>

                            <h3
                                class="mt-5 text-xl font-black text-slate-950 dark:text-white"
                            >
                                {{ $item['title'] }}
                            </h3>

                            <p
                                class="mt-3 leading-7 text-slate-600 dark:text-slate-400"
                            >
                                {{ $item['description'] }}
                            </p>
                        </article>
                    @endforeach
                </div>
            </section>

            {{-- ================================================== --}}
            {{-- MAIN FEATURES --}}
            {{-- ================================================== --}}

            <section class="mt-24">
                <div
                    class="flex flex-col justify-between gap-5 sm:flex-row sm:items-end"
                >
                    <div>
                        <p
                            class="font-mono text-sm font-black uppercase tracking-[0.28em] text-emerald-600 dark:text-emerald-400"
                        >
                            Main Features
                        </p>

                        <h2
                            class="mt-4 text-3xl font-black tracking-tight text-slate-950 sm:text-5xl dark:text-white"
                        >
                            Core application capabilities.
                        </h2>
                    </div>

                    <p
                        class="max-w-md leading-7 text-slate-500 dark:text-slate-400"
                    >
                        Features designed for both public users and
                        application administrators.
                    </p>
                </div>

                @php
                    $features = [
                        [
                            'title' => 'User Authentication',
                            'description' =>
                                'Secure registration and login using Firebase Authentication.',
                        ],
                        [
                            'title' => 'Interactive Map',
                            'description' =>
                                'View housing and settlement information through an interactive spatial map.',
                        ],
                        [
                            'title' => 'Location Search',
                            'description' =>
                                'Search available locations and access detailed spatial information.',
                        ],
                        [
                            'title' => 'Spatial Data',
                            'description' =>
                                'Access centralized housing, infrastructure, and public utility data.',
                        ],
                        [
                            'title' => 'Data Submission',
                            'description' =>
                                'Users can submit general information and spatial data through the application.',
                        ],
                        [
                            'title' => 'Coordinate Input',
                            'description' =>
                                'Add and manage coordinate data associated with housing and settlement objects.',
                        ],
                        [
                            'title' => 'Admin Validation',
                            'description' =>
                                'Administrators can review, approve, or reject submitted user data.',
                        ],
                        [
                            'title' => 'File Management',
                            'description' =>
                                'Upload and manage supporting images and documents using cloud storage.',
                        ],
                    ];
                @endphp

                <div class="mt-10 grid gap-5 sm:grid-cols-2">
                    @foreach ($features as $index => $feature)
                        <article
                            class="group flex gap-5 rounded-[1.5rem] border border-slate-200 bg-white p-6 transition duration-300 hover:-translate-y-1 hover:border-emerald-300 hover:shadow-lg dark:border-white/10 dark:bg-[#111724] dark:hover:border-emerald-400/30"
                        >
                            <div
                                class="grid h-14 w-14 shrink-0 place-items-center rounded-2xl bg-emerald-50 font-mono text-sm font-black text-emerald-600 dark:bg-emerald-400/[0.07] dark:text-emerald-300"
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

            {{-- ================================================== --}}
            {{-- TECHNOLOGY --}}
            {{-- ================================================== --}}

            <section
                class="mt-24 rounded-[2rem] border border-slate-200 bg-white p-7 sm:p-10 dark:border-white/10 dark:bg-[#111724]"
            >
                <p
                    class="font-mono text-sm font-black uppercase tracking-[0.28em] text-emerald-600 dark:text-emerald-400"
                >
                    Technology Stack
                </p>

                <h2
                    class="mt-4 text-3xl font-black tracking-tight text-slate-950 sm:text-5xl dark:text-white"
                >
                    Built for a mobile GIS experience.
                </h2>

                @php
                    $stacks = [
                        [
                            'title' => 'Flutter',
                            'description' =>
                                'Cross-platform framework used to build the mobile interface.',
                        ],
                        [
                            'title' => 'Dart',
                            'description' =>
                                'Primary programming language used throughout the application.',
                        ],
                        [
                            'title' => 'Firebase',
                            'description' =>
                                'Used for NoSQL data management and real-time application data.',
                        ],
                        [
                            'title' => 'Firebase Auth',
                            'description' =>
                                'Manages secure user registration and authentication.',
                        ],
                        [
                            'title' => 'Supabase Storage',
                            'description' =>
                                'Cloud storage for images, documents, and supporting files.',
                        ],
                        [
                            'title' => 'Visual Studio Code',
                            'description' =>
                                'Primary code editor used during application development.',
                        ],
                    ];
                @endphp

                <div
                    class="mt-10 grid gap-4 sm:grid-cols-2 lg:grid-cols-3"
                >
                    @foreach ($stacks as $stack)
                        <article
                            class="rounded-2xl border border-slate-200 bg-slate-50 p-5 dark:border-white/10 dark:bg-white/[0.025]"
                        >
                            <h3
                                class="text-lg font-black text-slate-950 dark:text-white"
                            >
                                {{ $stack['title'] }}
                            </h3>

                            <p
                                class="mt-3 text-sm leading-6 text-slate-600 dark:text-slate-400"
                            >
                                {{ $stack['description'] }}
                            </p>
                        </article>
                    @endforeach
                </div>
            </section>

            {{-- ====================================================== --}}
{{-- LANDSCAPE PROJECT GALLERY --}}
{{-- ====================================================== --}}

@php
    $gallery = [
        [
            'image' => 'images/geoportal/geoportal-1.png',
            'title' => 'Splash & Onboarding',
            'category' => 'Getting Started',
        ],
        [
            'image' => 'images/geoportal/geoportal-2.png',
            'title' => 'Login & Registration',
            'category' => 'Authentication',
        ],
        [
            'image' => 'images/geoportal/geoportal-3.png',
            'title' => 'Home, Profile & Validation',
            'category' => 'Main Interface',
        ],
        [
            'image' => 'images/geoportal/geoportal-4.png',
            'title' => 'Map View & Data Detail',
            'category' => 'Spatial Information',
        ],
    ];
@endphp

<section
    class="relative mt-24 overflow-hidden border-t border-slate-200 pt-20 dark:border-white/10"
>
    {{-- Gallery header --}}
    <div
        class="flex flex-col justify-between gap-6 sm:flex-row sm:items-end"
    >
        <div>
            <p
                class="font-mono text-sm font-black uppercase tracking-[0.28em] text-emerald-600 dark:text-emerald-400"
            >
                Project Gallery
            </p>

            <h2
                class="mt-4 text-3xl font-black tracking-[-0.045em] text-slate-950 sm:text-5xl dark:text-white"
            >
                A closer look.
            </h2>

            <p
                class="mt-4 max-w-xl leading-7 text-slate-600 dark:text-slate-400"
            >
                Explore four main interface showcases from the
                Geoportal Perkimtan mobile application.
            </p>
        </div>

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
                aria-label="Previous gallery image"
                class="grid h-11 w-11 place-items-center rounded-full border border-slate-200 bg-white text-lg font-black text-slate-700 shadow-sm transition hover:-translate-y-1 hover:border-emerald-400 hover:bg-emerald-500 hover:text-white dark:border-white/10 dark:bg-white/5 dark:text-white"
            >
                ←
            </button>

            <button
                id="gallery-next"
                type="button"
                aria-label="Next gallery image"
                class="grid h-11 w-11 place-items-center rounded-full bg-slate-950 text-lg font-black text-white shadow-lg transition hover:-translate-y-1 hover:bg-emerald-500 dark:bg-white dark:text-slate-950 dark:hover:bg-emerald-300"
            >
                →
            </button>
        </div>
    </div>

    {{-- Gallery slider --}}
    <div
        id="geo-gallery"
        class="geo-gallery mt-10 flex snap-x snap-mandatory gap-5 overflow-x-auto pb-6"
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
                    class="overflow-hidden rounded-[1.4rem] border border-slate-200 bg-white p-2 shadow-[0_12px_35px_rgba(15,23,42,0.07)] transition duration-500 group-hover:-translate-y-1.5 group-hover:border-emerald-400 group-hover:shadow-[0_20px_50px_rgba(15,23,42,0.13)] dark:border-white/10 dark:bg-[#111724]"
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

                        {{-- Image fallback --}}
                        <div
                            class="absolute inset-0 hidden place-items-center bg-gradient-to-br from-emerald-100 via-teal-50 to-sky-100 dark:from-emerald-500/10 dark:via-[#111724] dark:to-sky-500/10"
                        >
                            <div class="text-center">
                                <span
                                    class="font-mono text-3xl font-black text-emerald-500"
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

                        {{-- Overlay --}}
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

                        {{-- Bottom information --}}
                        <div
                            class="absolute inset-x-0 bottom-0 p-4"
                        >
                            <p
                                class="font-mono text-[9px] font-black uppercase tracking-[0.2em] text-emerald-300"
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
            {{-- BOTTOM CTA --}}
            {{-- ================================================== --}}

            <section
                class="relative mt-24 overflow-hidden rounded-[2rem] bg-gradient-to-br from-emerald-500 via-teal-600 to-sky-600 p-8 text-white sm:p-12"
            >
                <div
                    class="pointer-events-none absolute -right-20 -top-20 h-72 w-72 rounded-full bg-white/15 blur-[80px]"
                ></div>

                <div class="relative">
                    <p
                        class="font-mono text-sm font-black uppercase tracking-[0.25em] text-emerald-100"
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
        class="border-t border-slate-200 bg-white px-6 py-8 dark:border-white/10 dark:bg-[#0b0f19]"
    >
        <div
            class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-4 text-center text-sm text-slate-500 sm:flex-row sm:text-left"
        >
            <p>
                © {{ date('Y') }} Ainaya Nurfaddilah.
            </p>

            <p>
                Geoportal Perkimtan Mobile Case Study.
            </p>
        </div>
    </footer>

    {{-- ====================================================== --}}
    {{-- GALLERY LIGHTBOX --}}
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
                aria-label="Close screenshot"
                class="grid h-11 w-11 place-items-center rounded-full border border-white/15 bg-white/10 text-xl font-black text-white backdrop-blur-xl transition hover:rotate-90 hover:bg-white hover:text-slate-950"
            >
                ✕
            </button>
        </div>

        <button
            id="lightbox-prev"
            type="button"
            aria-label="Previous screenshot"
            class="absolute left-3 top-1/2 z-30 grid h-11 w-11 -translate-y-1/2 place-items-center rounded-full border border-white/15 bg-white/10 text-xl font-black text-white backdrop-blur-xl transition hover:bg-white hover:text-slate-950 sm:left-6"
        >
            ←
        </button>

        <button
            id="lightbox-next"
            type="button"
            aria-label="Next screenshot"
            class="absolute right-3 top-1/2 z-30 grid h-11 w-11 -translate-y-1/2 place-items-center rounded-full border border-white/15 bg-white/10 text-xl font-black text-white backdrop-blur-xl transition hover:bg-white hover:text-slate-950 sm:right-6"
        >
            →
        </button>

        <div
            class="relative flex max-h-[90vh] w-full max-w-6xl flex-col items-center justify-center pt-16"
        >
            <div
                class="flex max-h-[76vh] w-full items-center justify-center overflow-hidden rounded-[1.5rem] border border-white/10 bg-black/30 shadow-[0_30px_100px_rgba(0,0,0,0.6)]"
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
                        class="font-mono text-[10px] font-black uppercase tracking-[0.22em] text-emerald-400"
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
            /*
            |--------------------------------------------------------------------------
            | Theme
            |--------------------------------------------------------------------------
            */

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

            /*
            |--------------------------------------------------------------------------
            | Gallery slider
            |--------------------------------------------------------------------------
            */

            const slider =
                document.getElementById('geo-gallery');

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

                galleryCounter.textContent =
                    `${String(index + 1).padStart(2, '0')} / ` +
                    `${String(galleryItems.length).padStart(2, '0')}`;
            };

            previousButton?.addEventListener(
                'click',
                () => {
                    slider?.scrollBy({
                        left: -getScrollAmount(),
                        behavior: 'smooth',
                    });
                }
            );

            nextButton?.addEventListener(
                'click',
                () => {
                    slider?.scrollBy({
                        left: getScrollAmount(),
                        behavior: 'smooth',
                    });
                }
            );

            slider?.addEventListener(
                'scroll',
                updateCounter,
                { passive: true }
            );

            /*
            |--------------------------------------------------------------------------
            | Gallery lightbox
            |--------------------------------------------------------------------------
            */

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
                const item =
                    galleryItems[activeIndex];

                if (!item) {
                    return;
                }

                const image =
                    item.dataset.image || '';

                const title =
                    item.dataset.title || 'Project Screenshot';

                const category =
                    item.dataset.category || 'Project Gallery';

                lightboxImage.src = image;
                lightboxImage.alt = title;
                lightboxTitle.textContent = title;
                lightboxCategory.textContent = category;

                lightboxCounter.textContent =
                    `${String(activeIndex + 1).padStart(2, '0')} / ` +
                    `${String(galleryItems.length).padStart(2, '0')}`;
            };

            const openLightbox = (index) => {
                activeIndex = index;

                updateLightbox();

                lightbox.classList.remove('hidden');
                lightbox.classList.add('flex');

                lightbox.setAttribute(
                    'aria-hidden',
                    'false'
                );

                document.body.classList.add(
                    'lightbox-open'
                );
            };

            const closeLightbox = () => {
                lightbox.classList.add('hidden');
                lightbox.classList.remove('flex');

                lightbox.setAttribute(
                    'aria-hidden',
                    'true'
                );

                lightboxImage.src = '';

                document.body.classList.remove(
                    'lightbox-open'
                );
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

            lightbox?.addEventListener(
                'click',
                (event) => {
                    if (event.target === lightbox) {
                        closeLightbox();
                    }
                }
            );

            document.addEventListener(
                'keydown',
                (event) => {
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
                }
            );
        });
    </script>
</body>
</html>