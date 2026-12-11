let activeDropdown = null;

function setSubmenuExpanded(button, expanded) {
    const submenu = document.getElementById(button.getAttribute('aria-controls'));

    button.setAttribute('aria-expanded', String(expanded));

    if (submenu) {
        submenu.hidden = !expanded;
    }
}

// Submenu (mis. Dokumen PPID > jenis dokumen) dibuka di tempat; ditutup lagi tiap dropdown berganti.
function collapseSubmenus() {
    document.querySelectorAll('[data-submenu-toggle]').forEach((button) => setSubmenuExpanded(button, false));
}

function setActiveDropdown(dropdownId) {
    if (dropdownId !== activeDropdown) {
        collapseSubmenus();
    }

    activeDropdown = dropdownId;

    document.querySelectorAll('[data-dropdown-toggle]').forEach((button) => {
        const panel = document.getElementById(button.getAttribute('aria-controls'));
        const isActive = button.dataset.dropdownToggle === activeDropdown;

        button.setAttribute('aria-expanded', String(isActive));

        if (panel) {
            panel.hidden = !isActive;
            panel.classList.toggle('hidden', !isActive);
        }
    });
}

function resetNavigationState() {
    const navigation = document.getElementById('dkpp-primary-nav');
    const menuButton = document.getElementById('dkpp-menu-toggle');

    setActiveDropdown(null);

    if (!navigation || !menuButton) {
        return;
    }

    menuButton.setAttribute('aria-expanded', 'false');
    menuButton.setAttribute('aria-label', 'Buka navigasi');
    navigation.classList.add('hidden');
    window.dkppScrollControl?.resume('mobile-navigation');
}

