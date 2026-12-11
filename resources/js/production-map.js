const CATEGORY_LABELS = {
    'tanaman-pangan': 'Tanaman pangan',
    hortikultura: 'Hortikultura',
    'peternakan-perkebunan': 'Peternakan & perkebunan',
};

function escapeHtml(value) {
    return String(value).replace(/[&<>"']/g, (character) => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;',
    })[character]);
}

function readDistricts(element) {
    let districts;

    try {
        districts = JSON.parse(element.textContent || '[]');
    } catch (error) {
        console.error('Data distrik peta tidak dapat dibaca sebagai JSON.', error);
        throw new Error('Data distrik tidak dapat dibaca.');
    }

    if (!Array.isArray(districts) || districts.length !== 5) {
        console.error('Data peta harus berisi tepat lima distrik.');
        throw new Error('Data distrik peta tidak lengkap.');
    }

    const validDistricts = districts.every((district) => (
        district
        && typeof district.slug === 'string'
        && typeof district.name === 'string'
        && Array.isArray(district.coordinates)
        && district.coordinates.length === 2
        && district.coordinates.every((coordinate) => Number.isFinite(Number(coordinate)))
        && typeof district.color === 'string'
        && /^#[\da-f]{6}$/i.test(district.color)
        && typeof district.status === 'string'
        && Array.isArray(district.production)
        && Array.isArray(district.highlights)
    ));

    if (!validDistricts) {
        console.error('Struktur data salah satu distrik tidak valid.');
        throw new Error('Data distrik peta tidak valid.');
    }

    return districts;
}

