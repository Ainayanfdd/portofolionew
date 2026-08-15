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
        content="Portfolio of Ainaya Nurfaddilah, Web Developer and Informatics Engineering graduate."
    >

    <title>
        Ainaya Nurfaddilah | Portofolio
    </title>

    {{-- Mencegah flash tema putih --}}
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
    class="overflow-x-hidden bg-[#f8fafc] text-slate-950 antialiased transition-colors duration-300 dark:bg-[#0b0f19] dark:text-white"
>
    {{-- Scroll progress --}}
    <div id="scroll-progress">
        <div id="scroll-progress-bar"></div>
    </div>

    {{-- ====================================================== --}}
{{-- CREATIVE NAVIGATION --}}
{{-- ====================================================== --}}

<nav
    class="fixed inset-x-0 top-0 z-[100] px-4 pt-3 sm:px-6"
>
    {{-- Garis gradient dekoratif --}}
    <div
        class="pointer-events-none absolute inset-x-0 top-0 h-[3px] bg-gradient-to-r from-sky-400 via-blue-500 to-violet-500"
    ></div>

    <div
        class="mx-auto flex h-[72px] max-w-6xl items-center justify-between rounded-[1.35rem] border border-slate-200/80 bg-white/80 px-4 shadow-[0_15px_45px_rgba(15,23,42,0.08)] backdrop-blur-2xl transition-colors sm:px-5 dark:border-white/10 dark:bg-[#101522]/85 dark:shadow-[0_18px_50px_rgba(0,0,0,0.25)]"
    >
        {{-- ================================================== --}}
        {{-- BRAND --}}
        {{-- ================================================== --}}

        <a
            href="#home"
            class="group relative z-10 flex items-center gap-3"
        >
            {{-- Monogram --}}
            <span
                class="relative grid h-11 w-11 place-items-center overflow-hidden rounded-2xl bg-slate-950 text-sm font-black text-white shadow-lg transition duration-300 group-hover:-rotate-3 group-hover:scale-105 dark:bg-white dark:text-slate-950"
            >
                AN

                <span
                    class="absolute -right-2 -top-2 h-5 w-5 rounded-full bg-sky-400 blur-[5px]"
                ></span>
            </span>

            {{-- Nama --}}
            <span class="hidden xl:block">
                <span
                    class="block text-lg font-black leading-none tracking-[-0.04em] text-slate-950 dark:text-white"
                >
                    Ainaya<span class="text-sky-500"> Nurfaddilah</span>
                </span>

                <span
                    class="mt-1 block text-[10px] font-bold uppercase tracking-[0.22em] text-slate-400"
                >
                   Informatics Engineering
                </span>
            </span>
        </a>

        {{-- ================================================== --}}
        {{-- DESKTOP NAVIGATION --}}
        {{-- ================================================== --}}

        <div
            class="hidden items-center rounded-full border border-slate-200/80 bg-slate-100/70 p-1.5 text-sm font-bold text-slate-500 md:flex dark:border-white/10 dark:bg-white/[0.035] dark:text-slate-400"
        >
            <a
                href="#home"
                data-nav-link
                class="rounded-full px-4 py-2.5 transition hover:bg-white hover:text-sky-600 hover:shadow-sm dark:hover:bg-white/[0.07] dark:hover:text-sky-300"
            >
                Home
            </a>

            <a
                href="#about"
                data-nav-link
                class="rounded-full px-4 py-2.5 transition hover:bg-white hover:text-sky-600 hover:shadow-sm dark:hover:bg-white/[0.07] dark:hover:text-sky-300"
            >
                About
            </a>

            <a
                href="#education"
                data-nav-link
                class="rounded-full px-4 py-2.5 transition hover:bg-white hover:text-sky-600 hover:shadow-sm dark:hover:bg-white/[0.07] dark:hover:text-sky-300"
            >
                Education
            </a>

            <a
                href="#skills"
                data-nav-link
                class="rounded-full px-4 py-2.5 transition hover:bg-white hover:text-sky-600 hover:shadow-sm dark:hover:bg-white/[0.07] dark:hover:text-sky-300"
            >
                Skills
            </a>

            {{-- Projects + Experience digabung --}}
            <div class="group relative">
                <button
                    type="button"
                    class="flex items-center gap-2 rounded-full px-4 py-2.5 transition hover:bg-white hover:text-sky-600 hover:shadow-sm focus:bg-white focus:text-sky-600 dark:hover:bg-white/[0.07] dark:hover:text-sky-300 dark:focus:bg-white/[0.07] dark:focus:text-sky-300"
                >
                    Work

                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        class="h-3.5 w-3.5 transition duration-300 group-hover:rotate-180 group-focus-within:rotate-180"
                    >
                        <path d="m6 9 6 6 6-6"></path>
                    </svg>
                </button>

                {{-- Dropdown --}}
                <div
                    class="invisible absolute left-1/2 top-[calc(100%+12px)] w-64 -translate-x-1/2 translate-y-2 opacity-0 transition duration-200 group-hover:visible group-hover:translate-y-0 group-hover:opacity-100 group-focus-within:visible group-focus-within:translate-y-0 group-focus-within:opacity-100"
                >
                    {{-- Panah dropdown --}}
                    <div
                        class="absolute -top-2 left-1/2 h-4 w-4 -translate-x-1/2 rotate-45 border-l border-t border-slate-200 bg-white dark:border-white/10 dark:bg-[#151b29]"
                    ></div>

                    <div
                        class="relative space-y-1 rounded-2xl border border-slate-200 bg-white p-2 shadow-[0_20px_50px_rgba(15,23,42,0.16)] dark:border-white/10 dark:bg-[#151b29]"
                    >
                        <a
                            href="#projects"
                            data-nav-link
                            class="group/item flex items-center gap-3 rounded-xl p-3 transition hover:bg-sky-50 dark:hover:bg-sky-400/[0.07]"
                        >
                            <span
                                class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-sky-100 text-sky-600 transition group-hover/item:rotate-3 dark:bg-sky-400/10 dark:text-sky-300"
                            >
                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                    class="h-5 w-5"
                                >
                                    <rect
                                        width="18"
                                        height="14"
                                        x="3"
                                        y="5"
                                        rx="2"
                                    ></rect>

                                    <path d="M8 5V3h8v2"></path>
                                </svg>
                            </span>

                            <span>
                                <span
                                    class="block font-black text-slate-900 dark:text-white"
                                >
                                    Projects
                                </span>

                                <span
                                    class="mt-0.5 block text-xs font-medium text-slate-400"
                                >
                                    Selected digital works
                                </span>
                            </span>
                        </a>

                        <a
                            href="#experience"
                            data-nav-link
                            class="group/item flex items-center gap-3 rounded-xl p-3 transition hover:bg-violet-50 dark:hover:bg-violet-400/[0.07]"
                        >
                            <span
                                class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-violet-100 text-violet-600 transition group-hover/item:-rotate-3 dark:bg-violet-400/10 dark:text-violet-300"
                            >
                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                    class="h-5 w-5"
                                >
                                    <path d="M12 2v20"></path>
                                    <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7H14a3.5 3.5 0 0 1 0 7H6"></path>
                                </svg>
                            </span>

                            <span>
                                <span
                                    class="block font-black text-slate-900 dark:text-white"
                                >
                                    Experience
                                </span>

                                <span
                                    class="mt-0.5 block text-xs font-medium text-slate-400"
                                >
                                    Journey and activities
                                </span>
                            </span>
                        </a>
                    </div>
                </div>
            </div>

            <a
                href="#contact"
                data-nav-link
                class="rounded-full px-4 py-2.5 transition hover:bg-white hover:text-sky-600 hover:shadow-sm dark:hover:bg-white/[0.07] dark:hover:text-sky-300"
            >
                Contact
            </a>
        </div>

        {{-- ================================================== --}}
        {{-- RIGHT ACTIONS --}}
        {{-- ================================================== --}}

        <div class="flex items-center gap-2">
            {{-- Theme toggle --}}
            <button
                type="button"
                data-theme-toggle
                aria-label="Ganti tema"
                class="group grid h-11 w-11 place-items-center rounded-2xl border border-slate-200 bg-white text-slate-700 shadow-sm transition duration-300 hover:-translate-y-0.5 hover:rotate-6 hover:border-sky-400 hover:text-sky-600 dark:border-white/10 dark:bg-white/5 dark:text-slate-300 dark:hover:text-sky-300"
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

            {{-- CTA --}}
            <a
                href="#contact"
                class="group hidden items-center gap-2 rounded-2xl bg-slate-950 px-5 py-3 text-sm font-black text-white shadow-lg transition duration-300 hover:-translate-y-0.5 hover:bg-sky-500 sm:inline-flex dark:bg-white dark:text-slate-950 dark:hover:bg-sky-300"
            >
                Let’s Talk
            </a>

            {{-- Mobile menu button --}}
            <button
                id="mobile-menu-button"
                type="button"
                aria-label="Buka menu"
                aria-expanded="false"
                class="grid h-11 w-11 place-items-center rounded-2xl border border-slate-200 bg-white text-slate-700 shadow-sm md:hidden dark:border-white/10 dark:bg-white/5 dark:text-white"
            >
                <svg
                    xmlns="http://www.w3.org/2000/svg"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    class="h-5 w-5"
                >
                    <path d="M4 7h16"></path>
                    <path d="M4 12h16"></path>
                    <path d="M4 17h16"></path>
                </svg>
            </button>
        </div>
    </div>

    {{-- ================================================== --}}
    {{-- MOBILE NAVIGATION --}}
    {{-- ================================================== --}}

    <div
        id="mobile-menu"
        class="mx-auto mt-2 hidden max-w-6xl overflow-hidden rounded-[1.35rem] border border-slate-200 bg-white/95 p-3 shadow-2xl backdrop-blur-2xl md:hidden dark:border-white/10 dark:bg-[#101522]/95"
    >
        <div
            class="grid gap-1 text-sm font-bold text-slate-600 dark:text-slate-300"
        >
            <a
                href="#home"
                data-mobile-link
                class="rounded-xl px-4 py-3 transition hover:bg-sky-50 hover:text-sky-600 dark:hover:bg-sky-400/[0.07] dark:hover:text-sky-300"
            >
                Home
            </a>

            <a
                href="#about"
                data-mobile-link
                class="rounded-xl px-4 py-3 transition hover:bg-sky-50 hover:text-sky-600 dark:hover:bg-sky-400/[0.07] dark:hover:text-sky-300"
            >
                About
            </a>

            <a
                href="#education"
                data-mobile-link
                class="rounded-xl px-4 py-3 transition hover:bg-sky-50 hover:text-sky-600 dark:hover:bg-sky-400/[0.07] dark:hover:text-sky-300"
            >
                Education
            </a>

            <a
                href="#skills"
                data-mobile-link
                class="rounded-xl px-4 py-3 transition hover:bg-sky-50 hover:text-sky-600 dark:hover:bg-sky-400/[0.07] dark:hover:text-sky-300"
            >
                Skills
            </a>

            {{-- Work group --}}
            <div
                class="mt-1 rounded-2xl border border-slate-200 bg-slate-50 p-2 dark:border-white/10 dark:bg-white/[0.025]"
            >
                <p
                    class="px-3 py-2 text-[11px] font-black uppercase tracking-[0.22em] text-slate-400"
                >
                    Work
                </p>

                <div class="grid grid-cols-2 gap-2">
                    <a
                        href="#projects"
                        data-mobile-link
                        class="rounded-xl bg-white px-4 py-3 text-center text-slate-700 shadow-sm transition hover:text-sky-600 dark:bg-white/5 dark:text-white dark:hover:text-sky-300"
                    >
                        Projects
                    </a>

                    <a
                        href="#experience"
                        data-mobile-link
                        class="rounded-xl bg-white px-4 py-3 text-center text-slate-700 shadow-sm transition hover:text-violet-600 dark:bg-white/5 dark:text-white dark:hover:text-violet-300"
                    >
                        Experience
                    </a>
                </div>
            </div>

            <a
                href="#contact"
                data-mobile-link
                class="mt-1 rounded-xl bg-slate-950 px-4 py-3 text-center font-black text-white transition hover:bg-sky-500 dark:bg-white dark:text-slate-950 dark:hover:bg-sky-300"
            >
                Contact Me
            </a>
        </div>
    </div>