function initializeNavigation() {
    const clock = document.getElementById('dkpp-wit-clock');
    const menuButton = document.getElementById('dkpp-menu-toggle');
    const navigation = document.getElementById('dkpp-primary-nav');

    if (!clock || !menuButton || !navigation) {
        return;
    }

    const dropdownButtons = Array.from(navigation.querySelectorAll('[data-dropdown-toggle]'));
    const topLevelItems = Array.from(navigation.querySelectorAll(':scope > ul > li'));

    const setMobileNavigation = (open) => {
        menuButton.setAttribute('aria-expanded', String(open));
        menuButton.setAttribute('aria-label', open ? 'Tutup navigasi' : 'Buka navigasi');
        navigation.classList.toggle('hidden', !open);

        // Header ikut menempel saat digulir, jadi selama menu ponsel terbuka halaman di belakangnya dikunci
        // dan hanya isi menu yang bisa digulir (data-lenis-prevent pada <nav>).
        if (open) {
            window.dkppScrollControl?.pause('mobile-navigation');
        } else {
            window.dkppScrollControl?.resume('mobile-navigation');
        }
    };

    const closeNavigation = () => {
        setActiveDropdown(null);
        setMobileNavigation(false);
    };

    const topLevelControl = (item) => item?.querySelector(':scope > a, :scope > .nav-dropdown > [data-dropdown-toggle]');
    const dropdownButtonFor = (element) => {
        const button = element.closest('[data-dropdown-toggle]');

        if (button) {
            return button;
        }

        const panel = element.closest('.nav-dropdown-menu');

        return panel
            ? dropdownButtons.find((candidate) => candidate.getAttribute('aria-controls') === panel.id)
            : null;
    };

    const dateFormatter = new Intl.DateTimeFormat('id-ID', {
        timeZone: 'Asia/Jayapura',
        weekday: 'long',
        day: 'numeric',
        month: 'long',
        year: 'numeric',
    });
    const timeFormatter = new Intl.DateTimeFormat('id-ID', {
        timeZone: 'Asia/Jayapura',
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit',
        hour12: false,
    });
    const updateClock = () => {
        const now = new Date();
        clock.textContent = `${dateFormatter.format(now)} · ${timeFormatter.format(now)} WIT`;
    };

    resetNavigationState();
    dropdownButtons.forEach((button) => {
        button.addEventListener('click', () => {
            setActiveDropdown(activeDropdown === button.dataset.dropdownToggle
                ? null
                : button.dataset.dropdownToggle);
        });
    });

    navigation.querySelectorAll('[data-submenu-toggle]').forEach((button) => {
        button.addEventListener('click', () => {
            setSubmenuExpanded(button, button.getAttribute('aria-expanded') !== 'true');
        });
    });

    menuButton.addEventListener('click', () => {
        const isExpanded = menuButton.getAttribute('aria-expanded') === 'true';

        if (isExpanded) {
            closeNavigation();
            return;
        }

        setMobileNavigation(true);
    });

    // Menu ponsel yang masih terbuka ditutup saat layar melebar ke tampilan desktop, agar kunci gulir ikut lepas.
    window.matchMedia('(min-width: 64rem)').addEventListener('change', (event) => {
        if (event.matches) {
            closeNavigation();
        }
    });

    navigation.querySelectorAll('.nav-dropdown-menu a').forEach((link) => {
        link.addEventListener('click', closeNavigation);
    });

    document.addEventListener('click', (event) => {
        if (
            event.target instanceof Node
            && !navigation.contains(event.target)
            && !menuButton.contains(event.target)
        ) {
            closeNavigation();
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            closeNavigation();
        }
    });

    // Menggulir halaman hanya menutup dropdown desktop; menu ponsel tetap terbuka sampai ditutup pengguna.
    window.addEventListener('scroll', () => {
        if (menuButton.getAttribute('aria-expanded') !== 'true') {
            setActiveDropdown(null);
        }
    }, { passive: true });

    navigation.addEventListener('keydown', (event) => {
        const target = event.target instanceof Element ? event.target : null;

        if (!target) {
            return;
        }

        const dropdownButton = dropdownButtonFor(target);

        if (event.key === 'Escape') {
            const shouldFocusDropdownButton = activeDropdown !== null && dropdownButton !== null;
            const shouldFocusMenuButton = menuButton.getAttribute('aria-expanded') === 'true';

            closeNavigation();

            if (shouldFocusDropdownButton) {
                dropdownButton.focus();
            } else if (shouldFocusMenuButton) {
                menuButton.focus();
            }

            event.preventDefault();
            return;
        }

        if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
            if (!dropdownButton) {
                return;
            }

            const panel = document.getElementById(dropdownButton.getAttribute('aria-controls'));
            // Hanya item yang terlihat: isi submenu yang tertutup dilewati.
            const links = panel
                ? Array.from(panel.querySelectorAll('a, [data-submenu-toggle]')).filter((item) => item.getClientRects().length > 0)
                : [];

            if (target.matches('[data-dropdown-toggle]')) {
                setActiveDropdown(dropdownButton.dataset.dropdownToggle);
                links[event.key === 'ArrowDown' ? 0 : links.length - 1]?.focus();
                event.preventDefault();
                return;
            }

            const linkIndex = links.indexOf(target);

            if (linkIndex !== -1 && links.length > 0) {
                const nextIndex = event.key === 'ArrowDown'
                    ? (linkIndex + 1) % links.length
                    : (linkIndex - 1 + links.length) % links.length;
                links[nextIndex].focus();
                event.preventDefault();
            }

            return;
        }

        if (event.key !== 'ArrowLeft' && event.key !== 'ArrowRight') {
            return;
        }

        const currentItem = target.closest('#dkpp-primary-nav > ul > li');
        const itemIndex = topLevelItems.indexOf(currentItem);

        if (itemIndex === -1) {
            return;
        }

        const offset = event.key === 'ArrowRight' ? 1 : -1;
        const nextItem = topLevelItems[(itemIndex + offset + topLevelItems.length) % topLevelItems.length];
        topLevelControl(nextItem)?.focus();
        event.preventDefault();
    });

    updateClock();
    window.setInterval(updateClock, 1000);
}

