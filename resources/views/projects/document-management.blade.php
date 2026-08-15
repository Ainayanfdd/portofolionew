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
        content="Document Management System developed by Ainaya Nurfaddilah."
    >

    <title>
        Document Management System | Ainaya Portofolio
    </title>

    {{-- Prevent theme flash --}}
    <script>
        (() => {
            try {
                const savedTheme =
                    localStorage.getItem(
                        'portfolio-theme'
                    );

                const theme =
                    savedTheme === 'light'
                        ? 'light'
                        : 'dark';

                document.documentElement
                    .classList.toggle(
                        'dark',
                        theme === 'dark'
                    );

                document.documentElement
                    .style.colorScheme = theme;
            } catch {
                document.documentElement
                    .classList.add('dark');

                document.documentElement
                    .style.colorScheme = 'dark';
            }
        })();
    </script>

    @viteReactRefresh

    @vite([
        'resources/css/app.css',
        'resources/js/app.jsx'
    ])
</head>

<body
    class="min-h-screen overflow-x-hidden bg-[#f8fafc] text-slate-950 antialiased transition-colors duration-300 dark:bg-[#0b0f19] dark:text-white"
>
    {{-- ====================================================== --}}
    {{-- SCROLL PROGRESS --}}
    {{-- ====================================================== --}}

    <div id="scroll-progress">
        <div id="scroll-progress-bar"></div>
    </div>

    {{-- ====================================================== --}}
    {{-- NAVIGATION --}}
    {{-- ====================================================== --}}

    <nav
        class="fixed inset-x-0 top-0 z-[100] px-4 pt-3 sm:px-6"
    >
        <div
            class="mx-auto flex h-[72px] max-w-6xl items-center justify-between rounded-[1.35rem] border border-slate-200/80 bg-white/85 px-4 shadow-[0_15px_45px_rgba(15,23,42,0.08)] backdrop-blur-2xl sm:px-5 dark:border-white/10 dark:bg-[#101522]/90"
        >
            {{-- Brand --}}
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
                        Ainaya<span class="text-sky-500">.</span>
                    </span>

                    <span
                        class="mt-1 block text-[10px] font-bold uppercase tracking-[0.2em] text-slate-400"
                    >
                        Project Case Study
                    </span>
                </span>
            </a>

            {{-- Actions --}}
            <div class="flex items-center gap-2">
                <a
                    href="{{ route('home') }}#projects"
                    class="hidden items-center gap-2 rounded-full border border-slate-200 bg-white px-5 py-2.5 text-sm font-black text-slate-700 transition hover:-translate-y-0.5 hover:border-sky-400 hover:text-sky-600 sm:inline-flex dark:border-white/10 dark:bg-white/5 dark:text-white dark:hover:text-sky-300"
                >
                    <span>←</span>
                    Back to Projects
                </a>

                <button
                    type="button"
                    data-theme-toggle
                    aria-label="Toggle theme"
                    class="grid h-11 w-11 place-items-center rounded-2xl border border-slate-200 bg-white text-slate-700 shadow-sm transition hover:rotate-6 hover:border-sky-400 hover:text-sky-600 dark:border-white/10 dark:bg-white/5 dark:text-slate-300"
                >
                    {{-- Moon --}}
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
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

                    {{-- Sun --}}
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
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

    <main
        class="px-5 pb-24 pt-32 sm:px-6"
    >
        <div class="mx-auto max-w-6xl">
            {{-- Breadcrumb --}}
            <div
                class="flex flex-wrap items-center gap-2 text-sm font-bold text-slate-400"
            >
                <a
                    href="{{ route('home') }}"
                    class="transition hover:text-sky-500"
                >
                    Home
                </a>

                <span>/</span>

                <a
                    href="{{ route('home') }}#projects"
                    class="transition hover:text-sky-500"
                >
                    Projects
                </a>

                <span>/</span>

                <span
                    class="text-sky-600 dark:text-sky-400"
                >
                    Document Management System
                </span>
            </div>

            {{-- ================================================== --}}
            {{-- PROJECT INTRODUCTION --}}
            {{-- ================================================== --}}

            <section
                class="mt-10 grid items-start gap-10 lg:grid-cols-[1fr_360px]"
            >
                <div>
                    <div
                        class="flex flex-wrap items-center gap-3"
                    >
                        <span
                            class="rounded-full bg-sky-100 px-4 py-2 text-sm font-black text-sky-700 dark:bg-sky-400/10 dark:text-sky-300"
                        >
                            Final Project
                        </span>

                        <span
                            class="rounded-full border border-slate-200 bg-white px-4 py-2 text-sm font-bold text-slate-500 dark:border-white/10 dark:bg-white/5 dark:text-slate-400"
                        >
                            2026
                        </span>

                        <span
                            class="inline-flex items-center gap-2 rounded-full border border-emerald-200 bg-emerald-50 px-4 py-2 text-sm font-bold text-emerald-700 dark:border-emerald-400/15 dark:bg-emerald-400/[0.07] dark:text-emerald-400"
                        >
                            <span
                                class="h-2 w-2 rounded-full bg-emerald-500"
                            ></span>

                            Completed
                        </span>
                    </div>

                    <h1
                        class="mt-7 max-w-4xl text-4xl font-black leading-[1.03] tracking-[-0.055em] text-slate-950 sm:text-6xl lg:text-[4.5rem] dark:text-white"
                    >
                        Document
                        <span
                            class="bg-gradient-to-r from-sky-500 via-blue-500 to-indigo-500 bg-clip-text text-transparent"
                        >
                            Management
                        </span>
                        System.
                    </h1>

                    <p
                        class="mt-7 max-w-3xl text-lg leading-8 text-slate-600 dark:text-slate-400"
                    >
                        The Document Management System is a web-based application designed to help companies manage physical documents in a more structured way, from document registration and search to borrowing, returns, retention, and document disposal.
                    </p>

                    {{-- Technology stack --}}
                    <div
                        class="mt-8 flex flex-wrap gap-2"
                    >
                        @foreach ([
                            'Laravel',
                            'PHP',
                            'MySQL',
                            'Tailwind CSS',
                            'JavaScript',
                            'Vite'
                        ] as $technology)
                            <span
                                class="rounded-full border border-sky-200 bg-sky-50 px-4 py-2 text-sm font-black text-sky-700 dark:border-sky-400/15 dark:bg-sky-400/[0.07] dark:text-sky-300"
                            >
                                {{ $technology }}
                            </span>
                        @endforeach
                    </div>
                </div>

                {{-- Project links --}}
                <aside
                    class="rounded-[1.75rem] border border-slate-200 bg-white p-6 shadow-[0_18px_60px_rgba(15,23,42,0.07)] dark:border-white/10 dark:bg-[#111724] dark:shadow-none"
                >
                    <p
                        class="font-mono text-xs font-black uppercase tracking-[0.22em] text-sky-600 dark:text-sky-400"
                    >
                        Explore Project
                    </p>

                    <h2
                        class="mt-3 text-2xl font-black text-slate-950 dark:text-white"
                    >
                        Project Links
                    </h2>

                    <div class="mt-6 space-y-3">
                        <a
                            href="https://github.com/Ainayanfdd/sistem-manajemen-dokumen"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="group flex w-full items-center justify-between rounded-xl bg-slate-950 px-5 py-4 font-black text-white transition hover:-translate-y-0.5 hover:bg-sky-500 dark:bg-white dark:text-slate-950 dark:hover:bg-sky-300"
                        >
                            <span>
                                GitHub Repository
                            </span>

                            <span
                                class="transition group-hover:translate-x-1 group-hover:-translate-y-1"
                            >
                                ↗
                            </span>
                        </a>

                        <a
                            href="https://www.figma.com/design/i1SbVdC20SKW0JvhvPAVe5/Manajemen_Dokumen?node-id=0-1"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="group flex w-full items-center justify-between rounded-xl border border-slate-200 bg-white px-5 py-4 font-black text-slate-800 transition hover:-translate-y-0.5 hover:border-violet-400 hover:text-violet-600 dark:border-white/10 dark:bg-white/5 dark:text-white dark:hover:text-violet-300"
                        >
                            <span>
                                Figma Design
                            </span>

                            <span
                                class="transition group-hover:translate-x-1 group-hover:-translate-y-1"
                            >
                                ↗
                            </span>
                        </a>
                    </div>

                    <div
                        class="mt-6 border-t border-slate-200 pt-6 dark:border-white/10"
                    >
                        <div
                            class="flex items-center justify-between gap-3"
                        >
                            <span
                                class="text-sm text-slate-400"
                            >
                                Role
                            </span>

                            <span
                                class="text-right text-sm font-black text-slate-900 dark:text-white"
                            >
                                Full-Stack Developer
                            </span>
                        </div>

                        <div
                            class="mt-4 flex items-center justify-between gap-3"
                        >
                            <span
                                class="text-sm text-slate-400"
                            >
                                Method
                            </span>

                            <span
                                class="text-right text-sm font-black text-slate-900 dark:text-white"
                            >
                                Prototype
                            </span>
                        </div>

                        <div
                            class="mt-4 flex items-center justify-between gap-3"
                        >
                            <span
                                class="text-sm text-slate-400"
                            >
                                Platform
                            </span>

                            <span
                                class="text-right text-sm font-black text-slate-900 dark:text-white"
                            >
                                Web Application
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
                    class="relative overflow-hidden rounded-[1.5rem] bg-gradient-to-br from-sky-100 via-blue-50 to-indigo-100 dark:from-sky-500/15 dark:via-[#111724] dark:to-indigo-500/15"
                >
                    <img
                        src="{{ asset('images/document/document-cover.png') }}"
                        alt="Document Management System preview"
                        class="aspect-[16/8] w-full object-cover"
                        onerror="this.style.display='none'; this.nextElementSibling.style.display='grid';"
                    >

                    {{-- Fallback --}}
                    <div
                        class="hidden aspect-[16/8] place-items-center"
                    >
                        <div class="text-center">
                            <div
                                class="mx-auto grid h-20 w-20 place-items-center rounded-3xl bg-white text-3xl font-black text-sky-600 shadow-xl dark:bg-white/10 dark:text-sky-300"
                            >
                                DM
                            </div>

                            <h2
                                class="mt-6 text-3xl font-black text-slate-950 dark:text-white"
                            >
                                Document Management System
                            </h2>

                            <p
                                class="mt-2 text-slate-500 dark:text-slate-400"
                            >
                                Add this image:
                                document-cover.png
                            </p>
                        </div>
                    </div>
                </div>
            </section>

            {{-- ================================================== --}}
            {{-- PROJECT OVERVIEW --}}
            {{-- ================================================== --}}

            <section
                class="mt-24 grid gap-8 lg:grid-cols-[0.38fr_1fr]"
            >
                <div>
                    <p
                        class="font-mono text-sm font-black uppercase tracking-[0.28em] text-sky-600 dark:text-sky-400"
                    >
                        Project Overview
                    </p>

                    <h2
                        class="mt-4 text-3xl font-black tracking-tight text-slate-950 sm:text-4xl dark:text-white"
                    >
                        Why this system was created.
                    </h2>
                </div>

                <div
                    class="rounded-[1.75rem] border border-slate-200 bg-white p-7 sm:p-9 dark:border-white/10 dark:bg-[#111724]"
                >
                    <p
                        class="text-lg leading-9 text-slate-600 dark:text-slate-400"
                    >
                        This system was developed because document recording and borrowing processes were previously handled manually. This made it difficult to locate documents, monitor stock, track borrowing activity, and manage documents that had exceeded their retention period.
                    </p>
                </div>
            </section>

            {{-- ================================================== --}}
            {{-- USER ROLES --}}
            {{-- ================================================== --}}

            <section class="mt-24">
                <p
                    class="font-mono text-sm font-black uppercase tracking-[0.28em] text-sky-600 dark:text-sky-400"
                >
                    User Roles
                </p>

                <h2
                    class="mt-4 text-3xl font-black tracking-tight text-slate-950 sm:text-5xl dark:text-white"
                >
                    Two roles, different access.
                </h2>

                <div
                    class="mt-10 grid gap-6 md:grid-cols-2"
                >
                    {{-- Admin --}}
                    <article
                        class="rounded-[1.75rem] border border-slate-200 bg-white p-7 transition hover:-translate-y-1 hover:border-sky-300 hover:shadow-xl dark:border-white/10 dark:bg-[#111724] dark:hover:border-sky-400/30"
                    >
                        <div
                            class="grid h-14 w-14 place-items-center rounded-2xl bg-sky-100 text-2xl dark:bg-sky-400/10"
                        >
                            ⚙️
                        </div>

                        <h3
                            class="mt-6 text-2xl font-black text-slate-950 dark:text-white"
                        >
                            Administrator
                        </h3>

                        <p
                            class="mt-3 leading-7 text-slate-600 dark:text-slate-400"
                        >
                            Responsible for managing document data, validating borrowing requests, updating transaction statuses, and managing document retention and disposal.
                        </p>
                    </article>

                    {{-- Employee --}}
                    <article
                        class="rounded-[1.75rem] border border-slate-200 bg-white p-7 transition hover:-translate-y-1 hover:border-violet-300 hover:shadow-xl dark:border-white/10 dark:bg-[#111724] dark:hover:border-violet-400/30"
                    >
                        <div
                            class="grid h-14 w-14 place-items-center rounded-2xl bg-violet-100 text-2xl dark:bg-violet-400/10"
                        >
                            👤
                        </div>

                        <h3
                            class="mt-6 text-2xl font-black text-slate-950 dark:text-white"
                        >
                            Employee
                        </h3>

                        <p
                            class="mt-3 leading-7 text-slate-600 dark:text-slate-400"
                        >
                            Can browse and search documents, submit borrowing requests, and monitor personal transaction statuses and borrowing history.
                        </p>
                    </article>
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
                            class="font-mono text-sm font-black uppercase tracking-[0.28em] text-sky-600 dark:text-sky-400"
                        >
                            Main Features
                        </p>

                        <h2
                            class="mt-4 text-3xl font-black tracking-tight text-slate-950 sm:text-5xl dark:text-white"
                        >
                            What this system can do.
                        </h2>
                    </div>

                    <p
                        class="max-w-md leading-7 text-slate-500 dark:text-slate-400"
                    >
                        These features are designed to support the complete physical document management lifecycle within the company.
                    </p>
                </div>

                @php
                    $features = [
                        [
                            'title' => 'Document Management',
                            'description' => 'Administrators can add, edit, view, search, and manage documents by division.',
                            'icon' => '📁',
                        ],
                        [
                            'title' => 'Search & Filter',
                            'description' => 'Documents can be searched by code, title, document type, and division.',
                            'icon' => '🔍',
                        ],
                        [
                            'title' => 'Borrowing Request',
                            'description' => 'Employees can submit borrowing requests for available documents through the system.',
                            'icon' => '📤',
                        ],
                        [
                            'title' => 'Admin Validation',
                            'description' => 'Administrators can approve or reject document borrowing requests.',
                            'icon' => '✅',
                        ],
                        [
                            'title' => 'Document Stock',
                            'description' => 'The system calculates total copies, borrowed documents, and the remaining available stock.',
                            'icon' => '📊',
                        ],
                        [
                            'title' => 'Transaction Status',
                            'description' => 'Supports pending, borrowed, returned, overdue, and rejected transaction statuses.',
                            'icon' => '🔄',
                        ],
                        [
                            'title' => 'Document Retention',
                            'description' => 'Documents that exceed the five-year retention period are marked as ready for disposal.',
                            'icon' => '🗓️',
                        ],
                        [
                            'title' => 'Destruction History',
                            'description' => 'The system stores the reason, date, notes, and history of disposed documents.',
                            'icon' => '🗑️',
                        ],
                    ];
                @endphp

                <div
                    class="mt-10 grid gap-5 sm:grid-cols-2"
                >
                    @foreach ($features as $index => $feature)
                        <article
                            class="group flex gap-5 rounded-[1.5rem] border border-slate-200 bg-white p-6 transition duration-300 hover:-translate-y-1 hover:border-sky-300 hover:shadow-lg dark:border-white/10 dark:bg-[#111724] dark:hover:border-sky-400/30"
                        >
                            <div
                                class="grid h-14 w-14 shrink-0 place-items-center rounded-2xl bg-sky-50 text-xl transition group-hover:rotate-3 dark:bg-sky-400/[0.07]"
                            >
                                {{ $feature['icon'] }}
                            </div>

                            <div>
                                <div
                                    class="flex items-center gap-3"
                                >
                                    <span
                                        class="font-mono text-xs font-black text-sky-500"
                                    >
                                        {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                                    </span>

                                    <h3
                                        class="text-xl font-black text-slate-950 dark:text-white"
                                    >
                                        {{ $feature['title'] }}
                                    </h3>
                                </div>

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

            <section
                class="mt-24 rounded-[2rem] border border-slate-200 bg-white p-7 sm:p-10 dark:border-white/10 dark:bg-[#111724]"
            >
                <p
                    class="font-mono text-sm font-black uppercase tracking-[0.28em] text-sky-600 dark:text-sky-400"
                >
                    Development Process
                </p>

                <h2
                    class="mt-4 text-3xl font-black tracking-tight text-slate-950 sm:text-5xl dark:text-white"
                >
                    Built using the Prototype method.
                </h2>

                <div
                    class="mt-10 grid gap-4 sm:grid-cols-2 lg:grid-cols-4"
                >
                    @foreach ([
                        [
                            'number' => '01',
                            'title' => 'Requirement',
                            'text' => 'Identify the requirements of administrators and employees.',
                        ],
                        [
                            'number' => '02',
                            'title' => 'Prototype',
                            'text' => 'Create the initial system and interface prototype.',
                        ],
                        [
                            'number' => '03',
                            'title' => 'Evaluation',
                            'text' => 'Evaluate the prototype based on user requirements.',
                        ],
                        [
                            'number' => '04',
                            'title' => 'Development',
                            'text' => 'Develop the system and test its features.',
                        ],
                    ] as $step)
                        <article
                            class="rounded-2xl border border-slate-200 bg-slate-50 p-5 dark:border-white/10 dark:bg-white/[0.025]"
                        >
                            <span
                                class="font-mono text-sm font-black text-sky-500"
                            >
                                {{ $step['number'] }}
                            </span>

                            <h3
                                class="mt-5 text-xl font-black text-slate-950 dark:text-white"
                            >
                                {{ $step['title'] }}
                            </h3>

                            <p
                                class="mt-3 text-sm leading-6 text-slate-600 dark:text-slate-400"
                            >
                                {{ $step['text'] }}
                            </p>
                        </article>
                    @endforeach
                </div>
            </section>

 {{-- ====================================================== --}}
{{-- PREMIUM PROJECT GALLERY --}}
{{-- ====================================================== --}}

@php
    $gallery = [
        [
            'image' => 'images/document/document-2.png',
            'title' => 'Admin Dashboard',
            'category' => 'Admin Panel',
        ],
        [
            'image' => 'images/document/document-1.png',
            'title' => 'Document List',
            'category' => 'Document Management',
        ],
        [
            'image' => 'images/document/document-3.png',
            'title' => 'Document Detail',
            'category' => 'Employee Portal',
        ],
        [
            'image' => 'images/document/document-4.png',
            'title' => 'User Profile',
            'category' => 'Employee Portal',
        ],
        [
            'image' => 'images/document/document-5.png',
            'title' => 'Document Retention',
            'category' => 'Archive Management',
        ],
        [
            'image' => 'images/document/document-6.png',
            'title' => 'Destruction History',
            'category' => 'Audit Trail',
        ],
    ];
@endphp

<section
    class="relative mt-20 overflow-hidden border-t border-slate-200 pt-16 dark:border-white/10"
>
    {{-- Decorative glow --}}
    <div
        class="pointer-events-none absolute -right-40 top-20 h-80 w-80 rounded-full bg-sky-300/20 blur-[130px] dark:bg-sky-500/10"
    ></div>

    {{-- Gallery header --}}
    <div
        class="relative flex flex-col justify-between gap-6 sm:flex-row sm:items-end"
    >
        <div>
            <p
                class="font-mono text-sm font-black uppercase tracking-[0.28em] text-sky-600 dark:text-sky-400"
            >
                Project Gallery
            </p>

            <h2
                class="mt-3 text-3xl font-black tracking-[-0.045em] text-slate-950 sm:text-4xl lg:text-5xl dark:text-white"
            >
                A closer look.
            </h2>

            <p
                class="mt-4 max-w-xl leading-7 text-slate-600 dark:text-slate-400"
            >
                Explore the main interfaces of the Document Management
                System.
            </p>
        </div>

        <div class="flex items-center gap-4">
            {{-- Counter --}}
            <div
                class="hidden items-center gap-2 font-mono text-xs font-black uppercase tracking-[0.18em] text-slate-400 sm:flex"
            >
                <span
                    id="gallery-current"
                    class="text-sky-600 dark:text-sky-400"
                >
                    01
                </span>

                <span>/</span>

                <span>
                    {{ str_pad(count($gallery), 2, '0', STR_PAD_LEFT) }}
                </span>
            </div>

            {{-- Navigation --}}
            <div class="flex items-center gap-2">
                <button
                    id="gallery-prev"
                    type="button"
                    aria-label="Previous screenshot"
                    class="grid h-11 w-11 place-items-center rounded-full border border-slate-200 bg-white text-lg font-black text-slate-700 shadow-sm transition duration-300 hover:-translate-y-1 hover:border-sky-400 hover:bg-sky-500 hover:text-white disabled:cursor-not-allowed disabled:opacity-40 disabled:hover:translate-y-0 dark:border-white/10 dark:bg-white/5 dark:text-white dark:hover:bg-sky-400 dark:hover:text-slate-950"
                >
                    ←
                </button>

                <button
                    id="gallery-next"
                    type="button"
                    aria-label="Next screenshot"
                    class="grid h-11 w-11 place-items-center rounded-full bg-slate-950 text-lg font-black text-white shadow-lg transition duration-300 hover:-translate-y-1 hover:bg-sky-500 disabled:cursor-not-allowed disabled:opacity-40 disabled:hover:translate-y-0 dark:bg-white dark:text-slate-950 dark:hover:bg-sky-300"
                >
                    →
                </button>
            </div>
        </div>
    </div>

    {{-- Gallery slider --}}
    <div
        id="project-gallery-slider"
        class="premium-gallery-slider relative mt-9 flex snap-x snap-mandatory gap-4 overflow-x-auto pb-6 sm:gap-5"
    >
        @foreach ($gallery as $index => $item)
            <button
    type="button"
    data-gallery-item
    data-image="{{ asset($item['image']) }}"
    data-title="{{ $item['title'] }}"
    data-category="{{ $item['category'] }}"
    data-index="{{ $index }}"
    aria-label="Open {{ $item['title'] }}"
    class="group relative w-[84%] shrink-0 snap-start text-left sm:w-[58%] lg:w-[42%] xl:w-[34%]"
>
                <article
                    class="relative overflow-hidden rounded-[1.5rem] border border-slate-200 bg-white p-2 shadow-[0_14px_40px_rgba(15,23,42,0.07)] transition duration-500 group-hover:-translate-y-2 group-hover:border-sky-400 group-hover:shadow-[0_24px_60px_rgba(15,23,42,0.15)] dark:border-white/10 dark:bg-[#111724] dark:shadow-none"
                >
                    <div
                        class="relative aspect-[16/10] overflow-hidden rounded-[1.15rem] bg-slate-100 dark:bg-white/5"
                    >
                        <img
                            src="{{ asset($item['image']) }}"
                            alt="{{ $item['title'] }}"
                            loading="lazy"
                            class="h-full w-full object-cover object-top transition duration-700 group-hover:scale-[1.035]"
                            onerror="
                                this.style.display = 'none';
                                this.nextElementSibling.style.display = 'grid';
                            "
                        >

                        {{-- Image fallback --}}
                        <div
                            class="absolute inset-0 hidden place-items-center bg-gradient-to-br from-sky-100 via-blue-50 to-indigo-100 dark:from-sky-500/10 dark:via-[#111724] dark:to-indigo-500/10"
                        >
                            <div class="px-5 text-center">
                                <span
                                    class="font-mono text-3xl font-black text-sky-500"
                                >
                                    {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                                </span>

                                <p
                                    class="mt-3 text-sm font-black text-slate-900 dark:text-white"
                                >
                                    {{ $item['title'] }}
                                </p>

                                <p
                                    class="mt-1 text-xs text-slate-400"
                                >
                                    Screenshot unavailable
                                </p>
                            </div>
                        </div>

                        {{-- Dark gradient --}}
                        <div
                            class="pointer-events-none absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-950/10 to-transparent"
                        ></div>

                        {{-- Screenshot number --}}
                        <span
                            class="absolute left-4 top-4 rounded-full border border-white/20 bg-slate-950/65 px-3 py-1.5 font-mono text-[10px] font-black text-white backdrop-blur-xl"
                        >
                            {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                        </span>

                        {{-- Open icon --}}
                        <span
                            class="absolute right-4 top-4 grid h-9 w-9 translate-y-2 place-items-center rounded-full bg-white text-sm font-black text-slate-950 opacity-0 shadow-xl transition duration-300 group-hover:translate-y-0 group-hover:opacity-100"
                        >
                            ↗
                        </span>

                        {{-- Minimal information --}}
                        <div
                            class="absolute inset-x-0 bottom-0 flex items-end justify-between gap-4 p-4 sm:p-5"
                        >
                            <div class="min-w-0">
                                <p
                                    class="font-mono text-[9px] font-black uppercase tracking-[0.2em] text-sky-300 sm:text-[10px]"
                                >
                                    {{ $item['category'] }}
                                </p>

                                <h3
                                    class="mt-1 truncate text-base font-black text-white sm:text-lg"
                                >
                                    {{ $item['title'] }}
                                </h3>
                            </div>

                            <span
                                class="hidden shrink-0 rounded-full border border-white/20 bg-white/10 px-3 py-1.5 text-[10px] font-bold text-white backdrop-blur-md sm:block"
                            >
                                View
                            </span>
                        </div>
                    </div>
                </article>
            </button>
        @endforeach
    </div>

    {{-- Bottom indicator --}}
    <div
        class="mt-1 flex items-center justify-between gap-5"
    >
        <p
            class="text-xs font-semibold text-slate-400"
        >
            Drag the gallery or use the navigation buttons.
        </p>

        <div
            class="hidden h-1 w-32 overflow-hidden rounded-full bg-slate-200 sm:block dark:bg-white/10"
        >
            <div
                id="gallery-progress"
                class="h-full w-0 rounded-full bg-sky-500 transition-all duration-300"
            ></div>
        </div>
    </div>
</section>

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
    {{-- Top navigation --}}
    <div
        class="absolute inset-x-0 top-0 z-30 flex items-center justify-between gap-4 p-4 sm:p-6"
    >
        <button
            id="lightbox-back"
            type="button"
            class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-4 py-2.5 text-sm font-black text-white backdrop-blur-xl transition hover:-translate-y-0.5 hover:bg-white hover:text-slate-950 sm:px-5"
        >
            <span>←</span>
            <span>Back to Gallery</span>
        </button>

        <button
            id="lightbox-close"
            type="button"
            aria-label="Close image"
            class="grid h-11 w-11 place-items-center rounded-full border border-white/15 bg-white/10 text-xl font-black text-white backdrop-blur-xl transition hover:rotate-90 hover:bg-white hover:text-slate-950"
        >
            ✕
        </button>
    </div>

    {{-- Previous --}}
    <button
        id="lightbox-prev"
        type="button"
        aria-label="Previous screenshot"
        class="absolute left-3 top-1/2 z-30 grid h-11 w-11 -translate-y-1/2 place-items-center rounded-full border border-white/15 bg-white/10 text-xl font-black text-white shadow-xl backdrop-blur-xl transition hover:-translate-y-[55%] hover:bg-white hover:text-slate-950 sm:left-6 sm:h-12 sm:w-12"
    >
        ←
    </button>

    {{-- Next --}}
    <button
        id="lightbox-next"
        type="button"
        aria-label="Next screenshot"
        class="absolute right-3 top-1/2 z-30 grid h-11 w-11 -translate-y-1/2 place-items-center rounded-full border border-white/15 bg-white/10 text-xl font-black text-white shadow-xl backdrop-blur-xl transition hover:-translate-y-[55%] hover:bg-white hover:text-slate-950 sm:right-6 sm:h-12 sm:w-12"
    >
        →
    </button>

    {{-- Content --}}
    <div
        class="relative flex max-h-[90vh] w-full max-w-6xl flex-col items-center justify-center pt-16"
    >
        <div
            class="relative flex max-h-[76vh] w-full items-center justify-center overflow-hidden rounded-[1.5rem] border border-white/10 bg-black/30 shadow-[0_30px_100px_rgba(0,0,0,0.6)]"
        >
            <img
                id="lightbox-image"
                src=""
                alt=""
                class="max-h-[76vh] max-w-full object-contain"
            >
        </div>

        {{-- Image information --}}
        <div
            class="mt-4 flex w-full max-w-6xl flex-col justify-between gap-3 sm:flex-row sm:items-center"
        >
            <div>
                <p
                    id="lightbox-category"
                    class="font-mono text-[10px] font-black uppercase tracking-[0.22em] text-sky-400"
                ></p>

                <h3
                    id="lightbox-title"
                    class="mt-1 text-lg font-black text-white sm:text-xl"
                ></h3>
            </div>

            <p
                id="lightbox-counter"
                class="font-mono text-xs font-black text-slate-400"
            ></p>
        </div>
    </div>
</div>

            {{-- ================================================== --}}
            {{-- BOTTOM CTA --}}
            {{-- ================================================== --}}

            <section
                class="relative mt-24 overflow-hidden rounded-[2rem] bg-gradient-to-br from-sky-500 via-blue-600 to-indigo-600 p-8 text-white sm:p-12"
            >
                <div
                    class="pointer-events-none absolute -right-20 -top-20 h-72 w-72 rounded-full bg-white/15 blur-[80px]"
                ></div>

                <div class="relative">
                    <p
                        class="font-mono text-sm font-black uppercase tracking-[0.25em] text-sky-100"
                    >
                        Explore More
                    </p>

                    <div
                        class="mt-5 flex flex-col justify-between gap-8 sm:flex-row sm:items-end"
                    >
                        <h2
                            class="max-w-3xl text-3xl font-black tracking-tight sm:text-5xl"
                        >
                            See other projects in my portofolio.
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
        class="border-t border-slate-200 bg-white px-6 py-8 transition-colors dark:border-white/10 dark:bg-[#0b0f19]"
    >
        <div
            class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-4 text-center text-sm text-slate-500 sm:flex-row sm:text-left"
        >
            <p>
                © {{ date('Y') }} Ainaya Nurfaddilah.
            </p>

            <p>
                Document Management System Case Study.
            </p>
        </div>
    </footer>

    {{-- Back to top --}}
    <button
        id="scroll-top-button"
        type="button"
        aria-label="Back to top"
        class="border border-slate-200 bg-white text-slate-700 shadow-xl hover:bg-sky-500 hover:text-white dark:border-white/10 dark:bg-[#111724] dark:text-white dark:hover:bg-sky-400 dark:hover:text-slate-950"
    >
        <svg
            xmlns="http://www.w3.org/2000/svg"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
            class="h-5 w-5"
        >
            <path d="m18 15-6-6-6 6"></path>
        </svg>
    </button>

{{-- Premium gallery slider script --}}
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const slider =
            document.getElementById('project-gallery-slider');

        const previousButton =
            document.getElementById('gallery-prev');

        const nextButton =
            document.getElementById('gallery-next');

        const currentCounter =
            document.getElementById('gallery-current');

        const progressBar =
            document.getElementById('gallery-progress');

        if (
            !slider ||
            !previousButton ||
            !nextButton
        ) {
            return;
        }

        const galleryItems = Array.from(
            slider.querySelectorAll('[data-gallery-item]')
        );

        const getGap = () => {
            const sliderStyle =
                window.getComputedStyle(slider);

            return Number.parseFloat(
                sliderStyle.columnGap ||
                sliderStyle.gap ||
                '0'
            );
        };

        const getScrollAmount = () => {
            const firstItem = galleryItems[0];

            if (!firstItem) {
                return slider.clientWidth;
            }

            return firstItem.offsetWidth + getGap();
        };

        const getCurrentIndex = () => {
            const scrollAmount = getScrollAmount();

            if (!scrollAmount) {
                return 0;
            }

            return Math.round(
                slider.scrollLeft / scrollAmount
            );
        };

        const updateGalleryState = () => {
            const currentIndex = Math.min(
                getCurrentIndex(),
                galleryItems.length - 1
            );

            const maxScroll =
                slider.scrollWidth -
                slider.clientWidth;

            const progress =
                maxScroll > 0
                    ? (slider.scrollLeft / maxScroll) * 100
                    : 100;

            if (currentCounter) {
                currentCounter.textContent =
                    String(currentIndex + 1)
                        .padStart(2, '0');
            }

            if (progressBar) {
                progressBar.style.width =
                    `${Math.max(8, progress)}%`;
            }

            previousButton.disabled =
                slider.scrollLeft <= 5;

            nextButton.disabled =
                slider.scrollLeft >= maxScroll - 5;
        };

        previousButton.addEventListener(
            'click',
            () => {
                slider.scrollBy({
                    left: -getScrollAmount(),
                    behavior: 'smooth',
                });
            }
        );

        nextButton.addEventListener(
            'click',
            () => {
                slider.scrollBy({
                    left: getScrollAmount(),
                    behavior: 'smooth',
                });
            }
        );

        slider.addEventListener(
            'scroll',
            updateGalleryState,
            { passive: true }
        );

        window.addEventListener(
            'resize',
            updateGalleryState
        );

        updateGalleryState();
    });
</script>

{{-- Gallery lightbox script --}}
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const galleryItems = Array.from(
            document.querySelectorAll('[data-gallery-item]')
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

        const backButton =
            document.getElementById('lightbox-back');

        const closeButton =
            document.getElementById('lightbox-close');

        const previousButton =
            document.getElementById('lightbox-prev');

        const nextButton =
            document.getElementById('lightbox-next');

        if (
            galleryItems.length === 0 ||
            !lightbox ||
            !lightboxImage ||
            !backButton ||
            !closeButton
        ) {
            return;
        }

        let activeIndex = 0;

        const updateLightbox = () => {
            const activeItem =
                galleryItems[activeIndex];

            if (!activeItem) {
                return;
            }

            const image =
                activeItem.dataset.image || '';

            const title =
                activeItem.dataset.title || 'Project Screenshot';

            const category =
                activeItem.dataset.category || 'Project Gallery';

            lightboxImage.src = image;
            lightboxImage.alt = title;

            if (lightboxTitle) {
                lightboxTitle.textContent = title;
            }

            if (lightboxCategory) {
                lightboxCategory.textContent = category;
            }

            if (lightboxCounter) {
                const current =
                    String(activeIndex + 1)
                        .padStart(2, '0');

                const total =
                    String(galleryItems.length)
                        .padStart(2, '0');

                lightboxCounter.textContent =
                    `${current} / ${total}`;
            }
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

            document.body.style.overflow =
                'hidden';

            closeButton.focus();
        };

        const closeLightbox = () => {
            lightbox.classList.add('hidden');
            lightbox.classList.remove('flex');

            lightbox.setAttribute(
                'aria-hidden',
                'true'
            );

            lightboxImage.src = '';

            document.body.style.overflow = '';

            galleryItems[activeIndex]?.focus();
        };

        const showPreviousImage = () => {
            activeIndex =
                activeIndex === 0
                    ? galleryItems.length - 1
                    : activeIndex - 1;

            updateLightbox();
        };

        const showNextImage = () => {
            activeIndex =
                activeIndex === galleryItems.length - 1
                    ? 0
                    : activeIndex + 1;

            updateLightbox();
        };

        galleryItems.forEach(
            (item, index) => {
                item.addEventListener(
                    'click',
                    () => openLightbox(index)
                );
            }
        );

        backButton.addEventListener(
            'click',
            closeLightbox
        );

        closeButton.addEventListener(
            'click',
            closeLightbox
        );

        previousButton?.addEventListener(
            'click',
            showPreviousImage
        );

        nextButton?.addEventListener(
            'click',
            showNextImage
        );

        lightbox.addEventListener(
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
                const isOpen =
                    lightbox.classList.contains('flex');

                if (!isOpen) {
                    return;
                }

                if (event.key === 'Escape') {
                    closeLightbox();
                }

                if (event.key === 'ArrowLeft') {
                    showPreviousImage();
                }

                if (event.key === 'ArrowRight') {
                    showNextImage();
                }
            }
        );
    });
</script>

</body>
</html>