</nav>

{{-- ====================================================== --}}
{{-- HERO --}}
{{-- ====================================================== --}}

<main
    id="home"
    class="relative isolate overflow-hidden bg-[#f8fafc] transition-colors xl:min-h-screen dark:bg-[#0b0f19]"
>
    {{-- Decorative glow kiri --}}
    <div
        class="pointer-events-none absolute -left-52 top-20 h-[440px] w-[440px] rounded-full bg-sky-300/25 blur-[150px] dark:bg-sky-500/10"
    ></div>

    {{-- Decorative glow kanan --}}
    <div
        class="pointer-events-none absolute -right-48 bottom-0 hidden h-[500px] w-[500px] rounded-full bg-indigo-300/20 blur-[170px] xl:block dark:bg-indigo-600/10"
    ></div>

    {{-- ================================================== --}}
    {{-- PROFILE VISUAL --}}
    {{-- ================================================== --}}

    {{-- Desktop: Interactive Lanyard ID Card --}}
    <div
        id="lanyard-3d-root"
        class="absolute inset-0 z-0 hidden xl:block"
        aria-hidden="true"
    ></div>

    {{-- Mobile: Normal Profile Photo --}}
    <div
        class="flex items-center justify-center px-5 pt-28 md:hidden"
    >
        <div
            class="relative overflow-hidden rounded-[2rem] border border-white/70 bg-white/70 p-2 shadow-[0_25px_70px_rgba(15,23,42,0.12)] backdrop-blur-xl dark:border-white/10 dark:bg-white/[0.05]"
        >
            <img
                src="{{ asset('images/user/ppp.png') }}"
                alt="Ainaya Nurfaddilah"
                class="h-[300px] w-[225px] rounded-[1.5rem] object-cover sm:h-[340px] sm:w-[255px]"
            >
        </div>
    </div>

    {{-- ================================================== --}}
    {{-- HERO CONTENT --}}
    {{-- ================================================== --}}

    <div
        class="pointer-events-none relative z-20 mx-auto grid w-full max-w-6xl grid-cols-1 items-center px-5 pb-8 pt-6 sm:px-6 md:grid-cols-2 md:items-start md:gap-10 md:pb-6 md:pt-32 lg:gap-12 xl:min-h-screen xl:items-center xl:gap-14 xl:pb-32 xl:pt-28"
    >
        {{-- ================================================== --}}
        {{-- HERO TEXT --}}
        {{-- ================================================== --}}

        <div
            class="pointer-events-auto relative z-50 mx-auto w-full max-w-[650px] py-6 text-center md:mx-0 md:max-w-[440px] md:py-0 md:text-left xl:max-w-[570px]"
            data-reveal="left"
        >
            {{-- Availability --}}
            <div
                class="mb-5 inline-flex items-center gap-3 rounded-full border border-slate-200 bg-white/75 px-4 py-2 text-sm font-semibold text-slate-600 shadow-sm backdrop-blur-xl dark:border-white/10 dark:bg-white/5 dark:text-slate-300"
            >
                <span
                    class="h-2 w-2 animate-pulse rounded-full bg-emerald-500 shadow-[0_0_14px_rgba(16,185,129,0.7)]"
                ></span>

                Available for new opportunities
            </div>

            {{-- Intro --}}
            <p
                class="font-mono text-xs font-bold uppercase tracking-[0.22em] text-sky-600 sm:text-sm sm:tracking-[0.32em] dark:text-sky-400"
            >
                Hello, welcome to my portfolio
            </p>

            {{-- Name --}}
            <h1
                class="mx-auto mt-4 max-w-[650px] font-black leading-[0.98] tracking-[-0.055em] text-slate-950 md:mx-0 md:max-w-[440px] xl:max-w-[570px] dark:text-white"
            >
                <span class="block text-5xl sm:text-[3.35rem] md:text-[3rem] lg:text-[3.45rem] xl:text-[4.2rem]">
                    I'm
                    <span
                        class="bg-gradient-to-r from-sky-500 via-blue-500 to-indigo-500 bg-clip-text text-transparent"
                    >
                        Ainaya
                    </span>
                </span>

                <span
                    class="mt-1 block bg-gradient-to-r from-sky-500 via-blue-500 to-indigo-500 bg-clip-text text-5xl text-transparent sm:text-[3.35rem] md:text-[3rem] lg:text-[3.45rem] xl:text-[4.2rem]"
                >
                    Nurfaddilah.
                </span>
            </h1>

            {{-- Typing role --}}
            <div
                class="mt-5 min-h-9 text-xl font-bold tracking-[-0.02em] text-slate-600 sm:text-2xl dark:text-slate-300"
            >
                <span
                    data-typing
                    data-words='["UI Designer", "Front-end Developer", "Web Developer", "Creative Technologist"]'
                ></span>

                <span class="typing-cursor text-sky-500"></span>
            </div>

            {{-- Short description --}}
            <p
                class="mx-auto mt-5 max-w-xl text-base leading-7 text-slate-500 md:mx-0 md:max-w-[410px] xl:max-w-[500px] dark:text-slate-400"
            >
                I create clean, responsive, and meaningful digital
                experiences through UI design and web development.
            </p>


        </div>

        {{-- ================================================== --}}
        {{-- TABLET PROFILE PHOTO --}}
        {{-- md sampai sebelum xl: foto biasa di kanan --}}
        {{-- ================================================== --}}

        <div
            class="pointer-events-none relative hidden items-start justify-center md:flex xl:hidden"
            data-reveal="right"
        >
            <div
                class="pointer-events-auto relative overflow-hidden rounded-[2rem] border border-white/70 bg-white/70 p-2.5 shadow-[0_28px_75px_rgba(15,23,42,0.14)] backdrop-blur-xl dark:border-white/10 dark:bg-white/[0.05]"
            >
                <div
                    class="pointer-events-none absolute -inset-10 -z-10 rounded-full bg-sky-300/20 blur-[80px] dark:bg-sky-500/10"
                ></div>

                <img
                    src="{{ asset('images/user/ppp.png') }}"
                    alt="Ainaya Nurfaddilah"
                    class="h-[330px] w-[248px] rounded-[1.55rem] object-cover object-center lg:h-[370px] lg:w-[278px]"
                >
            </div>
        </div>

        {{-- ================================================== --}}
        {{-- DESKTOP LANYARD AREA --}}
        {{-- xl ke atas: ID Card 3D --}}
        {{-- ================================================== --}}

        <div
            class="pointer-events-none relative hidden min-h-[620px] w-full xl:block"
            data-reveal="right"
            aria-hidden="true"
        >
            <div
                class="absolute left-1/2 top-1/2 h-[430px] w-[430px] -translate-x-1/2 -translate-y-1/2 rounded-full bg-sky-300/15 blur-[110px] dark:bg-sky-500/[0.07]"
            ></div>
        </div>
    </div>

    {{-- ================================================== --}}
    {{-- HERO BOTTOM ACTIONS --}}
    {{-- ================================================== --}}
    <div
        class="pointer-events-none relative z-[70] mx-auto mt-2 w-full max-w-6xl px-5 pb-10 sm:px-6 md:-mt-1 md:pb-12 xl:absolute xl:inset-x-0 xl:bottom-24 xl:mt-0 xl:pb-0"
    >
        <div
            class="pointer-events-auto mx-auto flex w-fit max-w-full flex-col items-center gap-3 rounded-[1.5rem] border border-slate-200/80 bg-white/85 p-2.5 shadow-[0_18px_55px_rgba(15,23,42,0.10)] backdrop-blur-2xl sm:flex-row sm:flex-wrap sm:justify-center dark:border-white/10 dark:bg-[#101522]/90 dark:shadow-[0_18px_50px_rgba(0,0,0,0.28)]"
        >
            {{-- Primary actions --}}
            <div class="flex flex-wrap items-center justify-center gap-2.5">
                <a
                    href="#projects"
                    class="group inline-flex cursor-pointer items-center gap-2 rounded-full bg-slate-950 px-6 py-3 text-sm font-black text-white shadow-lg transition duration-300 hover:-translate-y-0.5 hover:bg-sky-500 dark:bg-white dark:text-slate-950 dark:hover:bg-sky-300"
                >
                    Explore My Work
                    <span class="transition group-hover:translate-x-1">→</span>
                </a>

                <a
                    href="#contact"
                    class="inline-flex cursor-pointer items-center rounded-full border border-slate-300 bg-white/70 px-6 py-3 text-sm font-black text-slate-800 transition duration-300 hover:-translate-y-0.5 hover:border-sky-500 hover:text-sky-600 dark:border-white/15 dark:bg-white/5 dark:text-white dark:hover:border-sky-400 dark:hover:text-sky-300"
                >
                    Contact Me
                </a>
            </div>

            <span
                aria-hidden="true"
                class="hidden h-7 w-px bg-slate-200 sm:block dark:bg-white/10"
            ></span>

            {{-- Social links --}}
            <div
                class="flex flex-wrap items-center justify-center gap-4 px-2 text-sm font-bold text-slate-500 dark:text-slate-400"
            >
                <a
                    href="https://github.com/Ainayanfdd"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="cursor-pointer transition hover:text-sky-500"
                >
                    GitHub
                </a>

                <span
                    aria-hidden="true"
                    class="pointer-events-none h-1 w-1 rounded-full bg-slate-300 dark:bg-slate-700"
                ></span>

                <a
                    href="https://www.linkedin.com/in/ainaya-nurfaddilah-9127a52a5"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="cursor-pointer transition hover:text-sky-500"
                >
                    LinkedIn
                </a>

                <span
                    aria-hidden="true"
                    class="pointer-events-none h-1 w-1 rounded-full bg-slate-300 dark:bg-slate-700"
                ></span>

                <a
                    href="https://www.instagram.com/anyanrfdlah_"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="cursor-pointer transition hover:text-sky-500"
                >
                    Instagram
                </a>
            </div>
        </div>
    </div>