function initializeTicketTracking() {
    const dialog = document.querySelector('[data-ticket-dialog]');
    const form = document.querySelector('[data-ticket-track-form]');

    if (!dialog || !form) {
        return;
    }

    const ticketInput = form.querySelector('[name="ticket_number"]');
    const result = dialog.querySelector('[data-ticket-result]');
    const submitButton = form.querySelector('[data-ticket-submit]');

    if (!ticketInput || !result || !submitButton) {
        console.error('Elemen formulir pelacakan tiket tidak lengkap.');
        return;
    }

    const setResultState = (state, message) => {
        result.dataset.state = state;
        result.setAttribute('role', state === 'error' || state === 'offline' ? 'alert' : 'status');
        result.setAttribute('aria-live', state === 'error' || state === 'offline' ? 'assertive' : 'polite');
        result.setAttribute('aria-busy', state === 'loading' ? 'true' : 'false');
        result.textContent = message;
        result.classList.remove('hidden');
    };

    document.querySelectorAll('[data-ticket-open]').forEach((button) => {
        button.addEventListener('click', () => {
            if (button.dataset.ticketNumber) {
                ticketInput.value = button.dataset.ticketNumber;
            }

            result.textContent = '';
            result.classList.add('hidden');
            result.dataset.state = '';

            if (typeof dialog.showModal !== 'function') {
                console.error('Browser tidak mendukung dialog pelacakan tiket.');
                setResultState('error', 'Dialog pelacakan tidak didukung pada browser ini.');

                return;
            }

            dialog.showModal();
            window.dkppScrollControl?.pause('ticket-dialog');
            ticketInput.focus();
        });
    });

    dialog.addEventListener('close', () => {
        window.dkppScrollControl?.resume('ticket-dialog');
    });

    dialog.querySelectorAll('[data-ticket-close]').forEach((button) => {
        button.addEventListener('click', () => dialog.close());
    });

    dialog.addEventListener('click', (event) => {
        if (event.target === dialog) {
            dialog.close();
        }
    });

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        setResultState('loading', 'Memeriksa nomor tiket…');
        submitButton.disabled = true;

        try {
            let response;

            try {
                response = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                    },
                    body: new FormData(form),
                });
            } catch (error) {
                console.error('Layanan pelacakan tiket tidak dapat dijangkau.', error);
                setResultState('offline', 'Tidak dapat menghubungi layanan pelacakan. Periksa koneksi lalu coba kembali.');
                return;
            }

            let payload;

            try {
                payload = await response.json();
            } catch (error) {
                console.error('Respons layanan pelacakan bukan JSON yang valid.', error);
                setResultState('error', 'Respons layanan tidak dapat dibaca. Silakan coba kembali.');
                return;
            }

            if (!payload || typeof payload !== 'object' || Array.isArray(payload)) {
                console.error('Respons layanan pelacakan memiliki format yang tidak valid.');
                setResultState('error', 'Status tiket tidak dapat dimuat. Silakan coba kembali.');
                return;
            }

            if (!response.ok) {
                const message = response.status === 404 && typeof payload.message === 'string'
                    ? payload.message
                    : response.status === 422
                        ? 'Masukkan nomor tiket dengan format yang benar.'
                        : 'Status tiket tidak dapat dimuat. Silakan coba kembali.';
                setResultState('error', message);
                return;
            }

            if (
                typeof payload.ticket_number !== 'string'
                || typeof payload.status_label !== 'string'
                || typeof payload.updated_at !== 'string'
                || Number.isNaN(Date.parse(payload.updated_at))
            ) {
                console.error('Respons layanan pelacakan tidak memiliki data status yang valid.');
                setResultState('error', 'Status tiket tidak dapat dimuat. Silakan coba kembali.');
                return;
            }

            const updatedAt = new Intl.DateTimeFormat('id-ID', {
                dateStyle: 'long',
                timeStyle: 'short',
                timeZone: 'Asia/Jayapura',
            }).format(new Date(payload.updated_at));

            setResultState('success', `Tiket ${payload.ticket_number}: ${payload.status_label}. Pembaruan terakhir ${updatedAt} WIT.`);
        } finally {
            submitButton.disabled = false;
        }
    });
}

const prefersReducedMotion = () => window.matchMedia('(prefers-reduced-motion: reduce)').matches;

/**
 * Kartu album galeri: foto bertumpuk berganti otomatis tiap 4 detik dengan crossfade.
 * Berhenti saat kursor/fokus berada di kartu, saat tab tidak aktif, dan bila pengguna
 * memilih mengurangi gerakan; titik di bawah foto tetap bisa dipakai untuk berpindah.
 */
