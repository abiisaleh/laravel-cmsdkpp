<x-filament-widgets::widget>
    <x-filament::section>
        <div class="mb-3">
            <div>
                <h2 class="text-base font-semibold text-gray-950 dark:text-white">
                    Peta Sebaran Wilayah & Lokasi Kecamatan
                </h2>
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    Peta interaktif sebaran wilayah Kota Jayapura
                </p>
            </div>
        </div>

        <div
            wire:ignore
            class="relative isolate"
            x-data="{
                districts: @js($this->getDistricts()),
                initMap() {
                    const map = L.map(this.$refs.mapContainer, {
                        scrollWheelZoom: false,
                    }).setView([-2.5916, 140.6690], 11);

                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        attribution: '&copy; OpenStreetMap contributors',
                        maxZoom: 19,
                    }).addTo(map);

                    const bounds = [];

                    this.districts.forEach(item => {
                        const coordinates = item.coordinates;

                        if (
                            Array.isArray(coordinates)
                            && coordinates.length === 2
                            && coordinates.every(coordinate => Number.isFinite(Number(coordinate)))
                        ) {
                            const marker = L.circleMarker(coordinates, {
                                radius: 8,
                                color: '#ffffff',
                                weight: 3,
                                fillColor: item.color,
                                fillOpacity: 1,
                            }).addTo(map);

                            const label = document.createElement('span');
                            label.textContent = item.name;
                            marker.bindTooltip(label, {
                                permanent: true,
                                direction: 'bottom',
                                offset: [0, 7],
                                className: 'peta-sebaran-map__tooltip',
                            });

                            const popup = document.createElement('div');
                            popup.className = 'peta-sebaran-map__popup';

                            const title = document.createElement('strong');
                            title.textContent = `Kecamatan ${item.name}`;

                            const production = document.createElement('span');
                            production.textContent = `Produksi: ${item.productions} data`;

                            const highlights = document.createElement('span');
                            highlights.textContent = `Sorotan: ${item.highlights} lokasi`;

                            popup.append(title, production, highlights);
                            marker.bindPopup(popup, { minWidth: 180 });

                            bounds.push(coordinates);
                        }
                    });

                    if (bounds.length > 0) {
                        map.fitBounds(bounds, { padding: [40, 40] });
                    }
                }
            }"
            x-init="
                if (typeof L === 'undefined') {
                    const link = document.createElement('link');
                    link.rel = 'stylesheet';
                    link.href = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css';
                    document.head.appendChild(link);

                    const script = document.createElement('script');
                    script.src = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js';
                    script.onload = () => initMap();
                    document.head.appendChild(script);
                } else {
                    initMap();
                }
            "
        >
            <div
                x-ref="mapContainer"
                class="h-60 w-full rounded-lg border border-gray-200 dark:border-gray-700 sm:h-64 lg:h-72"
            ></div>

            <div class="pointer-events-none absolute bottom-3 right-3 z-[500] min-w-36 rounded-lg border border-gray-200 bg-white/95 p-3 text-xs shadow-lg dark:border-gray-700 dark:bg-gray-900/95">
                <p class="mb-2 font-semibold text-gray-900 dark:text-white">Wilayah Kecamatan</p>
                <ul class="grid gap-1.5">
                    <template x-for="district in districts" :key="district.id">
                        <li class="flex items-center gap-2 text-gray-700 dark:text-gray-200">
                            <span
                                class="size-2.5 shrink-0 rounded-sm"
                                :style="{ backgroundColor: district.color }"
                            ></span>
                            <span x-text="district.name"></span>
                        </li>
                    </template>
                </ul>
            </div>
        </div>
    </x-filament::section>

    <style>
        .peta-sebaran-map__tooltip {
            padding: 2px 6px;
            border: 0;
            border-radius: 4px;
            background: rgb(255 255 255 / 90%);
            box-shadow: none;
            color: #1f2937;
            font-size: 11px;
            font-weight: 600;
        }

        .peta-sebaran-map__tooltip::before {
            display: none;
        }

        .peta-sebaran-map__popup {
            display: grid;
            gap: 5px;
            color: #374151;
            font-size: 12px;
        }

        .peta-sebaran-map__popup strong {
            margin-bottom: 2px;
            color: #111827;
            font-size: 13px;
        }
    </style>
</x-filament-widgets::widget>