</main>

    {{-- ====================================================== --}}
    {{-- MAIN CONTENT --}}
    {{-- ====================================================== --}}

    <div
        class="relative z-40 bg-[#f8fafc] px-5 pb-28 transition-colors dark:bg-[#0b0f19] sm:px-6"
    >
        <div
            class="mx-auto max-w-6xl space-y-8"
        >
            {{-- About --}}
          {{-- ====================================================== --}}
{{-- ABOUT ME --}}
{{-- ====================================================== --}}

<section
    id="about"
    data-reveal
    class="premium-card rounded-[2rem] border border-slate-200 bg-white p-7 shadow-[0_18px_60px_rgba(15,23,42,0.06)] sm:p-10 dark:border-white/10 dark:bg-[#111724] dark:shadow-none"
>
    {{-- Header --}}
    <div
        class="flex flex-col gap-6 sm:flex-row sm:items-start sm:justify-between"
    >
        <div>
            <p
                class="font-mono text-sm font-black uppercase tracking-[0.3em] text-sky-600 dark:text-sky-400"
            >
                About Me
            </p>

            <h2
                class="mt-5 text-4xl font-black leading-[1.08] tracking-[-0.045em] text-slate-950 sm:text-5xl dark:text-white"
            >
                Let me introduce
                <br>
                myself.
            </h2>
        </div>

        {{-- Normal / Dev toggle --}}
        <button
            id="about-view-toggle"
            type="button"
            aria-pressed="false"
            aria-label="Aktifkan Dev View"
            class="relative z-20 inline-flex w-fit cursor-pointer select-none items-center gap-3 rounded-full border border-sky-400 px-4 py-2.5 text-sm font-bold text-sky-600 transition hover:bg-sky-50 dark:text-sky-400 dark:hover:bg-sky-400/10"
        >
            <span class="font-mono text-sm font-black">
                &lt;/&gt;
            </span>

            <span class="about-toggle-track">
                <span class="about-toggle-knob"></span>
            </span>

            <span id="about-view-label">
                Dev view
            </span>
        </button>
    </div>

    {{-- ================================================== --}}
    {{-- NORMAL VIEW --}}
    {{-- ================================================== --}}

    <div
        id="about-normal-view"
        class="mt-10 grid gap-6 lg:grid-cols-[1.35fr_0.65fr]"
    >
        {{-- Introduction --}}
        <div class="space-y-5">
            <div
                class="rounded-[1.75rem] border border-slate-200 bg-slate-50 p-6 sm:p-8 dark:border-white/10 dark:bg-white/[0.025]"
            >
                <p
                    class="text-lg leading-9 text-slate-600 dark:text-slate-400"
                >
                    I’m

                    <span
                        class="font-black text-slate-950 dark:text-white"
                    >
                        Ainaya Nurfaddilah
                    </span>,

                    a

                    <span
                        class="font-black text-sky-600 dark:text-sky-400"
                    >
                         Informatics Engineering graduate
                    </span>

                    with an interest in technology, learning new
things, and creating meaningful digital
experiences through design and development.
                </p>

                <p
                    class="mt-5 text-lg leading-9 text-slate-600 dark:text-slate-400"
                >
                    I’m currently based in

                    <span
                        class="font-black text-slate-950 dark:text-white"
                    >
                        Batam, Indonesia
                    </span>

                    and open to opportunities where I can
                    grow, collaborate, and turn thoughtful
                    ideas into polished digital interfaces.
                </p>
            </div>

            {{-- Personal Principle --}}
<div
    class="rounded-[1.5rem] border border-sky-200 bg-sky-50/70 p-5 dark:border-sky-400/15 dark:bg-sky-400/[0.05]"
>
    <p
        class="text-sm font-black uppercase tracking-[0.2em] text-sky-600 dark:text-sky-400"
    >
        My Principle
    </p>

    <p
        class="mt-3 text-lg font-black leading-8 text-slate-800 dark:text-white"
    >
        “Stay curious, keep learning, and turn ideas into
        meaningful solutions.”
    </p>
</div>
        </div>

        {{-- Quick Info --}}
        <aside
            class="h-fit rounded-[1.75rem] border border-slate-200 bg-gradient-to-br from-sky-50 to-white p-6 sm:p-7 dark:border-white/10 dark:from-sky-500/[0.07] dark:to-white/[0.02]"
        >
            <p
                class="font-mono text-sm font-black uppercase tracking-[0.25em] text-sky-600 dark:text-sky-400"
            >
                Quick Info
            </p>

            <div class="mt-7 space-y-6">
                <div>
                    <p
                        class="text-sm text-slate-500 dark:text-slate-400"
                    >
                        Focus
                    </p>

                    <p
                        class="mt-1 text-xl font-black text-slate-950 dark:text-white"
                    >
                        UI Designer - Frontend 
                    </p>
                </div>

                <div>
                    <p
                        class="text-sm text-slate-500 dark:text-slate-400"
                    >
                        Based In
                    </p>

                    <p
                        class="mt-1 text-xl font-black text-slate-950 dark:text-white"
                    >
                        Batam, Indonesia
                    </p>
                </div>

                <div>
                    <p
                        class="text-sm text-slate-500 dark:text-slate-400"
                    >
                        Status
                    </p>

                    <div
                        class="mt-2 inline-flex items-center gap-2 rounded-full bg-emerald-100 px-3 py-1.5 text-sm font-black text-emerald-700 dark:bg-emerald-400/10 dark:text-emerald-400"
                    >
                        <span
                            class="h-2 w-2 animate-pulse rounded-full bg-emerald-500"
                        ></span>

                        Open to Work
                    </div>
                </div>
            </div>

           

            <a
                href="#contact"
                class="mt-6 inline-flex w-full items-center justify-center rounded-full bg-slate-950 px-5 py-3 font-black text-white transition hover:-translate-y-1 hover:bg-sky-500 dark:bg-white dark:text-slate-950 dark:hover:bg-sky-300"
            >
                Let’s Work Together
            </a>
        </aside>
    </div>

    {{-- ================================================== --}}
    {{-- DEV VIEW --}}
    {{-- ================================================== --}}

    <div
        id="about-dev-view"
        class="mt-9"
        hidden
    >
        <div
            class="overflow-hidden rounded-[1.5rem] border border-slate-200 bg-[#f4f7fa] shadow-sm dark:border-white/10 dark:bg-[#090d16]"
        >
            {{-- Editor header --}}
            <div
                class="flex items-center justify-between border-b border-slate-200 px-5 py-4 dark:border-white/10"
            >
                <div class="flex items-center gap-2">
                    <span
                        class="h-3 w-3 rounded-full bg-rose-400"
                    ></span>

                    <span
                        class="h-3 w-3 rounded-full bg-amber-400"
                    ></span>

                    <span
                        class="h-3 w-3 rounded-full bg-emerald-400"
                    ></span>

                    <span
                        class="ml-3 font-mono text-xs font-bold text-slate-400"
                    >
                        about-me.tsx
                    </span>
                </div>

                <span
                    class="rounded-full bg-sky-100 px-3 py-1 font-mono text-xs font-bold text-sky-700 dark:bg-sky-400/10 dark:text-sky-300"
                >
                    TypeScript
                </span>
            </div>

            {{-- Code --}}
            <div
                class="overflow-x-auto p-5 sm:p-8"
            >
<pre class="min-w-[820px] font-mono text-[13px] leading-8 text-slate-700 sm:text-[14px] dark:text-slate-300"><code><span class="text-blue-700 dark:text-sky-400">import</span> Ainaya <span class="text-blue-700 dark:text-sky-400">from</span> <span class="text-rose-500">"@ainaya/core"</span>;

<span class="text-slate-400">// -------------------------------------------------------------------</span>

<span class="text-blue-700 dark:text-sky-400">type</span> Profile = &#123;
    <span class="text-cyan-600 dark:text-cyan-400">name</span>: string;
    <span class="text-cyan-600 dark:text-cyan-400">focus</span>: string;
    <span class="text-cyan-600 dark:text-cyan-400">location</span>: string;
    <span class="text-cyan-600 dark:text-cyan-400">status</span>: string;
    <span class="text-cyan-600 dark:text-cyan-400">interests</span>: string[];
&#125;;

<span class="text-blue-700 dark:text-sky-400">export default function</span> <span class="text-rose-500">AboutMe</span>() &#123;
    <span class="text-blue-700 dark:text-sky-400">return</span> (
        &lt;Ainaya
            <span class="text-violet-600 dark:text-violet-400">name</span>=<span class="text-emerald-600 dark:text-emerald-400">"Ainaya Nurfaddilah"</span>
            <span class="text-violet-600 dark:text-violet-400">focus</span>=<span class="text-emerald-600 dark:text-emerald-400">"UI Designer"</span>
            <span class="text-violet-600 dark:text-violet-400">location</span>=<span class="text-emerald-600 dark:text-emerald-400">"Batam, Indonesia"</span>
            <span class="text-violet-600 dark:text-violet-400">status</span>=<span class="text-emerald-600 dark:text-emerald-400">"Open to Work"</span>
            <span class="text-violet-600 dark:text-violet-400">interests</span>=&#123;[
                <span class="text-emerald-600 dark:text-emerald-400">"UI/UX Design"</span>,
                <span class="text-emerald-600 dark:text-emerald-400">"User-Centered Interfaces"</span>,
                <span class="text-emerald-600 dark:text-emerald-400">"Frontend Development"</span>,
                <span class="text-emerald-600 dark:text-emerald-400">"Meaningful Digital Experiences"</span>
            ]&#125;
            <span class="text-violet-600 dark:text-violet-400">personality</span>=&#123;&#123;
                <span class="text-cyan-600 dark:text-cyan-400">collaborative</span>: <span class="text-orange-500">true</span>,
                <span class="text-cyan-600 dark:text-cyan-400">curious</span>: <span class="text-orange-500">true</span>,
                <span class="text-cyan-600 dark:text-cyan-400">creative</span>: <span class="text-orange-500">true</span>
            &#125;&#125;
        /&gt;
    );
&#125;</code></pre>
            </div>

            {{-- Dev footer --}}
            <div
                class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-200 px-5 py-4 text-xs font-semibold text-slate-400 dark:border-white/10"
            >
                <span>
                    Ln 1, Col 1
                </span>

                <div class="flex items-center gap-4">
                    <span>UTF-8</span>
                    <span>TypeScript React</span>
                </div>
            </div>
        </div>
    </div>
</section>
            {{-- ====================================================== --}}
{{-- EDUCATION --}}
{{-- ====================================================== --}}

<section
    id="education"
    data-reveal
    class="premium-card rounded-[2rem] border border-slate-200 bg-white p-7 shadow-[0_18px_60px_rgba(15,23,42,0.06)] sm:p-10 dark:border-white/10 dark:bg-[#111724] dark:shadow-none"