function initializeGallerySlideshows() {
    const interval = 4000;

    document.querySelectorAll('[data-gallery-slideshow]').forEach((slideshow) => {
        const slides = Array.from(slideshow.querySelectorAll('[data-gallery-slide]'));
        const dots = Array.from(slideshow.querySelectorAll('[data-gallery-dot]'));

        if (slides.length < 2) {
            return;
        }

        let current = 0;
        let timer = null;
        let paused = false;

        const show = (index) => {
            const hadFocus = slideshow.contains(document.activeElement) && slides.includes(document.activeElement);
            current = (index + slides.length) % slides.length;

            slides.forEach((slide, slideIndex) => {
                const isActive = slideIndex === current;
                slide.toggleAttribute('data-active', isActive);
                slide.setAttribute('tabindex', isActive ? '0' : '-1');
                slide.toggleAttribute('aria-hidden', !isActive);
            });

            dots.forEach((dot, dotIndex) => {
                if (dotIndex === current) {
                    dot.setAttribute('aria-current', 'true');
                } else {
                    dot.removeAttribute('aria-current');
                }
            });

            if (hadFocus) {
                slides[current].focus({ preventScroll: true });
            }
        };

        const stop = () => {
            window.clearInterval(timer);
            timer = null;
        };

        const start = () => {
            stop();

            if (!paused && !document.hidden && !prefersReducedMotion()) {
                timer = window.setInterval(() => show(current + 1), interval);
            }
        };

        const pause = () => {
            paused = true;
            stop();
        };

        const resume = () => {
            paused = false;
            start();
        };

        dots.forEach((dot) => {
            dot.addEventListener('click', () => {
                show(Number(dot.dataset.galleryDot));
                start();
            });
        });

        slideshow.addEventListener('mouseenter', pause);
        slideshow.addEventListener('mouseleave', resume);
        // Hanya fokus keyboard yang menjeda; fokus yang dikembalikan setelah dialog ditutup dengan mouse tidak.
        slideshow.addEventListener('focusin', (event) => {
            if (event.target.matches(':focus-visible')) {
                pause();
            }
        });
        slideshow.addEventListener('focusout', (event) => {
            if (!slideshow.contains(event.relatedTarget)) {
                resume();
            }
        });
        slideshow.addEventListener('gallery:goto', (event) => {
            show(event.detail.index);
            start();
        });
        document.addEventListener('visibilitychange', start);

        start();
    });
}

/** Detail album galeri dalam dialog; tanpa JavaScript tautan tetap membuka foto aslinya. */
function initializeGalleryLightbox() {
    const dialog = document.querySelector('[data-gallery-dialog]');
    const items = Array.from(document.querySelectorAll('[data-gallery-item]'));

    if (!dialog || items.length === 0 || typeof dialog.showModal !== 'function') {
        return;
    }

    const image = dialog.querySelector('[data-gallery-image]');
    const caption = dialog.querySelector('[data-gallery-caption]');
    const position = dialog.querySelector('[data-gallery-position]');
    const description = dialog.querySelector('[data-gallery-description]');
    const thumbnails = dialog.querySelector('[data-gallery-thumbnails]');
    const prevButton = dialog.querySelector('[data-gallery-prev]');
    const nextButton = dialog.querySelector('[data-gallery-next]');
    const originalLink = dialog.querySelector('[data-gallery-original]');
    let album = [];
    let index = 0;
    let opener = null;

    const show = (newIndex) => {
        index = (newIndex + album.length) % album.length;
        const item = album[index];

        image.classList.remove('is-entering');
        void image.offsetWidth;
        image.classList.add('is-entering');
        image.src = item.href;
        image.alt = item.querySelector('img')?.alt ?? '';

        if (originalLink) {
            originalLink.href = item.href;
        }

        caption.textContent = item.dataset.caption ?? '';
        position.textContent = album.length > 1 ? `Foto ${item.dataset.position ?? `${index + 1} dari ${album.length}`}` : '';
        description.textContent = item.dataset.description ?? '';
        description.hidden = !item.dataset.description;

        thumbnails.querySelectorAll('button').forEach((button, buttonIndex) => {
            if (buttonIndex === index) {
                button.setAttribute('aria-current', 'true');
                button.scrollIntoView({ block: 'nearest', inline: 'nearest' });
            } else {
                button.removeAttribute('aria-current');
            }
        });
    };

    const renderThumbnails = () => {
        thumbnails.replaceChildren();
        thumbnails.hidden = album.length < 2;
        prevButton.hidden = album.length < 2;
        nextButton.hidden = album.length < 2;

        album.forEach((item, itemIndex) => {
            const listItem = document.createElement('li');
            const button = document.createElement('button');
            const thumbnail = document.createElement('img');

            button.type = 'button';
            button.className = 'gallery-thumbnail';
            button.setAttribute('aria-label', `Tampilkan foto ${itemIndex + 1} dari ${album.length}`);
            button.addEventListener('click', () => show(itemIndex));
            thumbnail.src = item.querySelector('img')?.src ?? item.href;
            thumbnail.alt = '';
            thumbnail.loading = 'lazy';
            button.append(thumbnail);
            listItem.append(button);
            thumbnails.append(listItem);
        });
    };

    items.forEach((item) => {
        item.addEventListener('click', (event) => {
            event.preventDefault();
            opener = item;
            album = items.filter((candidate) => candidate.dataset.galleryAlbum === item.dataset.galleryAlbum);
            renderThumbnails();
            show(album.indexOf(item));
            dialog.showModal();
            window.dkppScrollControl?.pause('gallery-dialog');
        });
    });

    prevButton.addEventListener('click', () => show(index - 1));
    nextButton.addEventListener('click', () => show(index + 1));
    dialog.querySelector('[data-gallery-close]').addEventListener('click', () => dialog.close());

    // Klik di area gelap mana pun (bukan gambar atau tombol) menutup penampil.
    dialog.addEventListener('click', (event) => {
        if (event.target === dialog || event.target.hasAttribute('data-gallery-backdrop')) {
            dialog.close();
        }
    });

    dialog.addEventListener('keydown', (event) => {
        if (album.length < 2) {
            return;
        }

        if (event.key === 'ArrowLeft') {
            show(index - 1);
        } else if (event.key === 'ArrowRight') {
            show(index + 1);
        }
    });

    dialog.addEventListener('close', () => {
        image.src = '';
        window.dkppScrollControl?.resume('gallery-dialog');

        // Kartu album melanjutkan dari foto terakhir yang dilihat, lalu fokus kembali ke kartu itu.
        const slideshow = opener?.closest('[data-gallery-slideshow]');
        slideshow?.dispatchEvent(new CustomEvent('gallery:goto', { detail: { index } }));
        (slideshow?.querySelector('[data-gallery-slide][data-active]') ?? opener)?.focus();
    });
}