export function initializeProductionMap() {
    const mapElement = document.querySelector('[data-production-map]');
    const dataElement = document.getElementById('production-map-data');
    const initStatus = document.querySelector('[data-map-init-status]');
    const mapNetworkState = document.querySelector('[data-map-network-state]');
    const summaryTitle = document.querySelector('[data-map-summary-title]');
    const summaryDescription = document.querySelector('[data-map-summary-description]');
    const summaryContent = document.querySelector('[data-map-summary-content]');
    const detailPlaceholder = document.querySelector('[data-map-detail-placeholder]');
    const detailContent = document.querySelector('[data-map-detail-content]');
    const resetButton = document.querySelector('[data-map-reset]');

    if (
        !mapElement
        || !dataElement
        || !initStatus
        || !mapNetworkState
        || !summaryTitle
        || !summaryDescription
        || !summaryContent
        || !detailPlaceholder
        || !detailContent
        || !resetButton
    ) {
        console.error('Elemen halaman peta sebaran tidak lengkap.');
        return;
    }

    const setMapState = (state, title, message) => {
        initStatus.hidden = state === 'ready';
        initStatus.dataset.state = state;
        initStatus.setAttribute('aria-busy', state === 'loading' ? 'true' : 'false');
        initStatus.setAttribute('role', state === 'error' ? 'alert' : 'status');
        initStatus.setAttribute('aria-live', state === 'error' ? 'assertive' : 'polite');

        const titleElement = initStatus.querySelector('[data-map-state-title]');
        const messageElement = initStatus.querySelector('[data-map-state-message]');

        if (titleElement) {
            titleElement.textContent = title;
        }

        if (messageElement) {
            messageElement.textContent = message;
        }
    };

    const leafletAvailable = Boolean(window.L && typeof window.L.map === 'function');

    if (!leafletAvailable) {
        console.error('Leaflet.js tidak tersedia; peta interaktif tidak dapat dimuat.');
    }

    let districts;

    try {
        districts = readDistricts(dataElement);
    } catch (error) {
        console.error('Inisialisasi peta sebaran gagal.', error);
        setMapState('error', 'Data peta tidak dapat dimuat', error.message);
        return;
    }

    const filterButtons = Array.from(document.querySelectorAll('[data-map-filter]'));
    const districtButtons = Array.from(document.querySelectorAll('[data-map-select]'));
    const markers = new Map();
    const map = leafletAvailable
        ? window.L.map(mapElement, {
            scrollWheelZoom: false,
            preferCanvas: true,
        }).setView([-2.5916, 140.6690], 11)
        : null;

    let activeFilter = 'semua';
    let selectedDistrict = null;
    const citySummaryMarkup = summaryContent.innerHTML;

    if (map) {
        window.L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
            maxZoom: 19,
            tileSize: 256,
        })
            .on('tileerror', () => {
                mapNetworkState.hidden = false;
            })
            .on('tileload', () => {
                mapNetworkState.hidden = true;
            })
            .addTo(map);
    } else {
        setMapState('error', 'Peta tidak dapat dimuat', 'Library peta tidak tersedia. Gunakan daftar distrik untuk melihat data produksi.');
    }

    const hasCategory = (district, category) => (
        category === 'semua'
        || district.production.some((item) => item.sector === category)
    );

    const createMarkerIcon = (district, index, active = false) => window.L.divIcon({
        className: 'production-map-div-icon',
        html: `<span class="production-map-pin${active ? ' production-map-pin-active' : ''}" style="--pin-color:${district.color}"><span>${index + 1}</span></span>`,
        iconSize: [38, 48],
        iconAnchor: [19, 46],
        popupAnchor: [0, -42],
    });

    const popupMarkup = (district) => {
        const categories = [...new Set(district.production.map((item) => item.sector))]
            .map((category) => `<span class="production-popup-badge">${escapeHtml(CATEGORY_LABELS[category] || category)}</span>`)
            .join('');

        return `
            <div class="production-map-popup">
                <div class="production-popup-badges">${categories}</div>
                <h3>${escapeHtml(district.name)}</h3>
                <p>${escapeHtml(district.status)}</p>
                <span class="production-popup-hint">Pilih penanda untuk membuka rincian distrik</span>
            </div>
        `;
    };

    const visibleProduction = (district) => district.production.filter((item) => (
        activeFilter === 'semua' || item.sector === activeFilter
    ));

    const renderSummary = (district) => {
        summaryTitle.textContent = district.name;
        summaryDescription.textContent = district.status;

        const highlights = district.highlights.filter((item) => (
            activeFilter === 'semua' || item.sector === activeFilter
        ));
        const summaryItems = highlights.length > 0
            ? highlights
            : visibleProduction(district).slice(0, 3).map((item) => ({
                label: item.item,
                value: item.value,
            }));

        summaryContent.innerHTML = summaryItems.length > 0
            ? summaryItems.map((item) => `
                <div class="rounded-md bg-sand px-3 py-2.5">
                    <p class="text-xs font-semibold text-charcoal/55">${escapeHtml(item.label)}</p>
                    <p class="mt-1 text-sm font-extrabold text-forest-emerald">${escapeHtml(item.value)}</p>
                </div>
            `).join('')
            : '<p class="text-sm text-charcoal/60">Tidak ada rincian untuk kategori ini.</p>';

        resetButton.hidden = false;
    };

    const renderDetails = (district) => {
        const records = visibleProduction(district);
        const groups = new Map();

        records.forEach((record) => {
            if (!groups.has(record.group)) {
                groups.set(record.group, []);
            }

            groups.get(record.group).push(record);
        });

        detailPlaceholder.hidden = true;
        detailContent.hidden = false;
        detailContent.innerHTML = `
            <p class="mt-2 text-sm leading-6 text-charcoal/65">${escapeHtml(district.status)}</p>
            <p class="mt-3 text-xs font-semibold text-charcoal/55">${records.length} rincian produksi ditampilkan</p>
            <div class="mt-4 space-y-5">
                ${Array.from(groups.entries()).map(([group, items]) => `
                    <section>
                        <h3 class="border-b border-forest-emerald/10 pb-2 text-xs font-extrabold text-forest-emerald">${escapeHtml(group)}</h3>
                        <dl class="mt-2 divide-y divide-forest-emerald/10">
                            ${items.map((item) => `
                                <div class="grid grid-cols-[minmax(0,0.8fr)_minmax(0,1.2fr)] gap-3 py-2.5 text-xs leading-5">
                                    <dt class="font-semibold text-charcoal">${escapeHtml(item.item)}</dt>
                                    <dd class="text-right text-charcoal/70">${escapeHtml(item.value)}</dd>
                                </div>
                            `).join('')}
                        </dl>
                    </section>
                `).join('')}
            </div>
        `;
    };

    const resetSelection = () => {
        selectedDistrict = null;
        summaryTitle.textContent = 'Agregat Kota Jayapura';
        summaryDescription.textContent = 'Pilih penanda atau nama distrik untuk melihat sorotan produksi setempat.';
        summaryContent.innerHTML = citySummaryMarkup;
        resetButton.hidden = true;
        detailContent.hidden = true;
        detailPlaceholder.hidden = false;

        districts.forEach((district, index) => {
            const marker = markers.get(district.slug);

            if (marker) {
                marker.setIcon(createMarkerIcon(district, index));
            }
        });

        districtButtons.forEach((button) => button.setAttribute('aria-pressed', 'false'));
    };

    const selectDistrict = (district, focusMap = false) => {
        if (!hasCategory(district, activeFilter)) {
            return;
        }

        selectedDistrict = district;
        renderSummary(district);
        renderDetails(district);

        districts.forEach((item, index) => {
            const marker = markers.get(item.slug);

            if (marker) {
                marker.setIcon(createMarkerIcon(item, index, item.slug === district.slug));
            }
        });

        districtButtons.forEach((button) => {
            button.setAttribute('aria-pressed', String(button.dataset.mapSelect === district.slug));
        });

        if (focusMap && map) {
            map.flyTo(district.coordinates, 13, { duration: 0.6 });
            markers.get(district.slug)?.openPopup();
        }
    };

    const applyFilter = (category) => {
        activeFilter = category;

        filterButtons.forEach((button) => {
            const isActive = button.dataset.mapFilter === category;
            button.setAttribute('aria-pressed', String(isActive));
            button.classList.toggle('map-filter-active', isActive);
        });

        districts.forEach((district) => {
            const marker = markers.get(district.slug);
            const shouldShow = hasCategory(district, category);

            if (map && marker && shouldShow && !map.hasLayer(marker)) {
                marker.addTo(map);
            } else if (map && marker && !shouldShow && map.hasLayer(marker)) {
                map.removeLayer(marker);
            }
        });

        districtButtons.forEach((button) => {
            const district = districts.find((item) => item.slug === button.dataset.mapSelect);
            button.hidden = !district || !hasCategory(district, category);
        });

        if (selectedDistrict && hasCategory(selectedDistrict, category)) {
            renderSummary(selectedDistrict);
            renderDetails(selectedDistrict);
        } else {
            resetSelection();
        }
    };

    if (map) {
        map.on('dragstart', () => window.dkppScrollControl?.pause('production-map-drag'));
        map.on('dragend', () => window.dkppScrollControl?.resume('production-map-drag'));
        map.on('zoomstart', () => window.dkppScrollControl?.pause('production-map-zoom'));
        map.on('zoomend', () => window.dkppScrollControl?.resume('production-map-zoom'));

        districts.forEach((district, index) => {
            const marker = window.L.marker(district.coordinates, {
                icon: createMarkerIcon(district, index),
                title: district.name,
                alt: `Penanda produksi ${district.name}`,
            })
                .bindPopup(popupMarkup(district), {
                    maxWidth: 280,
                    minWidth: 210,
                    closeButton: true,
                });

            marker.on('click', () => selectDistrict(district));
            marker.addTo(map);
            markers.set(district.slug, marker);
        });
    }

    filterButtons.forEach((button) => {
        button.addEventListener('click', () => applyFilter(button.dataset.mapFilter || 'semua'));
    });

    districtButtons.forEach((button) => {
        button.addEventListener('click', () => {
            const district = districts.find((item) => item.slug === button.dataset.mapSelect);

            if (district) {
                selectDistrict(district, true);
            }
        });
    });

    resetButton.addEventListener('click', resetSelection);

    if (map) {
        window.requestAnimationFrame(() => {
            map.invalidateSize();
            setMapState('ready', '', '');
        });
    }
}