>
    {{-- Judul --}}
    <p
        class="font-mono text-sm font-black uppercase tracking-[0.3em] text-sky-600 dark:text-sky-400"
    >
        Academic Journey
    </p>

    <h2
        class="mt-4 text-4xl font-black tracking-[-0.04em] text-slate-950 sm:text-5xl dark:text-white"
    >
        Education
    </h2>

    {{-- Education card --}}
    <div
        class="mt-9 overflow-hidden rounded-[1.75rem] border border-sky-200 bg-[#eaf4ff] p-5 sm:p-7 dark:border-sky-400/15 dark:bg-sky-500/[0.07]"
    >
        <div
            class="grid gap-7 md:grid-cols-[220px_1fr] lg:grid-cols-[240px_1fr]"
        >
{{-- Foto dan identitas --}}
<div class="flex w-full flex-col gap-4 self-start">
    {{-- Foto rasio 3:4 --}}
    <div
        class="group relative aspect-[3/4] w-full overflow-hidden rounded-[1.35rem] border border-white/80 bg-white shadow-md dark:border-white/10 dark:bg-white/5"
    >
        <img
            src="{{ asset('images/user/education-photo.jpg') }}"
            alt="Foto Ainaya Nurfaddilah"
            class="absolute inset-0 h-full w-full object-cover object-center transition duration-500 group-hover:scale-105"
        >

        {{-- Overlay tipis --}}
        <div
            class="pointer-events-none absolute inset-0 bg-gradient-to-t from-slate-950/10 via-transparent to-transparent"
        ></div>
    </div>

    {{-- Identitas di bawah foto --}}
    <div
        class="rounded-[1.25rem] border border-sky-400 bg-white/80 px-5 py-5 text-center shadow-sm backdrop-blur-sm dark:border-sky-400/40 dark:bg-white/[0.04]"
    >
        <p
            class="text-xs font-black uppercase tracking-[0.2em] text-sky-600 dark:text-sky-400"
        >
            Informatics Engineering
        </p>

        <p
            class="mt-2 text-lg font-black text-slate-950 dark:text-white"
        >
            Ainaya Nurfaddilah
        </p>
    </div>
</div>

            {{-- Informasi pendidikan --}}
            <div class="flex flex-col justify-center">
                <div class="space-y-9">
                    {{-- Politeknik Negeri Batam --}}
                    <article>
                        <div
                            class="flex flex-col justify-between gap-3 sm:flex-row sm:items-start"
                        >
                            <div>
                                <h3
                                    class="text-2xl font-black tracking-[-0.025em] text-[#172554] dark:text-white"
                                >
                                    Batam State Polytechnic
                                </h3>

                                <p
                                    class="mt-3 text-lg font-semibold text-slate-900 dark:text-slate-200"
                                >
                                    Diploma III | Informatics Engineering
                                </p>

                                <p
                                    class="mt-1 text-base text-slate-500 dark:text-slate-400"
                                >
                                    2023 – 2026 | GPA: 3.80 / 4.00
                                </p>
                            </div>
                        </div>
                    </article>

                    {{-- Garis pemisah --}}
                    <div
                        class="h-px bg-sky-200/80 dark:bg-white/10"
                    ></div>

                    {{-- Infinite Learning --}}
                    <article>
                        <div
                            class="flex flex-wrap items-center gap-3"
                        >
                            <h3
                                class="text-2xl font-black tracking-[-0.025em] text-[#172554] dark:text-white"
                            >
                                Studi Independen – Infinite Learning
                            </h3>

                            <span
                                class="inline-flex rounded-full bg-sky-100 px-4 py-1.5 text-sm font-black text-sky-600 dark:bg-sky-400/10 dark:text-sky-300"
                            >
                                MBKM
                            </span>
                        </div>

                        <p
                            class="mt-3 text-lg font-semibold text-slate-900 dark:text-slate-200"
                        >
                            UI/UX Design & Web Development
                        </p>

                        <p
                            class="mt-1 text-base text-slate-500 dark:text-slate-400"
                        >
                            August 2024 – December 2024
                        </p>
                    </article>

                    {{-- Garis pemisah --}}
                    <div
                        class="h-px bg-sky-200/80 dark:bg-white/10"
                    ></div>

                    {{-- SMA --}}
                    <article>
                        <h3
                            class="text-2xl font-black tracking-[-0.025em] text-[#172554] dark:text-white"
                        >
                            SMAN 1 Batam
                        </h3>

                        <p
                            class="mt-3 text-lg font-semibold text-slate-900 dark:text-slate-200"
                        >
                            Senior High School | Science Major
                        </p>

                        <p
                            class="mt-1 text-base text-slate-500 dark:text-slate-400"
                        >
                            2020 – 2023 | Final Grade: 83.81
                        </p>
                    </article>
                </div>

                {{-- Keahlian pendidikan --}}
                
            </div>
        </div>
    </div>
</section>

            {{-- Skills --}}
            <section
                id="skills"
                data-reveal
                class="premium-card rounded-[2rem] border border-slate-200 bg-white p-7 shadow-[0_18px_60px_rgba(15,23,42,0.06)] sm:p-10 dark:border-white/10 dark:bg-[#111724] dark:shadow-none"
            >
                <p
                    class="font-mono text-sm font-bold uppercase tracking-[0.3em] text-sky-600 dark:text-sky-400"
                >
                    Skills & Tools
                </p>

                <h2
                    class="mt-4 text-3xl font-black tracking-tight text-slate-950 sm:text-4xl dark:text-white"
                >
                    Technologies I work with.
                </h2>

                <div
                    class="mt-9 grid gap-5 md:grid-cols-3"
                >
                    @foreach ([
                        [
                            'title' => 'Frontend',
                            'icon' => 'UI',
                            'skills' => [
                                'HTML',
                                'CSS',
                                'Tailwind CSS',
                                'JavaScript',
                                'React'
                            ]
                        ],
                        [
                            'title' => 'Backend',
                            'icon' => '</>',
                            'skills' => [
                                'Laravel',
                                'PHP',
                                'MySQL',
                                'REST API'
                            ]
                        ],
                        [
                            'title' => 'Tools & Design',
                            'icon' => '✦',
                            'skills' => [
                                'Figma',
                                'Canva',
                                'CapCut',    
                                'GitHub',
                                'Git',
                                'VS Code',
                                'Vite',
                                'Excel',
                                'Word'
                            ]
                        ]
                    ] as $category)
                        <article
                            class="rounded-3xl border border-slate-200 bg-slate-50 p-6 transition hover:-translate-y-1 hover:border-sky-300 dark:border-white/10 dark:bg-white/[0.025] dark:hover:border-sky-400/30"
                        >
                            <div
                                class="grid h-12 w-12 place-items-center rounded-2xl bg-white font-mono font-black text-sky-600 shadow-sm dark:bg-white/5 dark:text-sky-300"
                            >
                                {{ $category['icon'] }}
                            </div>

                            <h3
                                class="mt-5 text-xl font-black text-slate-950 dark:text-white"
                            >
                                {{ $category['title'] }}
                            </h3>

                            <div
                                class="mt-5 flex flex-wrap gap-2"
                            >
                                @foreach ($category['skills'] as $skill)
                                    <span
                                        class="rounded-full border border-slate-200 bg-white px-3 py-1.5 text-sm font-semibold text-slate-600 dark:border-white/10 dark:bg-white/5 dark:text-slate-300"
                                    >
                                        {{ $skill }}
                                    </span>
                                @endforeach
                            </div>
                        </article>
                    @endforeach
                </div>

                {{-- Moving skills --}}
                <div
                    class="skills-marquee mt-9 border-y border-slate-200 py-4 dark:border-white/10"
                >
                    <div
                        class="skills-marquee-track"
                    >
                        @foreach (array_merge(
    [
        'Laravel',
        'PHP',
        'MySQL',
        'Tailwind CSS',
        'JavaScript',
        'React',
        'TypeScript',
        'Figma',
        'Canva',
        'CapCut',
        'GitHub',
        'Excel',    
        'Word'
    ],
    [
        'Laravel',
        'PHP',
        'MySQL',
        'Tailwind CSS',
        'JavaScript',
        'React',
        'TypeScript',
        'Figma',
        'Canva',
        'CapCut',
        'GitHub',
        'Excel',
        'Word'
    ]
) as $skill)
    <span
        class="rounded-full border border-slate-200 bg-slate-50 px-5 py-2 text-sm font-bold text-slate-600 dark:border-white/10 dark:bg-white/5 dark:text-slate-300"
    >
        {{ $skill }}
    </span>
@endforeach
                    </div>
                </div>
            </section>

{{-- ====================================================== --}}
{{-- PROJECTS --}}
{{-- ====================================================== --}}

@php
    $projects = [
        [
            'title' => 'Document Management System',
            'category' => 'Final Project',
            'year' => '2026',
            'status' => 'Completed',
            'description' =>
                'A web-based platform for managing physical documents, borrowing, returns, stock, retention, and document disposal.',
            'image' => 'images/document/document-cover.png',
            'tags' => [
                'Laravel',
                'PHP',
                'MySQL',
                'Tailwind CSS',
            ],
            'url' => route('projects.document-management'),
            'action' => 'View case study',
        ],

        [
            'title' => 'Geoportal Perkimtan Mobile',
            'category' => 'Mobile Development',
            'year' => '2025',
            'status' => 'Team Project',
            'description' =>
                'A mobile GIS application that provides accessible spatial information about housing, settlements, infrastructure, and public utilities in Batam.',
            'image' => 'images/geoportal/geoportal cover.png',
            'tags' => [
                'Flutter',
                'Dart',
                'Firebase',
                'Supabase',
            ],
            'url' => route('projects.geoportal-mobile'),
            'action' => 'View case study',
        ],

        [
            'title' => 'INTELEK Book Rental Website',
            'category' => 'Web Development',
            'year' => '2024',
            'status' => 'Team Project',
            'description' =>
                'A web-based book rental platform for discovering books, submitting rental orders, completing payments, and tracking borrowing activity.',
            'image' => 'images/intelek/intelek-cover.png',
            'tags' => [
                'Laravel',
                'PHP',
                'MySQL',
                'Tailwind CSS',
            ],
            'url' => route('projects.book-rental'),
            'action' => 'View case study',
        ],

       [
    'title' => 'LaporAja Mobile App',
    'category' => 'UI/UX Case Study',
    'year' => '2025',
    'status' => 'Figma Design',
    'description' =>
        'A mobile application design for reporting machine damage, monitoring report status, checking queues, and viewing maintenance history.',
    'image' => 'images/laporaja/laporaja-cover.png',
    'tags' => [
        'Figma',
        'UI/UX Design',
        'Wireframe',
        'Prototype',
    ],
    'url' => route('projects.laporaja'),
    'action' => 'View design case study',
],
    ];
@endphp

<section
    id="projects"
    data-reveal
    class="premium-card rounded-[2rem] border border-slate-200 bg-white p-6 shadow-[0_18px_60px_rgba(15,23,42,0.06)] sm:p-8 lg:p-10 dark:border-white/10 dark:bg-[#111724] dark:shadow-none"