// Pop-up penampil PDF: tautan [data-pdf-view] membuka dokumen di halaman yang sama, bukan tab baru.
function initializePdfViewer() {
    const dialog = document.querySelector('[data-pdf-dialog]');

    if (!dialog || typeof dialog.showModal !== 'function') {
        return;
    }

    const frame = dialog.querySelector('[data-pdf-frame]');
    const title = dialog.querySelector('[data-pdf-title]');
    const meta = dialog.querySelector('[data-pdf-meta]');
    const download = dialog.querySelector('[data-pdf-download]');
    const openInTab = dialog.querySelector('[data-pdf-open]');
    const loading = dialog.querySelector('[data-pdf-loading]');
    let opener = null;

    document.querySelectorAll('[data-pdf-view]').forEach((link) => {
        link.addEventListener('click', (event) => {
            event.preventDefault();
            opener = link;
            title.textContent = link.dataset.pdfTitle ?? '';
            meta.textContent = link.dataset.pdfMeta ?? '';
            frame.title = `Dokumen: ${link.dataset.pdfTitle ?? ''}`;
            download.href = link.href;
            download.setAttribute('download', link.dataset.pdfFilename ?? '');
            openInTab.href = link.href;
            loading.hidden = false;
            frame.src = `${link.href}#view=FitH`;
            dialog.showModal();
            window.dkppScrollControl?.pause('pdf-dialog');
        });
    });

    frame.addEventListener('load', () => {
        loading.hidden = frame.src === 'about:blank' ? false : true;
    });

    dialog.querySelector('[data-pdf-close]').addEventListener('click', () => dialog.close());

    dialog.addEventListener('click', (event) => {
        if (event.target === dialog) {
            dialog.close();
        }
    });

    dialog.addEventListener('close', () => {
        frame.src = 'about:blank';
        window.dkppScrollControl?.resume('pdf-dialog');
        opener?.focus();
    });
}

// Header menempel: tandai `data-scrolled` setelah halaman digulir agar header berbayang.
function initializeStickyHeader() {
    const header = document.getElementById('dkpp-site-header');

    if (!header || header.dataset.stickyReady) {
        return;
    }

    header.dataset.stickyReady = 'true';

    const update = () => {
        header.toggleAttribute('data-scrolled', window.scrollY > 24);
    };

    update();
    window.addEventListener('scroll', update, { passive: true });
}

