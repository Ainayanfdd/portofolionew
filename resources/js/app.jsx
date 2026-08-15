import './bootstrap';

import React from 'react';
import { createRoot } from 'react-dom/client';

import Lanyard3D from './components/Lanyard3D';

/*
|--------------------------------------------------------------------------
| React 3D Lanyard
|--------------------------------------------------------------------------
*/

const lanyardContainer =
    document.getElementById(
        'lanyard-3d-root'
    );

if (lanyardContainer) {
    createRoot(
        lanyardContainer
    ).render(
        <Lanyard3D />
    );
}

/*
|--------------------------------------------------------------------------
| Portfolio Initializer
|--------------------------------------------------------------------------
*/

const initializePortfolio = () => {
    const html =
        document.documentElement;

    /*
    |--------------------------------------------------------------------------
    | Dark Mode
    |--------------------------------------------------------------------------
    */

    const themeButtons =
        document.querySelectorAll(
            '[data-theme-toggle]'
        );

    const updateThemeButtons = () => {
        const isDark =
            html.classList.contains(
                'dark'
            );

        themeButtons.forEach(
            (button) => {
                button.setAttribute(
                    'aria-pressed',
                    String(isDark)
                );

                button.setAttribute(
                    'aria-label',
                    isDark
                        ? 'Aktifkan light mode'
                        : 'Aktifkan dark mode'
                );

                button.setAttribute(
                    'title',
                    isDark
                        ? 'Aktifkan light mode'
                        : 'Aktifkan dark mode'
                );
            }
        );
    };

    const setTheme = (theme) => {
        const isDark =
            theme === 'dark';

        html.classList.toggle(
            'dark',
            isDark
        );

        html.style.colorScheme =
            isDark
                ? 'dark'
                : 'light';

        try {
            localStorage.setItem(
                'portfolio-theme',
                theme
            );
        } catch {
            // Website tetap berjalan
            // tanpa localStorage.
        }

        updateThemeButtons();
    };

    themeButtons.forEach(
        (button) => {
            button.addEventListener(
                'click',
                () => {
                    const nextTheme =
                        html.classList.contains(
                            'dark'
                        )
                            ? 'light'
                            : 'dark';

                    setTheme(nextTheme);
                }
            );
        }
    );

    updateThemeButtons();

    /*
    |--------------------------------------------------------------------------
    | Mobile Menu
    |--------------------------------------------------------------------------
    */

    const menuButton =
        document.getElementById(
            'mobile-menu-button'
        );

    const mobileMenu =
        document.getElementById(
            'mobile-menu'
        );

    if (
        menuButton &&
        mobileMenu
    ) {
        const closeMobileMenu =
            () => {
                mobileMenu.classList.add(
                    'hidden'
                );

                menuButton.setAttribute(
                    'aria-expanded',
                    'false'
                );
            };

        menuButton.addEventListener(
            'click',
            () => {
                const isHidden =
                    mobileMenu.classList.toggle(
                        'hidden'
                    );

                menuButton.setAttribute(
                    'aria-expanded',
                    String(!isHidden)
                );
            }
        );

        mobileMenu
            .querySelectorAll(
                '[data-mobile-link]'
            )
            .forEach((link) => {
                link.addEventListener(
                    'click',
                    closeMobileMenu
                );
            });
    }

    /*
    |--------------------------------------------------------------------------
    | About Normal / Dev View
    |--------------------------------------------------------------------------
    */

    const aboutToggle =
        document.getElementById(
            'about-view-toggle'
        );

    const aboutNormalView =
        document.getElementById(
            'about-normal-view'
        );

    const aboutDevView =
        document.getElementById(
            'about-dev-view'
        );

    const aboutViewLabel =
        document.getElementById(
            'about-view-label'
        );

    if (
        aboutToggle &&
        aboutNormalView &&
        aboutDevView &&
        aboutViewLabel
    ) {
        let isDevView = false;

        const updateAboutView =
            () => {
                /*
                 * Hanya satu tampilan
                 * yang boleh terlihat.
                 */
                aboutNormalView.hidden =
                    isDevView;

                aboutDevView.hidden =
                    !isDevView;

                aboutToggle.setAttribute(
                    'aria-pressed',
                    String(isDevView)
                );

                aboutToggle.setAttribute(
                    'aria-label',
                    isDevView
                        ? 'Aktifkan Normal View'
                        : 'Aktifkan Dev View'
                );

                aboutViewLabel.textContent =
                    isDevView
                        ? 'Normal view'
                        : 'Dev view';
            };

        aboutToggle.addEventListener(
            'click',
            () => {
                isDevView =
                    !isDevView;

                updateAboutView();
            }
        );

        updateAboutView();
    }

    /*
    |--------------------------------------------------------------------------
    | Typing Animation
    |--------------------------------------------------------------------------
    */

    const typingElement =
        document.querySelector(
            '[data-typing]'
        );

    if (typingElement) {
        let words = [];

        try {
            words = JSON.parse(
                typingElement.dataset
                    .words ?? '[]'
            );
        } catch {
            words = [];
        }

        const reduceMotion =
            window.matchMedia(
                '(prefers-reduced-motion: reduce)'
            ).matches;

        if (
            words.length > 0 &&
            reduceMotion
        ) {
            typingElement.textContent =
                words[0];
        }

        if (
            words.length > 0 &&
            !reduceMotion
        ) {
            let wordIndex = 0;
            let characterIndex = 0;
            let deleting = false;

            const type = () => {
                const currentWord =
                    words[wordIndex];

                if (deleting) {
                    characterIndex -= 1;
                } else {
                    characterIndex += 1;
                }

                typingElement.textContent =
                    currentWord.slice(
                        0,
                        characterIndex
                    );

                let delay =
                    deleting
                        ? 45
                        : 85;

                if (
                    !deleting &&
                    characterIndex ===
                        currentWord.length
                ) {
                    deleting = true;
                    delay = 1500;
                } else if (
                    deleting &&
                    characterIndex === 0
                ) {
                    deleting = false;

                    wordIndex =
                        (wordIndex + 1) %
                        words.length;

                    delay = 350;
                }

                window.setTimeout(
                    type,
                    delay
                );
            };

            type();
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Reveal on Scroll
    |--------------------------------------------------------------------------
    */

    const revealElements =
        document.querySelectorAll(
            '[data-reveal]'
        );

    const reduceMotion =
        window.matchMedia(
            '(prefers-reduced-motion: reduce)'
        ).matches;

    if (reduceMotion) {
        revealElements.forEach(
            (element) => {
                element.classList.add(
                    'is-visible'
                );
            }
        );
    } else {
        const revealObserver =
            new IntersectionObserver(
                (
                    entries,
                    observer
                ) => {
                    entries.forEach(
                        (entry) => {
                            if (
                                !entry.isIntersecting
                            ) {
                                return;
                            }

                            entry.target
                                .classList.add(
                                    'is-visible'
                                );

                            observer.unobserve(
                                entry.target
                            );
                        }
                    );
                },
                {
                    threshold: 0.12,
                    rootMargin:
                        '0px 0px -60px 0px',
                }
            );

        revealElements.forEach(
            (element) => {
                revealObserver.observe(
                    element
                );
            }
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Active Navigation
    |--------------------------------------------------------------------------
    */

    const sections =
        document.querySelectorAll(
            'main[id], section[id]'
        );

    const navigationLinks =
        document.querySelectorAll(
            '[data-nav-link]'
        );

    if (
        sections.length > 0 &&
        navigationLinks.length > 0
    ) {
        const sectionObserver =
            new IntersectionObserver(
                (entries) => {
                    entries.forEach(
                        (entry) => {
                            if (
                                !entry.isIntersecting
                            ) {
                                return;
                            }

                            navigationLinks.forEach(
                                (link) => {
                                    const target =
                                        link.getAttribute(
                                            'href'
                                        );

                                    const isActive =
                                        target ===
                                        `#${entry.target.id}`;

                                    link.classList.toggle(
                                        'nav-link-active',
                                        isActive
                                    );
                                }
                            );
                        }
                    );
                },
                {
                    rootMargin:
                        '-35% 0px -55% 0px',
                }
            );

        sections.forEach(
            (section) => {
                sectionObserver.observe(
                    section
                );
            }
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Scroll Progress
    |--------------------------------------------------------------------------
    */

    const progressBar =
        document.getElementById(
            'scroll-progress-bar'
        );

    const updateScrollProgress =
        () => {
            if (!progressBar) {
                return;
            }

            const scrollableHeight =
                document.documentElement
                    .scrollHeight -
                window.innerHeight;

            const progress =
                scrollableHeight > 0
                    ? (
                          window.scrollY /
                          scrollableHeight
                      ) * 100
                    : 0;

            progressBar.style.width =
                `${Math.min(
                    progress,
                    100
                )}%`;
        };

    /*
    |--------------------------------------------------------------------------
    | Scroll to Top
    |--------------------------------------------------------------------------
    */

    const scrollTopButton =
        document.getElementById(
            'scroll-top-button'
        );

    const updateScrollTopButton =
        () => {
            if (!scrollTopButton) {
                return;
            }

            scrollTopButton.classList
                .toggle(
                    'scroll-top-visible',
                    window.scrollY > 650
                );
        };

    scrollTopButton
        ?.addEventListener(
            'click',
            () => {
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth',
                });
            }
        );

    window.addEventListener(
        'scroll',
        () => {
            updateScrollProgress();
            updateScrollTopButton();
        },
        {
            passive: true,
        }
    );

    updateScrollProgress();
    updateScrollTopButton();

    /*
    |--------------------------------------------------------------------------
    | Current Year
    |--------------------------------------------------------------------------
    */

    document
        .querySelectorAll(
            '[data-current-year]'
        )
        .forEach((element) => {
            element.textContent =
                new Date()
                    .getFullYear();
        });
};

/*
|--------------------------------------------------------------------------
| Run Initializer
|--------------------------------------------------------------------------
*/

if (
    document.readyState ===
    'loading'
) {
    document.addEventListener(
        'DOMContentLoaded',
        initializePortfolio,
        {
            once: true,
        }
    );
} else {
    initializePortfolio();
}
/*
|--------------------------------------------------------------------------
| Project Detail Modal
|--------------------------------------------------------------------------
*/

const initializeProjectModal = () => {
    const dataElement =
        document.getElementById(
            'portfolio-project-data'
        );

    const modal =
        document.getElementById(
            'project-detail-modal'
        );

    const closeButton =
        document.getElementById(
            'project-modal-close'
        );

    if (
        !dataElement ||
        !modal ||
        !closeButton
    ) {
        return;
    }

    let projects = [];

    try {
        projects = JSON.parse(
            dataElement.textContent
        );
    } catch (error) {
        console.error(
            'Data project tidak dapat dibaca.',
            error
        );

        return;
    }

    const elements = {
        headerTitle:
            document.getElementById(
                'project-modal-header-title'
            ),

        category:
            document.getElementById(
                'project-modal-category'
            ),

        title:
            document.getElementById(
                'project-modal-title'
            ),

        summary:
            document.getElementById(
                'project-modal-summary'
            ),

        mainImage:
            document.getElementById(
                'project-modal-main-image'
            ),

        stack:
            document.getElementById(
                'project-modal-stack'
            ),

        features:
            document.getElementById(
                'project-modal-features'
            ),

        gallery:
            document.getElementById(
                'project-modal-gallery'
            ),

        github:
            document.getElementById(
                'project-modal-github'
            ),

        figma:
            document.getElementById(
                'project-modal-figma'
            ),
    };

    const placeholderImage =
        `data:image/svg+xml;charset=UTF-8,` +
        encodeURIComponent(`
            <svg
                xmlns="http://www.w3.org/2000/svg"
                width="1200"
                height="700"
                viewBox="0 0 1200 700"
            >
                <defs>
                    <linearGradient
                        id="background"
                        x1="0"
                        y1="0"
                        x2="1"
                        y2="1"
                    >
                        <stop
                            offset="0%"
                            stop-color="#e0f2fe"
                        />

                        <stop
                            offset="100%"
                            stop-color="#c7d2fe"
                        />
                    </linearGradient>
                </defs>

                <rect
                    width="1200"
                    height="700"
                    fill="url(#background)"
                />

                <text
                    x="600"
                    y="330"
                    text-anchor="middle"
                    font-family="Arial"
                    font-size="54"
                    font-weight="700"
                    fill="#0f172a"
                >
                    PROJECT PREVIEW
                </text>

                <text
                    x="600"
                    y="390"
                    text-anchor="middle"
                    font-family="Arial"
                    font-size="24"
                    fill="#64748b"
                >
                    Tambahkan screenshot project di folder public/images/projects
                </text>
            </svg>
        `);

    const setImage = (
        imageElement,
        source,
        alt
    ) => {
        imageElement.onerror = () => {
            imageElement.onerror = null;
            imageElement.src =
                placeholderImage;
        };

        imageElement.src =
            source || placeholderImage;

        imageElement.alt = alt;
    };

    const setProjectLink = (
        linkElement,
        url
    ) => {
        if (url) {
            linkElement.href = url;

            linkElement.classList.remove(
                'hidden'
            );
        } else {
            linkElement.href = '#';

            linkElement.classList.add(
                'hidden'
            );
        }
    };

    const renderProject = (project) => {
        elements.headerTitle.textContent =
            project.title;

        elements.category.textContent =
            project.category;

        elements.title.textContent =
            project.title;

        elements.summary.textContent =
            project.summary;

        setImage(
            elements.mainImage,
            project.cover,
            project.title
        );

        setProjectLink(
            elements.github,
            project.github
        );

        setProjectLink(
            elements.figma,
            project.figma
        );

        /*
         * Technology stack
         */
        elements.stack.innerHTML = '';

        project.stack.forEach(
            (technology) => {
                const badge =
                    document.createElement(
                        'span'
                    );

                badge.className =
                    'rounded-full border border-sky-200 bg-sky-50 px-4 py-2 text-sm font-black text-sky-700 dark:border-sky-400/15 dark:bg-sky-400/[0.07] dark:text-sky-300';

                badge.textContent =
                    technology;

                elements.stack.appendChild(
                    badge
                );
            }
        );

        /*
         * Main features
         */
        elements.features.innerHTML = '';

        project.features.forEach(
            (feature, index) => {
                const featureCard =
                    document.createElement(
                        'article'
                    );

                featureCard.className =
                    'flex gap-4 rounded-2xl border border-slate-200 bg-slate-50 p-5 dark:border-white/10 dark:bg-white/[0.025]';

                const number =
                    document.createElement(
                        'span'
                    );

                number.className =
                    'grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-sky-100 font-mono text-sm font-black text-sky-600 dark:bg-sky-400/10 dark:text-sky-300';

                number.textContent =
                    String(index + 1).padStart(
                        2,
                        '0'
                    );

                const description =
                    document.createElement(
                        'p'
                    );

                description.className =
                    'pt-1 leading-7 text-slate-600 dark:text-slate-400';

                description.textContent =
                    feature;

                featureCard.append(
                    number,
                    description
                );

                elements.features.appendChild(
                    featureCard
                );
            }
        );

        /*
         * Gallery
         */
        elements.gallery.innerHTML = '';

        const galleryImages =
            Array.isArray(project.gallery)
                ? project.gallery
                : [];

        galleryImages.forEach(
            (imageSource, index) => {
                const button =
                    document.createElement(
                        'button'
                    );

                button.type = 'button';

                button.className =
                    'group relative aspect-[4/3] overflow-hidden rounded-2xl border border-slate-200 bg-slate-100 transition hover:-translate-y-1 hover:border-sky-400 hover:shadow-xl dark:border-white/10 dark:bg-white/5';

                const image =
                    document.createElement(
                        'img'
                    );

                image.className =
                    'h-full w-full object-cover transition duration-500 group-hover:scale-110';

                setImage(
                    image,
                    imageSource,
                    `${project.title} gallery ${
                        index + 1
                    }`
                );

                const overlay =
                    document.createElement(
                        'span'
                    );

                overlay.className =
                    'absolute inset-0 grid place-items-center bg-slate-950/55 font-black text-white opacity-0 transition group-hover:opacity-100';

                overlay.textContent =
                    'View preview';

                button.append(
                    image,
                    overlay
                );

                button.addEventListener(
                    'click',
                    () => {
                        setImage(
                            elements.mainImage,
                            imageSource,
                            project.title
                        );

                        elements.mainImage
                            .scrollIntoView({
                                behavior:
                                    'smooth',

                                block:
                                    'center',
                            });
                    }
                );

                elements.gallery.appendChild(
                    button
                );
            }
        );
    };

    /*
     * Open modal
     */
    document
        .querySelectorAll(
            '[data-project-open]'
        )
        .forEach((button) => {
            button.addEventListener(
                'click',
                () => {
                    const projectId =
                        button.dataset
                            .projectOpen;

                    const project =
                        projects.find(
                            (item) =>
                                item.id ===
                                projectId
                        );

                    if (!project) {
                        return;
                    }

                    renderProject(project);

                    document.body.style
                        .overflow = 'hidden';

                    modal.showModal();
                }
            );
        });

    /*
     * Close modal
     */
    const closeModal = () => {
        if (modal.open) {
            modal.close();
        }
    };

    closeButton.addEventListener(
        'click',
        closeModal
    );

    modal.addEventListener(
        'close',
        () => {
            document.body.style.overflow =
                '';
        }
    );

    /*
     * Klik backdrop untuk menutup.
     */
    modal.addEventListener(
        'click',
        (event) => {
            const rectangle =
                modal.getBoundingClientRect();

            const clickedOutside =
                event.clientX <
                    rectangle.left ||
                event.clientX >
                    rectangle.right ||
                event.clientY <
                    rectangle.top ||
                event.clientY >
                    rectangle.bottom;

            if (clickedOutside) {
                closeModal();
            }
        }
    );
};

if (document.readyState === 'loading') {
    document.addEventListener(
        'DOMContentLoaded',
        initializeProjectModal,
        {
            once: true,
        }
    );
} else {
    initializeProjectModal();
}