>
    {{-- ================================================== --}}
    {{-- SECTION HEADER --}}
    {{-- ================================================== --}}

    <div
        class="flex flex-col justify-between gap-6 sm:flex-row sm:items-end"
    >
        <div>
            <p
                class="font-mono text-sm font-black uppercase tracking-[0.3em] text-sky-600 dark:text-sky-400"
            >
                Portfolio
            </p>

            <h2
                class="mt-4 text-3xl font-black tracking-[-0.04em] text-slate-950 sm:text-4xl dark:text-white"
            >
                Selected projects.
            </h2>

            <p
                class="mt-4 max-w-2xl leading-7 text-slate-600 dark:text-slate-400"
            >
                A selection of web development, mobile development,
                and UI/UX design projects I have worked on.
            </p>
        </div>

        <div
            class="flex flex-wrap items-center gap-5"
        >
            <span
                class="hidden font-mono text-xs font-bold uppercase tracking-[0.2em] text-slate-400 sm:block"
            >
                {{ count($projects) }} Selected Works
            </span>

            <a
                href="https://github.com/Ainayanfdd"
                target="_blank"
                rel="noopener noreferrer"
                class="inline-flex items-center gap-2 font-black text-sky-600 transition hover:gap-3 dark:text-sky-400"
            >
                All repositories
                <span>→</span>
            </a>
        </div>
    </div>

    {{-- ================================================== --}}
    {{-- PROJECT LIST --}}
    {{-- ================================================== --}}

    <div class="mt-10 space-y-6">
    @foreach ($projects as $index => $project)
        <article
            class="group relative grid overflow-hidden rounded-[1.75rem] border border-slate-200 bg-slate-50 transition duration-300 hover:-translate-y-1 hover:border-sky-300 hover:shadow-[0_22px_55px_rgba(15,23,42,0.12)] lg:min-h-[350px] lg:grid-cols-[0.92fr_1.08fr] dark:border-white/10 dark:bg-white/[0.025] dark:hover:border-sky-400/30"
        >
            {{-- ================================================== --}}
            {{-- PROJECT PREVIEW --}}
            {{-- ================================================== --}}

            <div
                class="relative min-h-[250px] overflow-hidden bg-gradient-to-br from-sky-100 via-blue-50 to-indigo-100 lg:min-h-[350px]
                    {{ $index % 2 !== 0 ? 'lg:order-2' : '' }}
                    dark:from-sky-500/15 dark:via-[#111724] dark:to-indigo-500/15"
            >
                @if (!empty($project['image']))
                    <img
                        src="{{ asset($project['image']) }}"
                        alt="{{ $project['title'] }}"
                        class="absolute inset-0 h-full w-full object-cover object-center transition duration-700 group-hover:scale-[1.03]"
                        onerror="
                            this.style.display = 'none';
                            this.nextElementSibling.style.display = 'grid';
                        "
                    >

                    {{-- Generic fallback --}}
                    <div
                        class="absolute inset-0 hidden place-items-center"
                    >
                        <div class="px-8 text-center">
                            <div
                                class="mx-auto grid h-16 w-16 place-items-center rounded-2xl bg-white font-mono text-xl font-black text-sky-600 shadow-xl dark:bg-white/10 dark:text-sky-300"
                            >
                                {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                            </div>

                            <p
                                class="mt-4 text-base font-black text-slate-900 dark:text-white"
                            >
                                {{ $project['title'] }}
                            </p>

                            <p
                                class="mt-1 text-xs text-slate-400"
                            >
                                Add project preview image
                            </p>
                        </div>
                    </div>
                @else
                    {{-- ========================================== --}}
                    {{-- CUSTOM LAPORAJA FIGMA PREVIEW --}}
                    {{-- ========================================== --}}

                    <div
                        class="absolute inset-0 overflow-hidden bg-gradient-to-br from-[#dff1ff] via-[#edf5ff] to-[#dbe5ff] dark:from-[#10243d] dark:via-[#111d31] dark:to-[#18213d]"
                    >
                        {{-- Decorations --}}
                        <div
                            class="absolute -left-16 -top-16 h-52 w-52 rounded-full bg-blue-400/20 blur-3xl"
                        ></div>

                        <div
                            class="absolute -bottom-20 -right-12 h-56 w-56 rounded-full bg-cyan-400/20 blur-3xl"
                        ></div>

                        {{-- Phone mockups --}}
                        <div
                            class="absolute inset-x-0 bottom-14 top-14 flex items-center justify-center gap-3 px-5 sm:gap-5"
                        >
                            {{-- Phone 1 --}}
                            <div
                                class="relative h-[190px] w-[88px] -rotate-6 overflow-hidden rounded-[1.45rem] border-[5px] border-slate-950 bg-white shadow-[0_20px_45px_rgba(15,23,42,0.25)] transition duration-500 group-hover:-translate-y-2 group-hover:-rotate-3 sm:h-[230px] sm:w-[108px] dark:border-slate-800"
                            >
                                <div
                                    class="absolute left-1/2 top-1.5 h-2 w-8 -translate-x-1/2 rounded-full bg-slate-950"
                                ></div>

                                <div class="px-2 pb-3 pt-6">
                                    <div
                                        class="flex items-center justify-between"
                                    >
                                        <div
                                            class="h-4 w-4 rounded bg-blue-600"
                                        ></div>

                                        <div
                                            class="h-2 w-8 rounded-full bg-slate-200"
                                        ></div>
                                    </div>

                                    <div
                                        class="mt-4 h-6 w-16 rounded bg-slate-950"
                                    ></div>

                                    <div
                                        class="mt-3 space-y-2 rounded-xl border border-slate-200 p-2"
                                    >
                                        <div
                                            class="h-3 rounded-full bg-orange-400"
                                        ></div>

                                        <div
                                            class="h-3 rounded-full bg-blue-500"
                                        ></div>

                                        <div
                                            class="h-3 rounded-full bg-emerald-500"
                                        ></div>
                                    </div>

                                    <div
                                        class="mt-3 h-7 rounded-lg bg-blue-500"
                                    ></div>

                                    <div
                                        class="mt-2 h-7 rounded-lg border border-blue-400"
                                    ></div>
                                </div>
                            </div>

                            {{-- Phone 2 --}}
                            <div
                                class="relative z-10 h-[220px] w-[102px] overflow-hidden rounded-[1.65rem] border-[5px] border-slate-950 bg-white shadow-[0_25px_60px_rgba(15,23,42,0.35)] transition duration-500 group-hover:-translate-y-3 sm:h-[270px] sm:w-[126px] dark:border-slate-800"
                            >
                                <div
                                    class="absolute left-1/2 top-1.5 h-2 w-9 -translate-x-1/2 rounded-full bg-slate-950"
                                ></div>

                                <div class="px-2.5 pb-3 pt-7">
                                    <div
                                        class="flex items-center justify-between"
                                    >
                                        <div
                                            class="h-5 w-5 rounded-md bg-blue-600"
                                        ></div>

                                        <div
                                            class="h-4 w-4 rounded-full bg-slate-950"
                                        ></div>
                                    </div>

                                    <div
                                        class="mt-4 h-4 w-20 rounded bg-slate-950"
                                    ></div>

                                    <div
                                        class="mt-4 rounded-xl border border-slate-200 p-2"
                                    >
                                        <div
                                            class="h-7 rounded-lg border border-slate-200"
                                        ></div>

                                        <div
                                            class="mt-2 h-12 rounded-lg border border-slate-200"
                                        ></div>

                                        <div
                                            class="mt-2 grid grid-cols-2 gap-1.5"
                                        >
                                            <div
                                                class="h-9 rounded-lg bg-slate-100"
                                            ></div>

                                            <div
                                                class="h-9 rounded-lg bg-slate-100"
                                            ></div>
                                        </div>
                                    </div>

                                    <div
                                        class="mt-3 h-8 rounded-lg bg-blue-500"
                                    ></div>
                                </div>
                            </div>

                            {{-- Phone 3 --}}
                            <div
                                class="relative h-[190px] w-[88px] rotate-6 overflow-hidden rounded-[1.45rem] border-[5px] border-slate-950 bg-white shadow-[0_20px_45px_rgba(15,23,42,0.25)] transition duration-500 group-hover:-translate-y-2 group-hover:rotate-3 sm:h-[230px] sm:w-[108px] dark:border-slate-800"
                            >
                                <div
                                    class="absolute left-1/2 top-1.5 h-2 w-8 -translate-x-1/2 rounded-full bg-slate-950"
                                ></div>

                                <div class="px-2 pb-3 pt-6">
                                    <div
                                        class="h-4 w-16 rounded bg-slate-950"
                                    ></div>

                                    <div
                                        class="mt-4 grid grid-cols-3 gap-1"
                                    >
                                        <div
                                            class="h-8 rounded-lg bg-orange-100"
                                        ></div>

                                        <div
                                            class="h-8 rounded-lg bg-blue-100"
                                        ></div>

                                        <div
                                            class="h-8 rounded-lg bg-emerald-100"
                                        ></div>
                                    </div>

                                    <div class="mt-3 space-y-2">
                                        @for ($row = 0; $row < 4; $row++)
                                            <div
                                                class="flex items-center gap-2 rounded-lg border border-slate-200 p-1.5"
                                            >
                                                <div
                                                    class="h-6 w-6 shrink-0 rounded-md bg-blue-100"
                                                ></div>

                                                <div class="flex-1 space-y-1">
                                                    <div
                                                        class="h-1.5 w-full rounded-full bg-slate-300"
                                                    ></div>

                                                    <div
                                                        class="h-1.5 w-2/3 rounded-full bg-slate-200"
                                                    ></div>
                                                </div>
                                            </div>
                                        @endfor
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                {{-- Overlay --}}
                <div
                    class="pointer-events-none absolute inset-0 bg-gradient-to-t from-slate-950/75 via-transparent to-transparent"
                ></div>

                {{-- Category --}}
                <span
                    class="absolute left-5 top-5 z-20 rounded-full border border-white/20 bg-slate-950/70 px-4 py-2 text-xs font-black text-white backdrop-blur-xl"
                >
                    {{ $project['category'] }}
                </span>

                {{-- Number --}}
                <span
                    class="absolute right-5 top-5 z-20 rounded-full border border-white/20 bg-white/90 px-3 py-1.5 font-mono text-[11px] font-black text-slate-950 backdrop-blur-xl"
                >
                    {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                </span>

                {{-- Bottom preview information --}}
                <div
                    class="absolute inset-x-0 bottom-0 z-20 flex items-end justify-between gap-4 p-5"
                >
                    <div>
                        <p
                            class="font-mono text-[10px] font-black uppercase tracking-[0.2em] text-sky-300"
                        >
                            Selected Work
                        </p>

                        <p
                            class="mt-1 max-w-[280px] text-base font-black leading-tight text-white"
                        >
                            {{ $project['title'] }}
                        </p>
                    </div>

                    <span
                        class="rounded-full border border-white/20 bg-white/10 px-3 py-1.5 font-mono text-xs font-bold text-white backdrop-blur-md"
                    >
                        {{ $project['year'] }}
                    </span>
                </div>
            </div>

            {{-- ================================================== --}}
            {{-- PROJECT INFORMATION --}}
            {{-- ================================================== --}}

            <div
                class="relative flex min-h-[350px] flex-col justify-between p-6 sm:p-7 lg:p-8
                    {{ $index % 2 !== 0 ? 'lg:order-1' : '' }}"
            >
                <div>
                    {{-- Status --}}
                    <div class="flex flex-wrap items-center gap-3">
                        <span
                            class="inline-flex items-center gap-2 rounded-full bg-emerald-100 px-3 py-1.5 text-[11px] font-black text-emerald-700 dark:bg-emerald-400/10 dark:text-emerald-400"
                        >
                            <span
                                class="h-1.5 w-1.5 rounded-full bg-emerald-500"
                            ></span>

                            {{ $project['status'] }}
                        </span>

                        <span
                            class="rounded-full border border-slate-200 bg-white px-3 py-1.5 text-[11px] font-black text-slate-500 dark:border-white/10 dark:bg-white/5 dark:text-slate-400"
                        >
                            {{ $project['category'] }}
                        </span>
                    </div>

                    {{-- Title --}}
                    <h3
                        class="mt-4 max-w-xl text-2xl font-black leading-[1.08] tracking-[-0.04em] text-slate-950 transition group-hover:text-sky-600 sm:text-3xl dark:text-white dark:group-hover:text-sky-400"
                    >
                        {{ $project['title'] }}
                    </h3>

                    {{-- Description --}}
                    <p
                        class="mt-3 max-h-[72px] max-w-2xl overflow-hidden text-sm leading-6 text-slate-600 dark:text-slate-400"
                    >
                        {{ $project['description'] }}
                    </p>

                    {{-- Tags --}}
                    <div class="mt-4 flex flex-wrap gap-2">
                        @foreach ($project['tags'] as $tag)
                            <span
                                class="rounded-full border border-slate-200 bg-white px-3 py-1.5 text-xs font-bold text-slate-500 transition group-hover:border-sky-200 group-hover:text-sky-600 dark:border-white/10 dark:bg-white/5 dark:text-slate-400 dark:group-hover:border-sky-400/20 dark:group-hover:text-sky-300"
                            >
                                {{ $tag }}
                            </span>
                        @endforeach
                    </div>
                </div>

                {{-- Action --}}
                <div
                    class="mt-5 border-t border-slate-200 pt-4 dark:border-white/10"
                >
                    <a
                        href="{{ $project['url'] }}"
                        class="group/link flex items-center justify-between gap-5"
                    >
                        <div>
                            <p
                                class="text-[10px] font-black uppercase tracking-[0.18em] text-slate-400"
                            >
                                Explore Project
                            </p>

                            <p
                                class="mt-1 text-base font-black text-slate-950 dark:text-white"
                            >
                                {{ $project['action'] }}
                            </p>
                        </div>

                        <span
                            class="grid h-11 w-11 shrink-0 place-items-center rounded-full bg-slate-950 text-white transition duration-300 group-hover/link:rotate-45 group-hover/link:bg-sky-500 dark:bg-white dark:text-slate-950 dark:group-hover/link:bg-sky-300"
                        >
                            ↗
                        </span>
                    </a>
                </div>
            </div>
        </article>
    @endforeach
</div>
</section>
            {{-- ====================================================== --}}
{{-- INTERNSHIP EXPERIENCE --}}
{{-- ====================================================== --}}

@php
    $internshipTasks = [
        'Operational Support',
        'Data Entry',
        'Web Development',
        'Activity Documentation',
    ];

    $internshipTools = [
        'Laravel',
        'Tailwind CSS',
        'MySQL',
        'Excel',
        'Canva',
    ];
@endphp

<section
    id="experience"
    data-reveal
    class="premium-card rounded-[2rem] border border-slate-200 bg-white p-6 shadow-[0_18px_60px_rgba(15,23,42,0.06)] sm:p-8 dark:border-white/10 dark:bg-[#111724] dark:shadow-none"
>
    {{-- Section header --}}
    <div>
        <p
            class="font-mono text-xs font-black uppercase tracking-[0.28em] text-sky-600 dark:text-sky-400"
        >
            Experience
        </p>

        <h2
            class="mt-3 text-3xl font-black tracking-[-0.04em] text-slate-950 sm:text-4xl dark:text-white"
        >
            Internship experience.
        </h2>
    </div>

    {{-- Experience card --}}
    <article
        class="mt-7 grid overflow-hidden rounded-[1.5rem] border border-slate-200 bg-slate-50 md:grid-cols-[240px_1fr] dark:border-white/10 dark:bg-white/[0.025]"
    >
        {{-- Company --}}
        <div
            class="relative overflow-hidden bg-gradient-to-br from-slate-950 via-[#101b32] to-[#15345b] p-6 text-white"
        >
            <div
                class="absolute -bottom-16 -right-16 h-40 w-40 rounded-full bg-sky-500/25 blur-[65px]"
            ></div>

            <div class="relative">
                <div
                    class="grid h-12 w-12 place-items-center rounded-xl border border-white/15 bg-white/10 font-mono text-sm font-black text-sky-300"
                >
                    MTT
                </div>

                <p
                    class="mt-5 font-mono text-[10px] font-black uppercase tracking-[0.2em] text-sky-300"
                >
                    Industrial Internship
                </p>

                <h3
                    class="mt-2 text-xl font-black leading-tight"
                >
                    PT Multi Transfer Teknologi
                </h3>

                <div
                    class="mt-5 space-y-3 border-t border-white/10 pt-4 text-sm"
                >
                    <div>
                        <p class="text-xs text-slate-400">
                            Division
                        </p>

                        <p class="mt-1 font-bold">
                            Operational Inspection
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-400">
                            Period
                        </p>

                        <p class="mt-1 font-bold">
                            Jul 2025 — Mar 2026
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-400">
                            Location
                        </p>

                        <p class="mt-1 font-bold">
                            Batam, Indonesia
                        </p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Experience information --}}
        <div class="p-6 sm:p-7">
            <div
                class="flex flex-col justify-between gap-3 sm:flex-row sm:items-start"
            >
                <div>
                    <p
                        class="font-mono text-[10px] font-black uppercase tracking-[0.2em] text-sky-600 dark:text-sky-400"
                    >
                        Internship Role
                    </p>

                    <h3
                        class="mt-2 text-2xl font-black tracking-[-0.035em] text-slate-950 dark:text-white"
                    >
                        Operational Inspection Support Intern
                    </h3>
                </div>

                <span
                    class="w-fit rounded-full bg-emerald-100 px-3 py-1.5 text-xs font-black text-emerald-700 dark:bg-emerald-400/10 dark:text-emerald-400"
                >
                    8 Months
                </span>
            </div>

            <p
                class="mt-4 max-w-3xl text-sm leading-7 text-slate-600 dark:text-slate-400"
            >
                Supported operational inspection activities through
                data entry, document preparation, internal web
                development, and company activity documentation.
            </p>

            {{-- Main tasks --}}
            <div class="mt-5">
                <p
                    class="text-[10px] font-black uppercase tracking-[0.18em] text-slate-400"
                >
                    Main Responsibilities
                </p>

                <div class="mt-3 flex flex-wrap gap-2">
                    @foreach ($internshipTasks as $task)
                        <span
                            class="rounded-full border border-slate-200 bg-white px-3 py-1.5 text-xs font-bold text-slate-600 dark:border-white/10 dark:bg-white/5 dark:text-slate-300"
                        >
                            {{ $task }}
                        </span>
                    @endforeach
                </div>
            </div>

            {{-- Tools --}}
            <div
                class="mt-5 border-t border-slate-200 pt-4 dark:border-white/10"
            >
                <div
                    class="flex flex-wrap items-center gap-2"
                >
                    <span
                        class="mr-1 text-[10px] font-black uppercase tracking-[0.18em] text-slate-400"
                    >
                        Tools
                    </span>

                    @foreach ($internshipTools as $tool)
                        <span
                            class="text-xs font-bold text-sky-600 dark:text-sky-400"
                        >
                            {{ $tool }}

                            @if (!$loop->last)
                                <span class="ml-2 text-slate-300 dark:text-slate-600">
                                    •
                                </span>
                            @endif
                        </span>
                    @endforeach
                </div>
            </div>
        </div>
    </article>
</section>

{{-- ====================================================== --}}
{{-- ORGANIZATION DATA --}}
{{-- ====================================================== --}}

@php
    $organizations = [
        [
            'number' => '01',
            'name' => 'K-PIRA Election Commission',
            'division' => 'Commission II — Design & Documentation',
            'period' => 'November 2024 — November 2025',

            'description' =>
                'Ideated, designed, and edited social media content to increase audience engagement. One of the published contents reached more than 19K views on Instagram.',

            'cover' => asset(
                'images/kpira/pemira.jpg'
            ),

            'tags' => [
                'Content Design',
                'Documentation',
                'Social Media',
                '19K+ Views',
            ],

            'gallery' => [
                [
                    'image' => asset(
                        'images/kpira/pemira.jpg'
                    ),
                    'title' => 'PEMIRA 2025',
                    'description' =>
                        'PEMIRA is a campus general election held to elect student organization leaders, including the Student Executive Board and other representative bodies.',
                ],
                [
                    'image' => asset(
                        'images/kpira/konten.jpeg'
                    ),
                    'title' => 'Content Production Process',
                    'description' =>
                        'The content production process, including concept preparation, participant direction, documentation, and visual material creation for social media.',
                ],
                [
                    'image' => asset(
                        'images/kpira/pelantikan.jpeg'
                    ),
                    'title' => 'Grand Inauguration Ceremony',
                    'description' =>
                        'The Grand Inauguration Ceremony was held to officially inaugurate all student organizations and their executive boards. This activity marked the beginning of their leadership period and organizational responsibilities.',
                ],
            ],
        ],

        [
            'number' => '02',
            'name' => 'Polibatam Sports Committee',
            'division' =>
                'Cooperation Department — Public Relations Division',
            'period' => 'February 2024 — January 2025',

            'description' =>
                'Participated in preparing activity proposals and delivering sponsorship proposals to potential partners until successfully obtaining sponsorship support.',

            'cover' => asset(
                'images/kop/demis.jpg'
            ),

            'tags' => [
                'Public Relations',
                'Sponsorship',
                'Proposal Writing',
                'Teamwork',
            ],

            'gallery' => [
                [
                    'image' => asset(
                        'images/kop/demis.jpg'
                    ),
                    'title' => 'Demisioner',
                    'description' =>
                        'A farewell and appreciation moment marking the completion of the committee members’ term of service in the Polibatam Sports Committee.',
                ],
                [
                    'image' => asset(
                        'images/kop/panti.jpeg'
                    ),
                    'title' => 'Orphanage Social Visit',
                    'description' =>
                        'A social visit to an orphanage where committee members spent time playing with the children, building meaningful interactions, and providing a small donation as a form of care and support.',
                ],
                [
                    'image' => asset(
                        'images/kop/survey.jpeg'
                    ),
                    'title' => 'Ngenang Island Survey',
                    'description' =>
                        'Conducted a site survey on Ngenang Island to assess the location, activity needs, and overall preparation for the upcoming organizational competition.',
                ],
            ],
        ],
    ];
@endphp


{{-- ====================================================== --}}
{{-- ORGANIZATION SECTION --}}
{{-- ====================================================== --}}

<section
    id="organization"
    class="mt-24 w-full"
>
    <div class="w-full">
        <div
            class="w-full overflow-hidden rounded-[2rem] border border-slate-200 bg-white p-6 shadow-[0_22px_70px_rgba(15,23,42,0.08)] sm:p-8 lg:p-9 dark:border-white/10 dark:bg-[#0d1726]"
        >
            {{-- Heading --}}
            <div class="mb-8">
                <p
                    class="font-mono text-sm font-black uppercase tracking-[0.28em] text-sky-600 dark:text-sky-400"
                >
                    Organization
                </p>

                <h2
                    class="mt-3 text-3xl font-black tracking-[-0.045em] text-slate-950 sm:text-5xl dark:text-white"
                >
                    Organizational experience.
                </h2>

                <p
                    class="mt-4 max-w-3xl leading-7 text-slate-600 dark:text-slate-400"
                >
                    Selected organizational roles, responsibilities,
                    and activity documentation.
                </p>
            </div>

            {{-- Organization cards --}}
            <div class="space-y-5">
                @foreach ($organizations as $organizationIndex => $organization)
                    <article
                        class="group w-full overflow-hidden rounded-[1.45rem] border border-slate-200 bg-slate-50/60 shadow-[0_10px_30px_rgba(15,23,42,0.05)] dark:border-white/10 dark:bg-white/[0.035]"
                    >
                        <div
                            class="grid w-full lg:grid-cols-[320px_minmax(0,1fr)] xl:grid-cols-[340px_minmax(0,1fr)]"
                        >
                            {{-- Clickable cover --}}
                            <button
                                type="button"
                                data-organization-trigger
                                data-organization-index="{{ $organizationIndex }}"
                                aria-label="Open {{ $organization['name'] }} gallery"
                                class="relative min-h-[220px] w-full overflow-hidden text-left lg:min-h-[230px]"
                            >
                                <img
                                    src="{{ $organization['cover'] }}"
                                    alt="{{ $organization['name'] }}"
                                    loading="lazy"
                                    class="absolute inset-0 h-full w-full object-cover object-center transition duration-700 group-hover:scale-105"
                                >

                                <div
                                    class="absolute inset-0 bg-gradient-to-t from-slate-950/95 via-slate-950/10 to-transparent"
                                ></div>

                                <span
                                    class="absolute left-4 top-4 rounded-full border border-white/20 bg-slate-950/65 px-3 py-1.5 font-mono text-[10px] font-black text-white backdrop-blur-xl"
                                >
                                    {{ $organization['number'] }}
                                </span>

                                <span
                                    class="absolute right-4 top-4 grid h-9 w-9 place-items-center rounded-full bg-white text-sm font-black text-slate-950 opacity-0 shadow-xl transition duration-300 group-hover:-translate-y-1 group-hover:opacity-100"
                                >
                                    ↗
                                </span>

                                <div class="absolute inset-x-0 bottom-0 p-5">
                                    <p
                                        class="font-mono text-[9px] font-black uppercase tracking-[0.2em] text-sky-300"
                                    >
                                        Organization Gallery
                                    </p>

                                    <h3
                                        class="mt-1.5 text-xl font-black leading-tight text-white"
                                    >
                                        {{ $organization['name'] }}
                                    </h3>
                                </div>
                            </button>

                            {{-- Information --}}
                            <div
                                class="flex min-w-0 flex-col justify-between p-5 sm:p-6 lg:p-7"
                            >
                                <div>
                                    <div
                                        class="flex flex-col justify-between gap-3 sm:flex-row sm:items-start"
                                    >
                                        <div class="min-w-0">
                                            <p
                                                class="font-mono text-[9px] font-black uppercase tracking-[0.22em] text-sky-600 dark:text-sky-400"
                                            >
                                                {{ $organization['division'] }}
                                            </p>

                                            <h3
                                                class="mt-2 text-xl font-black text-slate-950 sm:text-2xl dark:text-white"
                                            >
                                                {{ $organization['name'] }}
                                            </h3>
                                        </div>

                                        <span
                                            class="w-fit shrink-0 rounded-full border border-slate-200 bg-white px-3 py-1.5 text-[11px] font-black text-slate-500 dark:border-white/10 dark:bg-white/5 dark:text-slate-300"
                                        >
                                            {{ $organization['period'] }}
                                        </span>
                                    </div>

                                    <p
                                        class="mt-4 text-sm leading-7 text-slate-600 dark:text-slate-400"
                                    >
                                        {{ $organization['description'] }}
                                    </p>
                                </div>

                                <div
                                    class="mt-5 flex flex-wrap gap-2 border-t border-slate-200 pt-4 dark:border-white/10"
                                >
                                    @foreach ($organization['tags'] as $tag)
                                        <span
                                            class="rounded-full border border-slate-200 bg-white px-3 py-1.5 text-[11px] font-bold text-slate-500 dark:border-white/10 dark:bg-white/[0.04] dark:text-slate-300"
                                        >
                                            {{ $tag }}
                                        </span>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- ====================================================== --}}
{{-- COMPACT LANDSCAPE MODAL --}}
{{-- Letakkan sebelum </body> --}}
{{-- ====================================================== --}}

