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
        content="INTELEK Book Rental Website case study by Ainaya Nurfaddilah."
    >

    <title>
        INTELEK Book Rental | Ainaya Portfolio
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
        .book-gallery {
            scrollbar-width: none;
            scroll-behavior: smooth;
            overscroll-behavior-inline: contain;
            cursor: grab;
        }

        .book-gallery:active {
            cursor: grabbing;
        }

        .book-gallery::-webkit-scrollbar {
            display: none;
        }

        body.lightbox-open {
            overflow: hidden;
        }
    </style>
</head>

<body
    class="min-h-screen overflow-x-hidden bg-[#faf9ff] text-slate-950 antialiased transition-colors duration-300 dark:bg-[#0b0b14] dark:text-white"
>
    {{-- ====================================================== --}}
    {{-- NAVIGATION --}}
    {{-- ====================================================== --}}

    <nav
        class="fixed inset-x-0 top-0 z-[100] px-4 pt-3 sm:px-6"
    >
        <div
            class="mx-auto flex h-[72px] max-w-6xl items-center justify-between rounded-[1.35rem] border border-slate-200/80 bg-white/90 px-4 shadow-[0_15px_45px_rgba(15,23,42,0.08)] backdrop-blur-2xl sm:px-5 dark:border-white/10 dark:bg-[#12121e]/90"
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
                        Ainaya<span class="text-violet-500">.</span>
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
                    class="hidden items-center gap-2 rounded-full border border-slate-200 bg-white px-5 py-2.5 text-sm font-black text-slate-700 transition hover:-translate-y-0.5 hover:border-violet-400 hover:text-violet-600 sm:inline-flex dark:border-white/10 dark:bg-white/5 dark:text-white dark:hover:text-violet-300"
                >
                    <span>←</span>
                    Back to Projects
                </a>

                <button
                    type="button"
                    id="theme-toggle"
                    aria-label="Toggle theme"
                    class="grid h-11 w-11 place-items-center rounded-2xl border border-slate-200 bg-white text-slate-700 shadow-sm transition hover:rotate-6 hover:border-violet-400 hover:text-violet-600 dark:border-white/10 dark:bg-white/5 dark:text-slate-300"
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
                    class="transition hover:text-violet-500"
                >
                    Home
                </a>

                <span>/</span>

                <a
                    href="{{ route('home') }}#projects"
                    class="transition hover:text-violet-500"
                >
                    Projects
                </a>

                <span>/</span>

                <span
                    class="text-violet-600 dark:text-violet-400"
                >
                    INTELEK Book Rental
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
                            class="rounded-full bg-violet-100 px-4 py-2 text-sm font-black text-violet-700 dark:bg-violet-400/10 dark:text-violet-300"
                        >
                            Web Development
                        </span>

                        <span
                            class="rounded-full border border-slate-200 bg-white px-4 py-2 text-sm font-bold text-slate-500 dark:border-white/10 dark:bg-white/5 dark:text-slate-400"
                        >
                            Team Project
                        </span>

                        <span
                            class="rounded-full border border-slate-200 bg-white px-4 py-2 text-sm font-bold text-slate-500 dark:border-white/10 dark:bg-white/5 dark:text-slate-400"
                        >
                            2024
                        </span>
                    </div>

                    <h1
                        class="mt-7 max-w-4xl text-4xl font-black leading-[1.03] tracking-[-0.055em] text-slate-950 sm:text-6xl lg:text-[4.3rem] dark:text-white"
                    >
                        INTELEK

                        <span
                            class="bg-gradient-to-r from-violet-500 via-purple-500 to-fuchsia-500 bg-clip-text text-transparent"
                        >
                            Book Rental
                        </span>

                        Website.
                    </h1>

                    <p
                        class="mt-7 max-w-3xl text-lg leading-8 text-slate-600 dark:text-slate-400"
                    >
                        A web-based platform that helps users discover,
                        rent, pay for, and monitor books online while
                        providing administrators with tools for managing
                        books, renters, transactions, and rental periods.
                    </p>

                    <div class="mt-8 flex flex-wrap gap-2">
                        @foreach ([
                            'Laravel',
                            'PHP',
                            'MySQL',
                            'Tailwind CSS',
                            'JavaScript',
                            'Waterfall'
                        ] as $technology)
                            <span
                                class="rounded-full border border-violet-200 bg-violet-50 px-4 py-2 text-sm font-black text-violet-700 dark:border-violet-400/15 dark:bg-violet-400/[0.07] dark:text-violet-300"
                            >
                                {{ $technology }}
                            </span>
                        @endforeach
                    </div>
                </div>

                {{-- Project information --}}
                <aside
                    class="rounded-[1.75rem] border border-slate-200 bg-white p-6 shadow-[0_18px_60px_rgba(15,23,42,0.07)] dark:border-white/10 dark:bg-[#141421] dark:shadow-none"
                >
                    <p
                        class="font-mono text-xs font-black uppercase tracking-[0.22em] text-violet-600 dark:text-violet-400"
                    >
                        Explore Project
                    </p>

                    <h2
                        class="mt-3 text-2xl font-black text-slate-950 dark:text-white"
                    >
                        Project Link
                    </h2>

                    <a
                        href="https://github.com/Ainayanfdd/SewaBukuSemester2"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="group mt-6 flex w-full items-center justify-between rounded-xl bg-slate-950 px-5 py-4 font-black text-white transition hover:-translate-y-0.5 hover:bg-violet-500 dark:bg-white dark:text-slate-950 dark:hover:bg-violet-300"
                    >
                        <div class="flex items-center gap-3">
                            <span
                                class="grid h-9 w-9 place-items-center rounded-lg bg-white/10 text-xs dark:bg-slate-950/10"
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
                            class="transition group-hover:translate-x-1 group-hover:-translate-y-1"
                        >
                            ↗
                        </span>
                    </a>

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
                                UI/UX & Full Stack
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
                                Waterfall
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
                                Web Application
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
            {{-- COVER --}}
            {{-- ================================================== --}}

            <section
                class="mt-14 overflow-hidden rounded-[2rem] border border-slate-200 bg-white p-3 shadow-[0_25px_80px_rgba(15,23,42,0.1)] dark:border-white/10 dark:bg-[#141421]"
            >
                <div
                    class="relative overflow-hidden rounded-[1.5rem] bg-gradient-to-br from-violet-100 via-purple-50 to-fuchsia-100 dark:from-violet-500/15 dark:via-[#141421] dark:to-fuchsia-500/15"
                >
                    <img
                        src="{{ asset('images/intelek/intelek-cover.png') }}"
                        alt="INTELEK Book Rental Website preview"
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
                                class="mx-auto grid h-20 w-20 place-items-center rounded-3xl bg-white text-3xl font-black text-violet-600 shadow-xl dark:bg-white/10 dark:text-violet-300"
                            >
                                IN
                            </div>

                            <h2
                                class="mt-6 text-3xl font-black text-slate-950 dark:text-white"
                            >
                                INTELEK Book Rental Website
                            </h2>

                            <p
                                class="mt-2 text-slate-500 dark:text-slate-400"
                            >
                                Add intelek-cover.png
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
                        class="font-mono text-sm font-black uppercase tracking-[0.28em] text-violet-600 dark:text-violet-400"
                    >
                        Project Overview
                    </p>

                    <h2
                        class="mt-4 text-3xl font-black tracking-tight text-slate-950 sm:text-4xl dark:text-white"
                    >
                        Making books easier to discover and rent.
                    </h2>
                </div>

                <div
                    class="rounded-[1.75rem] border border-slate-200 bg-white p-7 sm:p-9 dark:border-white/10 dark:bg-[#141421]"
                >
                    <p
                        class="text-lg leading-9 text-slate-600 dark:text-slate-400"
                    >
                        INTELEK was designed as an online book-rental
                        platform that allows users to access literature
                        without being limited by location or operating
                        hours.
                    </p>

                    <p
                        class="mt-5 text-lg leading-9 text-slate-600 dark:text-slate-400"
                    >
                        Users can browse books by category, view detailed
                        information, place rental orders, complete
                        payments, and monitor their current and previous
                        rentals. Administrators manage books, renters,
                        rental records, and expired transactions.
                    </p>
                </div>
            </section>

            {{-- ================================================== --}}
            {{-- USER ROLES --}}
            {{-- ================================================== --}}

            <section class="mt-24">
                <p
                    class="font-mono text-sm font-black uppercase tracking-[0.28em] text-violet-600 dark:text-violet-400"
                >
                    User Roles
                </p>

                <h2
                    class="mt-4 text-3xl font-black tracking-tight text-slate-950 sm:text-5xl dark:text-white"
                >
                    Two connected experiences.
                </h2>

                <div class="mt-10 grid gap-6 lg:grid-cols-2">
                    <article
                        class="rounded-[1.75rem] border border-slate-200 bg-white p-7 dark:border-white/10 dark:bg-[#141421]"
                    >
                        <span
                            class="inline-flex rounded-full bg-violet-100 px-4 py-2 text-xs font-black uppercase tracking-[0.15em] text-violet-700 dark:bg-violet-400/10 dark:text-violet-300"
                        >
                            Renter
                        </span>

                        <h3
                            class="mt-6 text-2xl font-black text-slate-950 dark:text-white"
                        >
                            Discover and rent books.
                        </h3>

                        <p
                            class="mt-4 leading-8 text-slate-600 dark:text-slate-400"
                        >
                            Renters can register, sign in, explore book
                            categories, save books to a wishlist, rent
                            books, complete payments, and view rental
                            history and notifications.
                        </p>
                    </article>

                    <article
                        class="rounded-[1.75rem] border border-slate-200 bg-white p-7 dark:border-white/10 dark:bg-[#141421]"
                    >
                        <span
                            class="inline-flex rounded-full bg-fuchsia-100 px-4 py-2 text-xs font-black uppercase tracking-[0.15em] text-fuchsia-700 dark:bg-fuchsia-400/10 dark:text-fuchsia-300"
                        >
                            Administrator
                        </span>

                        <h3
                            class="mt-6 text-2xl font-black text-slate-950 dark:text-white"
                        >
                            Manage the rental operation.
                        </h3>

                        <p
                            class="mt-4 leading-8 text-slate-600 dark:text-slate-400"
                        >
                            Administrators can manage renter accounts,
                            books, categories, rental records, rental
                            extensions, expiry dates, and payment
                            confirmations.
                        </p>
                    </article>
                </div>
            </section>

            {{-- ================================================== --}}
            {{-- MY CONTRIBUTION --}}
            {{-- ================================================== --}}

            @php
                $contributions = [
                    [
                        'number' => '01',
                        'title' => 'Project Planning',
                        'description' =>
                            'Created the initial project concept and helped define the direction of the book-rental website.',
                    ],
                    [
                        'number' => '02',
                        'title' => 'System Modelling',
                        'description' =>
                            'Created use case diagrams, flowcharts, ERD, UML diagrams, and relational models.',
                    ],
                    [
                        'number' => '03',
                        'title' => 'Use Case Scenarios',
                        'description' =>
                            'Designed detailed user and administrator interaction scenarios for the system.',
                    ],
                    [
                        'number' => '04',
                        'title' => 'UI/UX Design',
                        'description' =>
                            'Designed wireframes for the authentication, catalogue, wishlist, library, history, and administration pages.',
                    ],
                    [
                        'number' => '05',
                        'title' => 'Implementation',
                        'description' =>
                            'Contributed to frontend implementation and supported backend feature development.',
                    ],
                    [
                        'number' => '06',
                        'title' => 'Project Documentation',
                        'description' =>
                            'Prepared the final report, presentation materials, poster, HKI documents, and project deliverables.',
                    ],
                ];
            @endphp

            <section class="mt-24">
                <p
                    class="font-mono text-sm font-black uppercase tracking-[0.28em] text-violet-600 dark:text-violet-400"
                >
                    My Contribution
                </p>

                <h2
                    class="mt-4 max-w-4xl text-3xl font-black tracking-tight text-slate-950 sm:text-5xl dark:text-white"
                >
                    From initial concept to final implementation.
                </h2>

                <div
                    class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-3"
                >
                    @foreach ($contributions as $item)
                        <article
                            class="rounded-[1.5rem] border border-slate-200 bg-white p-6 transition duration-300 hover:-translate-y-1 hover:border-violet-300 hover:shadow-lg dark:border-white/10 dark:bg-[#141421] dark:hover:border-violet-400/30"
                        >
                            <span
                                class="font-mono text-sm font-black text-violet-500"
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
            {{-- FEATURES --}}
            {{-- ================================================== --}}

            @php
                $features = [
                    [
                        'title' => 'Registration & Login',
                        'description' =>
                            'Users create an account and sign in before accessing the rental services.',
                    ],
                    [
                        'title' => 'Book Categories',
                        'description' =>
                            'Browse available books according to their category and collection.',
                    ],
                    [
                        'title' => 'Book Details',
                        'description' =>
                            'View book covers, titles, authors, ISBN numbers, prices, and book information.',
                    ],
                    [
                        'title' => 'Wishlist',
                        'description' =>
                            'Save books for later when the user is not ready or unable to rent them.',
                    ],
                    [
                        'title' => 'Book Rental',
                        'description' =>
                            'Submit an online book-rental order directly from the catalogue.',
                    ],
                    [
                        'title' => 'Payment',
                        'description' =>
                            'Complete rental payments through the payment method provided by the system.',
                    ],
                    [
                        'title' => 'Current Library',
                        'description' =>
                            'Monitor currently rented books, rental dates, expiry dates, and rental status.',
                    ],
                    [
                        'title' => 'History & Notifications',
                        'description' =>
                            'Review previous rentals and receive information about rental periods and expiry.',
                    ],
                    [
                        'title' => 'Book Management',
                        'description' =>
                            'Administrators can add, update, search, and delete books.',
                    ],
                    [
                        'title' => 'Rental Administration',
                        'description' =>
                            'Administrators manage renters, rental records, extensions, and expired rentals.',
                    ],
                ];
            @endphp

            <section class="mt-24">
                <div
                    class="flex flex-col justify-between gap-5 sm:flex-row sm:items-end"
                >
                    <div>
                        <p
                            class="font-mono text-sm font-black uppercase tracking-[0.28em] text-violet-600 dark:text-violet-400"
                        >
                            Main Features
                        </p>

                        <h2
                            class="mt-4 text-3xl font-black tracking-tight text-slate-950 sm:text-5xl dark:text-white"
                        >
                            A complete rental workflow.
                        </h2>
                    </div>

                    <p
                        class="max-w-md leading-7 text-slate-500 dark:text-slate-400"
                    >
                        Core features developed for renters and system
                        administrators.
                    </p>
                </div>

                <div class="mt-10 grid gap-5 sm:grid-cols-2">
                    @foreach ($features as $index => $feature)
                        <article
                            class="group flex gap-5 rounded-[1.5rem] border border-slate-200 bg-white p-6 transition duration-300 hover:-translate-y-1 hover:border-violet-300 hover:shadow-lg dark:border-white/10 dark:bg-[#141421] dark:hover:border-violet-400/30"
                        >
                            <div
                                class="grid h-14 w-14 shrink-0 place-items-center rounded-2xl bg-violet-50 font-mono text-sm font-black text-violet-600 dark:bg-violet-400/[0.07] dark:text-violet-300"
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
            {{-- DEVELOPMENT PROCESS --}}
            {{-- ================================================== --}}

            @php
                $process = [
                    [
                        'number' => '01',
                        'title' => 'Requirements',
                        'description' =>
                            'Collected and analysed user requirements and required application capabilities.',
                    ],
                    [
                        'number' => '02',
                        'title' => 'Design',
                        'description' =>
                            'Designed interfaces, system models, database structures, and application architecture.',
                    ],
                    [
                        'number' => '03',
                        'title' => 'Implementation',
                        'description' =>
                            'Implemented the web application using Laravel, PHP, Tailwind CSS, JavaScript, and MySQL.',
                    ],
                    [
                        'number' => '04',
                        'title' => 'Testing',
                        'description' =>
                            'Performed black-box testing to verify application behaviour and expected results.',
                    ],
                    [
                        'number' => '05',
                        'title' => 'Deployment',
                        'description' =>
                            'Prepared the application to operate in its final usage environment.',
                    ],
                ];
            @endphp

            <section
                class="mt-24 rounded-[2rem] bg-slate-950 p-7 text-white sm:p-10 dark:bg-[#141421]"
            >
                <p
                    class="font-mono text-sm font-black uppercase tracking-[0.28em] text-violet-300"
                >
                    Development Method
                </p>

                <h2
                    class="mt-4 max-w-3xl text-3xl font-black tracking-tight sm:text-5xl"
                >
                    Developed using the Waterfall method.
                </h2>

                <div
                    class="mt-10 grid gap-4 sm:grid-cols-2 lg:grid-cols-5"
                >
                    @foreach ($process as $item)
                        <article
                            class="rounded-2xl border border-white/10 bg-white/[0.05] p-5"
                        >
                            <span
                                class="font-mono text-sm font-black text-violet-300"
                            >
                                {{ $item['number'] }}
                            </span>

                            <h3 class="mt-5 text-lg font-black">
                                {{ $item['title'] }}
                            </h3>

                            <p
                                class="mt-3 text-sm leading-6 text-slate-400"
                            >
                                {{ $item['description'] }}
                            </p>
                        </article>
                    @endforeach
                </div>
            </section>

            {{-- ================================================== --}}
            {{-- TECHNOLOGY --}}
            {{-- ================================================== --}}

            @php
                $stacks = [
                    [
                        'title' => 'Laravel',
                        'description' =>
                            'PHP framework used for application routing, backend logic, Blade templates, and data management.',
                    ],
                    [
                        'title' => 'PHP',
                        'description' =>
                            'Server-side programming language used to implement application functionality.',
                    ],
                    [
                        'title' => 'MySQL',
                        'description' =>
                            'Relational database used to store renters, categories, books, and rental records.',
                    ],
                    [
                        'title' => 'Tailwind CSS',
                        'description' =>
                            'Utility-first framework used to build and style the web interface.',
                    ],
                    [
                        'title' => 'JavaScript',
                        'description' =>
                            'Used to support dynamic and interactive behaviour in the user interface.',
                    ],
                    [
                        'title' => 'Figma',
                        'description' =>
                            'Used to design wireframes and user-interface concepts before implementation.',
                    ],
                ];
            @endphp

            <section
                class="mt-24 rounded-[2rem] border border-slate-200 bg-white p-7 sm:p-10 dark:border-white/10 dark:bg-[#141421]"
            >
                <p
                    class="font-mono text-sm font-black uppercase tracking-[0.28em] text-violet-600 dark:text-violet-400"
                >
                    Technology Stack
                </p>

                <h2
                    class="mt-4 text-3xl font-black tracking-tight text-slate-950 sm:text-5xl dark:text-white"
                >
                    Built with Laravel and MySQL.
                </h2>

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

           

            {{-- ================================================== --}}
            {{-- CTA --}}
            {{-- ================================================== --}}

            <section
                class="relative mt-24 overflow-hidden rounded-[2rem] bg-gradient-to-br from-violet-600 via-purple-600 to-fuchsia-600 p-8 text-white sm:p-12"
            >
                <div
                    class="pointer-events-none absolute -right-20 -top-20 h-72 w-72 rounded-full bg-white/15 blur-[80px]"
                ></div>

                <div class="relative">
                    <p
                        class="font-mono text-sm font-black uppercase tracking-[0.25em] text-violet-100"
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
        class="border-t border-slate-200 bg-white px-6 py-8 dark:border-white/10 dark:bg-[#0b0b14]"
    >
        <div
            class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-4 text-center text-sm text-slate-500 sm:flex-row sm:text-left"
        >
            <p>
                © {{ date('Y') }} Ainaya Nurfaddilah.
            </p>

            <p>
                INTELEK Book Rental Case Study.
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
        aria-label="Project screenshot preview"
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
                        class="font-mono text-[10px] font-black uppercase tracking-[0.22em] text-violet-400"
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
                document.getElementById('book-gallery');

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

                if (
                    !item ||
                    !lightboxImage ||
                    !lightboxTitle ||
                    !lightboxCategory ||
                    !lightboxCounter
                ) {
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
                if (!lightbox) {
                    return;
                }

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

                lightboxClose?.focus();
            };

            const closeLightbox = () => {
                if (!lightbox || !lightboxImage) {
                    return;
                }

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

                galleryItems[activeIndex]?.focus();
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

            updateCounter();
        });
    </script>
</body>
</html>