// Pop-up pengumuman Beranda: flyer admin tampil saat situs dibuka, sekali per sesi peramban.
// Centang "Jangan tampilkan lagi hari ini" menyembunyikannya sampai tanggal berganti.
function initializeAnnouncementPopup() {
    const dialog = document.querySelector('[data-announcement-dialog]');

    if (!dialog || typeof dialog.showModal !== 'function') {
        return;
    }

    const today = new Date().toLocaleDateString('sv');
    const hiddenUntilKey = 'dkpp-announcement-hidden-on';
    const seenThisSessionKey = 'dkpp-announcement-seen';
    const storage = (type) => {
        try {
            return window[type];
        } catch {
            return null;
        }
    };

    if (storage('localStorage')?.getItem(hiddenUntilKey) === today || storage('sessionStorage')?.getItem(seenThisSessionKey)) {
        return;
    }

    const slides = Array.from(dialog.querySelectorAll('[data-announcement-slide]'));
    const counter = dialog.querySelector('[data-announcement-counter]');
    const hideToday = dialog.querySelector('[data-announcement-hide-today]');
    let currentIndex = 0;

    const showSlide = (index) => {
        currentIndex = (index + slides.length) % slides.length;
        slides.forEach((slide, slideIndex) => {
            slide.hidden = slideIndex !== currentIndex;
        });

        if (counter) {
            counter.textContent = `${currentIndex + 1} / ${slides.length}`;
        }
    };

    dialog.querySelector('[data-announcement-prev]')?.addEventListener('click', () => showSlide(currentIndex - 1));
    dialog.querySelector('[data-announcement-next]')?.addEventListener('click', () => showSlide(currentIndex + 1));
    dialog.querySelector('[data-announcement-close]').addEventListener('click', () => dialog.close());

    dialog.addEventListener('keydown', (event) => {
        if (slides.length > 1 && event.key === 'ArrowLeft') {
            showSlide(currentIndex - 1);
        } else if (slides.length > 1 && event.key === 'ArrowRight') {
            showSlide(currentIndex + 1);
        }
    });

    dialog.addEventListener('click', (event) => {
        if (event.target === dialog) {
            dialog.close();
        }
    });

    dialog.addEventListener('close', () => {
        storage('sessionStorage')?.setItem(seenThisSessionKey, '1');

        if (hideToday?.checked) {
            storage('localStorage')?.setItem(hiddenUntilKey, today);
        }

        window.dkppScrollControl?.resume('announcement-dialog');
    });

    window.setTimeout(() => {
        if (document.querySelector('dialog[open]')) {
            return;
        }

        dialog.showModal();
        dialog.querySelector('[data-announcement-close]').focus();
        window.dkppScrollControl?.pause('announcement-dialog');
    }, 600);
}