<div
    id="organization-gallery-modal"
    class="fixed inset-0 z-[9999] hidden items-center justify-center bg-slate-950/90 p-4 backdrop-blur-lg"
    aria-hidden="true"
    role="dialog"
    aria-modal="true"
    aria-labelledby="organization-gallery-title"
>
    {{-- Modal box --}}
    <div
        id="organization-gallery-box"
        class="relative grid w-full max-w-4xl overflow-hidden rounded-[1.5rem] border border-white/10 bg-[#0c1220] shadow-[0_30px_100px_rgba(0,0,0,0.65)] lg:grid-cols-[1.35fr_0.65fr]"
    >
        {{-- Image side --}}
        <div
            id="organization-image-area"
            class="relative flex aspect-video min-h-[300px] items-center justify-center overflow-hidden bg-black/40 lg:aspect-auto lg:min-h-[480px]"
        >
            <img
                id="organization-gallery-image"
                src=""
                alt=""
                class="h-full w-full object-contain"
            >

            <div
                class="pointer-events-none absolute inset-0 bg-gradient-to-t from-slate-950/45 via-transparent to-transparent"
            ></div>

            {{-- Image number --}}
            <span
                id="organization-gallery-counter"
                class="absolute bottom-4 left-4 rounded-full border border-white/15 bg-slate-950/65 px-3 py-1.5 font-mono text-[10px] font-black text-white backdrop-blur-xl"
            ></span>

            {{-- Previous --}}
            <button
                id="organization-gallery-prev"
                type="button"
                aria-label="Previous image"
                class="absolute left-4 top-1/2 z-20 grid h-10 w-10 -translate-y-1/2 place-items-center rounded-full border border-white/20 bg-slate-950/55 text-lg font-black text-white backdrop-blur-xl transition hover:bg-white hover:text-slate-950"
            >
                ←
            </button>

            {{-- Next --}}
            <button
                id="organization-gallery-next"
                type="button"
                aria-label="Next image"
                class="absolute right-4 top-1/2 z-20 grid h-10 w-10 -translate-y-1/2 place-items-center rounded-full border border-white/20 bg-slate-950/55 text-lg font-black text-white backdrop-blur-xl transition hover:bg-white hover:text-slate-950"
            >
                →
            </button>
        </div>

        {{-- Description side --}}
        <aside
            class="relative flex max-h-[480px] flex-col justify-between overflow-y-auto border-t border-white/10 p-6 lg:border-l lg:border-t-0"
        >
            {{-- Close --}}
            <button
                id="organization-gallery-close"
                type="button"
                aria-label="Close gallery"
                class="absolute right-4 top-4 grid h-9 w-9 place-items-center rounded-full border border-white/15 bg-white/10 text-sm font-black text-white transition hover:rotate-90 hover:bg-white hover:text-slate-950"
            >
                ✕
            </button>

            <div class="pr-8">
                <p
                    id="organization-gallery-organization"
                    class="font-mono text-[9px] font-black uppercase tracking-[0.23em] text-sky-400"
                ></p>

                <h2
                    id="organization-gallery-title"
                    class="mt-3 text-2xl font-black tracking-[-0.04em] text-white"
                ></h2>

                <p
                    id="organization-gallery-description"
                    class="mt-4 text-sm leading-7 text-slate-300"
                ></p>
            </div>

            <div
                class="mt-8 border-t border-white/10 pt-5"
            >
                <button
                    id="organization-gallery-back"
                    type="button"
                    class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-4 py-2 text-xs font-black text-white transition hover:bg-white hover:text-slate-950"
                >
                    <span>←</span>
                    Back to Organization
                </button>

                <p
                    class="mt-4 text-xs leading-5 text-slate-500"
                >
                    Use the arrows or swipe the image to view
                    the next documentation.
                </p>
            </div>
        </aside>
    </div>
</div>


{{-- ====================================================== --}}
{{-- MODAL JAVASCRIPT --}}
{{-- Letakkan sebelum </body> --}}
{{-- ====================================================== --}}

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const organizations = @json($organizations);

        const modal = document.getElementById(
            'organization-gallery-modal'
        );

        const modalBox = document.getElementById(
            'organization-gallery-box'
        );

        const imageArea = document.getElementById(
            'organization-image-area'
        );

        const galleryImage = document.getElementById(
            'organization-gallery-image'
        );

        const galleryTitle = document.getElementById(
            'organization-gallery-title'
        );

        const galleryDescription = document.getElementById(
            'organization-gallery-description'
        );

        const galleryOrganization = document.getElementById(
            'organization-gallery-organization'
        );

        const galleryCounter = document.getElementById(
            'organization-gallery-counter'
        );

        const backButton = document.getElementById(
            'organization-gallery-back'
        );

        const closeButton = document.getElementById(
            'organization-gallery-close'
        );

        const previousButton = document.getElementById(
            'organization-gallery-prev'
        );

        const nextButton = document.getElementById(
            'organization-gallery-next'
        );

        const triggers = document.querySelectorAll(
            '[data-organization-trigger]'
        );

        let activeOrganizationIndex = 0;
        let activeImageIndex = 0;

        let touchStartX = 0;
        let touchEndX = 0;

        const getActiveOrganization = () => {
            return organizations[activeOrganizationIndex] ?? null;
        };

        const updateGallery = () => {
            const organization = getActiveOrganization();

            if (
                !organization ||
                !Array.isArray(organization.gallery) ||
                organization.gallery.length === 0
            ) {
                return;
            }

            const galleryItem =
                organization.gallery[activeImageIndex];

            if (!galleryItem) {
                return;
            }

            galleryImage.src = galleryItem.image;
            galleryImage.alt = galleryItem.title;

            galleryTitle.textContent =
                galleryItem.title;

            galleryDescription.textContent =
                galleryItem.description;

            galleryOrganization.textContent =
                organization.name;

            galleryCounter.textContent =
                `${String(activeImageIndex + 1).padStart(2, '0')} / ` +
                `${String(organization.gallery.length).padStart(2, '0')}`;
        };

        const openGallery = (organizationIndex) => {
            const organization =
                organizations[organizationIndex];

            if (!organization?.gallery?.length) {
                return;
            }

            activeOrganizationIndex =
                organizationIndex;

            activeImageIndex = 0;

            updateGallery();

            modal.classList.remove('hidden');
            modal.classList.add('flex');

            modal.setAttribute(
                'aria-hidden',
                'false'
            );

            document.body.style.overflow = 'hidden';
        };

        const closeGallery = () => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');

            modal.setAttribute(
                'aria-hidden',
                'true'
            );

            galleryImage.src = '';
            document.body.style.overflow = '';
        };

        const showPreviousImage = () => {
            const organization =
                getActiveOrganization();

            if (!organization?.gallery?.length) {
                return;
            }

            activeImageIndex =
                activeImageIndex === 0
                    ? organization.gallery.length - 1
                    : activeImageIndex - 1;

            updateGallery();
        };

        const showNextImage = () => {
            const organization =
                getActiveOrganization();

            if (!organization?.gallery?.length) {
                return;
            }

            activeImageIndex =
                activeImageIndex ===
                organization.gallery.length - 1
                    ? 0
                    : activeImageIndex + 1;

            updateGallery();
        };

        triggers.forEach((trigger) => {
            trigger.addEventListener('click', () => {
                const index = Number(
                    trigger.dataset.organizationIndex
                );

                openGallery(index);
            });
        });

        backButton?.addEventListener(
            'click',
            closeGallery
        );

        closeButton?.addEventListener(
            'click',
            closeGallery
        );

        previousButton?.addEventListener(
            'click',
            showPreviousImage
        );

        nextButton?.addEventListener(
            'click',
            showNextImage
        );

        modal?.addEventListener('click', (event) => {
            if (
                event.target === modal &&
                event.target !== modalBox
            ) {
                closeGallery();
            }
        });

        document.addEventListener('keydown', (event) => {
            if (!modal?.classList.contains('flex')) {
                return;
            }

            if (event.key === 'Escape') {
                closeGallery();
            }

            if (event.key === 'ArrowLeft') {
                showPreviousImage();
            }

            if (event.key === 'ArrowRight') {
                showNextImage();
            }
        });

        imageArea?.addEventListener(
            'touchstart',
            (event) => {
                touchStartX =
                    event.changedTouches[0].screenX;
            },
            {
                passive: true
            }
        );

        imageArea?.addEventListener(
            'touchend',
            (event) => {
                touchEndX =
                    event.changedTouches[0].screenX;

                const distance =
                    touchEndX - touchStartX;

                if (Math.abs(distance) < 50) {
                    return;
                }

                if (distance < 0) {
                    showNextImage();
                } else {
                    showPreviousImage();
                }
            },
            {
                passive: true
            }
        );
    });