// Slider foto halaman detail album: geser, tombol, panah keyboard, dan thumbnail saling sinkron.
function initializeAlbumCarousels() {
    document.querySelectorAll('[data-album-carousel]').forEach((carousel) => {
        const track = carousel.querySelector('[data-album-track]');
        const slides = Array.from(track.querySelectorAll('[data-album-slide]'));
        const previous = carousel.querySelector('[data-album-prev]');
        const next = carousel.querySelector('[data-album-next]');
        const counter = carousel.querySelector('[data-album-counter]');
        const thumbnails = Array.from(carousel.parentElement.querySelectorAll('[data-album-thumb]'));
        let current = 0;
        let frame = null;

        if (slides.length < 2) {
            return;
        }

        const update = () => {
            current = Math.round(track.scrollLeft / track.clientWidth);
            counter.textContent = `${current + 1} / ${slides.length}`;
            previous.disabled = current === 0;
            next.disabled = current === slides.length - 1;

            thumbnails.forEach((thumbnail, index) => {
                if (index === current) {
                    thumbnail.setAttribute('aria-current', 'true');
                    thumbnail.scrollIntoView({ block: 'nearest', inline: 'nearest' });
                } else {
                    thumbnail.removeAttribute('aria-current');
                }
            });
        };

        const goTo = (index) => {
            const target = Math.max(0, Math.min(slides.length - 1, index));
            track.scrollTo({ left: target * track.clientWidth });
        };

        previous.addEventListener('click', () => goTo(current - 1));
        next.addEventListener('click', () => goTo(current + 1));
        thumbnails.forEach((thumbnail) => {
            thumbnail.addEventListener('click', () => goTo(Number(thumbnail.dataset.albumThumb)));
        });

        track.addEventListener('keydown', (event) => {
            if (event.key === 'ArrowLeft' || event.key === 'ArrowRight') {
                event.preventDefault();
                goTo(current + (event.key === 'ArrowRight' ? 1 : -1));
            }
        });

        track.addEventListener('scroll', () => {
            cancelAnimationFrame(frame);
            frame = requestAnimationFrame(update);
        }, { passive: true });

        // Mouse: klik-tahan lalu tarik untuk menggeser (sentuh/trackpad sudah bisa bawaan browser).
        let dragStartX = null;
        let dragStartScroll = 0;

        track.addEventListener('pointerdown', (event) => {
            if (event.pointerType !== 'mouse' || event.button !== 0) {
                return;
            }

            dragStartX = event.clientX;
            dragStartScroll = track.scrollLeft;
            track.style.scrollSnapType = 'none';
            track.style.scrollBehavior = 'auto';
            track.style.cursor = 'grabbing';
            track.setPointerCapture(event.pointerId);
        });

        track.addEventListener('pointermove', (event) => {
            if (dragStartX !== null) {
                track.scrollLeft = dragStartScroll - (event.clientX - dragStartX);
            }
        });

        const endDrag = (event) => {
            if (dragStartX === null) {
                return;
            }

            const distance = event.clientX - dragStartX;
            const startIndex = Math.round(dragStartScroll / track.clientWidth);
            dragStartX = null;
            track.style.cursor = '';
            track.style.scrollBehavior = '';
            // Tarikan lebih dari 60px berpindah satu foto; kurang dari itu kembali ke foto semula.
            const target = Math.abs(distance) > 60 ? startIndex + (distance < 0 ? 1 : -1) : startIndex;
            goTo(target);
            setTimeout(() => {
                track.style.scrollSnapType = '';
            }, 400);
        };

        track.addEventListener('pointerup', endDrag);
        track.addEventListener('pointercancel', endDrag);

        // Saat lebar berubah, tetap di foto yang sama.
        window.addEventListener('resize', () => goTo(current));
        update();
    });
}

// Latar banner beranda: foto berganti dengan efek memudar. Diam bila pengguna memilih kurangi gerakan.
function initializeHeroBackground() {
    const slides = Array.from(document.querySelectorAll('[data-hero-background]'));

    if (slides.length < 2 || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        return;
    }

    let current = Math.max(0, slides.findIndex((slide) => slide.hasAttribute('data-active')));

    window.setInterval(() => {
        // Jangan berganti saat tab tidak terlihat; lanjut ketika pengguna kembali.
        if (document.hidden) {
            return;
        }

        slides[current].removeAttribute('data-active');
        current = (current + 1) % slides.length;
        slides[current].setAttribute('data-active', '');
    }, 7000);
}

function initializePageScripts() {
    initializeNavigation();
    initializeHeroBackground();
    initializeTicketTracking();
    initializeGallerySlideshows();
    initializeGalleryLightbox();
    initializeAlbumCarousels();
    initializePdfViewer();
    initializeAnnouncementPopup();
    initializeStickyHeader();

    import('./animations.js')
        .then(({ initializeAnimations }) => initializeAnimations())
        .catch((error) => {
            console.error('Modul animasi halaman gagal dimuat.', error);
        });

    if (document.querySelector('[data-production-map]')) {
        import('./production-map.js')
            .then(({ initializeProductionMap }) => initializeProductionMap())
            .catch((error) => {
                console.error('Modul peta sebaran gagal dimuat.', error);

                const status = document.querySelector('[data-map-init-status]');

                if (!status) {
                    return;
                }

                status.hidden = false;
                status.dataset.state = 'error';
                status.setAttribute('role', 'alert');
                status.setAttribute('aria-live', 'assertive');
                status.setAttribute('aria-busy', 'false');

                const title = status.querySelector('[data-map-state-title]');
                const message = status.querySelector('[data-map-state-message]');

                if (title) {
                    title.textContent = 'Peta tidak dapat dimuat';
                }

                if (message) {
                    message.textContent = 'Terjadi kesalahan saat menyiapkan peta. Gunakan daftar distrik untuk melihat data.';
                }
            });
    }
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initializePageScripts, { once: true });
} else {
    initializePageScripts();
}

window.addEventListener('pageshow', resetNavigationState);