</script>

{{-- ====================================================== --}}
{{-- CERTIFICATE DATA --}}
{{-- ====================================================== --}}

@php
    $certificates = [   
        [
    'number' => '01',
    'type' => 'Professional Certification',
    'issuer' => 'Logical Operations × CertNexus',
    'title' => 'Fullstack Developer Associate',
    'period' => 'Jul 2026',

    'description' =>
        'Earned an international professional certification validating competencies in fullstack web development, including frontend and backend development, database management, modern frameworks, and software development best practices.',

    'credential' => '190764019',

    'tags' => [
        'Frontend Development',
        'Backend Development',
        'Database Management',
        'Modern Frameworks',
    ],

    'links' => [
        [
            'label' => 'View Certificate',
            'url' => asset('images/sertifikat/fullstack.pdf'),
        ],
    ],
],
        [
            'number' => '02',
            'type' => 'Certificate & Transcript',
            'issuer' => 'Infinite Learning',
            'title' => 'MSIB Batch 7 — Web Development',
            'period' => 'Sep — Dec 2024',

            'description' =>
                'Completed the Independent Study Program focusing on web development, UI/UX design, product research, and project management.',

            'credential' => '4498/IL-SIB/XII/2024',

            'tags' => [
                'Web Development',
                'UI/UX',
                'Product Research',
                'Project Management',
            ],

            'links' => [
                [
                    'label' => 'View Certificate',
                    'url' => asset(
                        'images/sertifikat/msib-transkip.pdf'
                    ),
                ],
                
            ],
        ],

        [
            'number' => '03',
            'type' => 'Participation Certificate',
            'issuer' =>
                'Kampus Merdeka · PT Kinema Systrans Multimedia',

            'title' =>
                'Studi Independen Bersertifikat Batch 7',

            'period' => '2024',

            'description' =>
                'Official participation certificate for completing the MSIB Batch 7 Independent Study Program.',

            'credential' => null,

            'tags' => [
                'MSIB Batch 7',
                'Kampus Merdeka',
                'Independent Study',
            ],

            'links' => [
                [
                    'label' => 'View Certificate',
                    'url' => asset(
                        'images/sertifikat/msib-partisipan.pdf'
                    ),
                ],
            ],
        ],
    ];
@endphp


{{-- ====================================================== --}}
{{-- CERTIFICATE SECTION --}}
{{-- ====================================================== --}}

<section
    id="certificates"
    class="mt-24 w-full"
>
    <div
        class="w-full overflow-hidden rounded-[2rem] border border-slate-200 bg-white p-6 shadow-[0_22px_70px_rgba(15,23,42,0.08)] sm:p-8 lg:p-9 dark:border-white/10 dark:bg-[#0d1726]"
    >
        {{-- Heading --}}
        <div class="mb-8">
            <p
                class="font-mono text-sm font-black uppercase tracking-[0.28em] text-sky-600 dark:text-sky-400"
            >
                Certificates
            </p>

            <h2
                class="mt-3 text-3xl font-black tracking-[-0.045em] text-slate-950 sm:text-5xl dark:text-white"
            >
                Certifications and achievements.
            </h2>

            <p
                class="mt-4 max-w-3xl leading-7 text-slate-600 dark:text-slate-400"
            >
                Selected certificates from learning programs,
                professional development, and academic activities.
            </p>
        </div>

       {{-- Certificate cards --}}
<div class="grid gap-6 lg:grid-cols-3">
    @foreach ($certificates as $certificate)
        <article
            class="group rounded-[1.5rem] border border-slate-200 bg-slate-50/60 p-5 transition duration-300 hover:-translate-y-1 hover:border-sky-300 hover:shadow-[0_18px_45px_rgba(15,23,42,0.09)] dark:border-white/10 dark:bg-white/[0.035] dark:hover:border-sky-400/30"
        >
            {{-- Header --}}
            <div class="flex items-start justify-between">
                <span
                    class="rounded-full bg-slate-700 px-3 py-1.5 font-mono text-[10px] font-black text-white"
                >
                    {{ $certificate['number'] }}
                </span>

                <span
                    class="rounded-full border border-slate-200 bg-white px-3 py-1 text-[10px] font-black text-slate-600 dark:border-white/10 dark:bg-white/5 dark:text-slate-300"
                >
                    {{ $certificate['type'] }}
                </span>
            </div>

            {{-- Icon --}}
            <div
                class="mt-5 flex h-12 w-12 items-center justify-center rounded-xl bg-white text-xs font-black text-sky-600 shadow-md dark:bg-white/10 dark:text-sky-300"
            >
                PDF
            </div>

            {{-- Issuer --}}
            <p
                class="mt-5 font-mono text-[9px] font-black uppercase tracking-[0.22em] text-sky-600 dark:text-sky-400"
            >
                {{ $certificate['issuer'] }}
            </p>

            {{-- Title --}}
            <h3
                class="mt-2 text-lg font-black leading-snug text-slate-950 dark:text-white"
            >
                {{ $certificate['title'] }}
            </h3>

            {{-- Period --}}
            <span
                class="mt-3 inline-flex rounded-full border border-slate-200 bg-white px-3 py-1 text-[10px] font-black text-slate-500 dark:border-white/10 dark:bg-white/5 dark:text-slate-300"
            >
                {{ $certificate['period'] }}
            </span>

            {{-- Description --}}
            <p
                class="mt-4 text-[13px] leading-6 text-slate-600 dark:text-slate-400 line-clamp-4"
            >
                {{ $certificate['description'] }}
            </p>

            @if ($certificate['credential'])
                <p
                    class="mt-3 font-mono text-[10px] font-semibold text-slate-400"
                >
                    Credential:
                    {{ $certificate['credential'] }}
                </p>
            @endif

            {{-- Tags --}}
            <div class="mt-5 flex flex-wrap gap-2">
                @foreach ($certificate['tags'] as $tag)
                    <span
                        class="rounded-full border border-slate-200 bg-white px-3 py-1 text-[10px] font-semibold text-slate-500 dark:border-white/10 dark:bg-white/[0.04] dark:text-slate-300"
                    >
                        {{ $tag }}
                    </span>
                @endforeach
            </div>

            {{-- Button --}}
            <div
                class="mt-5 border-t border-slate-200 pt-4 dark:border-white/10"
            >
                @foreach ($certificate['links'] as $link)
                    <a
                        href="{{ $link['url'] }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex items-center gap-2 rounded-full bg-slate-950 px-4 py-2.5 text-sm font-black text-white transition hover:bg-sky-600 dark:bg-white dark:text-slate-950 dark:hover:bg-sky-300"
                    >
                        {{ $link['label'] }}
                        <span>↗</span>
                    </a>
                @endforeach
            </div>
        </article>
    @endforeach
</div>
    </div>
</section>
            {{-- Contact --}}
            <section
                id="contact"
                data-reveal
                class="premium-card relative overflow-hidden rounded-[2rem] border border-slate-800 bg-slate-950 p-8 shadow-2xl sm:p-12 dark:border-white/10"
            >
                <div
                    class="pointer-events-none absolute -right-24 -top-24 h-80 w-80 rounded-full bg-sky-500/20 blur-[100px]"
                ></div>

                <div
                    class="pointer-events-none absolute -bottom-32 left-1/4 h-80 w-80 rounded-full bg-indigo-600/20 blur-[110px]"
                ></div>

                <div class="relative">
                    <p
                        class="font-mono text-sm font-bold uppercase tracking-[0.3em] text-sky-400"
                    >
                        Contact
                    </p>

                    <h2
                        class="mt-5 max-w-4xl text-4xl font-black leading-tight tracking-tight text-white sm:text-5xl"
                    >
                        Let's create something useful
                        together.
                    </h2>

                    <p
                        class="mt-6 max-w-2xl text-lg leading-8 text-slate-400"
                    >
                        Feel free to contact me for project
                        opportunities, collaboration, or
                        discussions about web development.
                    </p>

                    <div
                        class="mt-9 flex flex-wrap gap-4"
                    >
                        <a
                            href="mailto:dillanrfdlah@gmail.com"
                            class="rounded-full bg-sky-400 px-7 py-3.5 font-black text-slate-950 transition hover:-translate-y-1 hover:bg-sky-300"
                        >
                            Send an Email
                        </a>

                        <a
                            href="https://github.com/Ainayanfdd"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="rounded-full border border-white/15 bg-white/5 px-7 py-3.5 font-black text-white transition hover:-translate-y-1 hover:border-sky-400 hover:text-sky-300"
                        >
                            Visit GitHub
                        </a>
                    </div>
                </div>
            </section>
        </div>
    </div>

    {{-- Footer --}}
    <footer
        class="relative z-40 border-t border-slate-200 bg-white px-6 py-8 transition-colors dark:border-white/10 dark:bg-[#0b0f19]"
    >
        <div
            class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-4 text-center text-sm text-slate-500 sm:flex-row sm:text-left"
        >
            <p>
                ©
                <span data-current-year>
                    {{ date('Y') }}
                </span>

                Ainaya Nurfaddilah.
            </p>

            <p>
                Built with Laravel, Tailwind CSS,
                React Three Fiber, and Rapier Physics.
            </p>
        </div>
    </footer>

    {{-- Scroll to top --}}
    <button
        id="scroll-top-button"
        type="button"
        aria-label="Kembali ke atas"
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
</body>
</html>