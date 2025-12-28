@extends('client.layouts.master')

@section('title','آیپی چی')

@section('wrapper')
    <main class="px-3">
        <div class="container-fluid mt-5">

            {{-- IP HEADER --}}
            <div class="row justify-content-center mb-5">
                <div class="col-md-8 text-center">
                    <div class="ip-display-container p-4 rounded-4" style="background: rgba(255,255,255,0.05); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.1);">
                        <div class="d-flex align-items-center justify-content-center mb-3">
                            <i class="fas fa-network-wired me-3" style="font-size: 28px; color: #6ea8fe;"></i>
                            <h2 class="text-white mb-0">آیپی عمومی شما</h2>
                        </div>
                        <div class="d-flex align-items-center justify-content-center gap-3 mb-3 flex-wrap">
                            <div class="ip-address-box px-4 py-4 rounded-3 position-relative"
                                 style="background: linear-gradient(135deg, rgba(110,168,254,0.1), rgba(13,110,253,0.15));
                border: 1px solid rgba(110,168,254,0.3);">

                                <h1 class="clientIp text-white mb-0 fw-bold font-monospace text-center"
                                    id="clientIp"
                                    style="letter-spacing: 1px; font-size: 2.2rem; margin-top: 10px;">
                                    {{ $clientIp }}
                                </h1>

                                <button id="copyButton" class="btn btn-sm btn-outline-light position-absolute"
                                        style="top: 8px; left: 8px; padding: 4px 10px;"
                                        title="کپی آیپی">
                                    <i class="fas fa-copy me-1"></i>کپی
                                </button>
                            </div>
                        </div>

                        <script>
                            document.getElementById('copyButton').addEventListener('click', function() {
                                const ipText = document.getElementById('clientIp').innerText.trim();
                                navigator.clipboard.writeText(ipText).then(() => {
                                    const btn = this;
                                    const original = btn.innerHTML;
                                    btn.innerHTML = '<i class="fas fa-check me-1"></i>کپی شد!';
                                    btn.classList.remove('btn-outline-light');
                                    btn.classList.add('btn-success');

                                    setTimeout(() => {
                                        btn.innerHTML = original;
                                        btn.classList.remove('btn-success');
                                        btn.classList.add('btn-outline-light');
                                    }, 2000);
                                }).catch(err => {
                                    alert('خطا در کپی آیپی: ' + err);
                                });
                            });
                        </script>

                        <div class="d-flex justify-content-center gap-3 flex-wrap">
                        <span class="badge bg-primary px-3 py-2 fw-normal" style="font-size: 0.9rem;">
                            <i class="fas fa-wifi me-2"></i>IP عمومی
                        </span>
                            <span class="badge bg-gradient px-3 py-2 fw-normal" style="background: linear-gradient(135deg, #6f42c1, #d63384); font-size: 0.9rem;">
                            <i class="fas fa-code-branch me-2"></i>{{ str_contains($clientIp, ':') ? 'IPv6' : 'IPv4' }}
                        </span>
                            <span class="badge bg-success px-3 py-2 fw-normal" style="font-size: 0.9rem;">
                            <i class="fas fa-shield-alt me-2"></i>آنلاین
                        </span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row justify-content-center g-4">

                {{-- ENHANCED RAW DATA CARD --}}
                <div class="col-lg-12">
                    <div class="card glass-card border-0 shadow-lg"
                         style="border-radius: 25px; overflow: hidden; border: 1px solid rgba(255,255,255,0.1);
                    background: linear-gradient(145deg, rgba(13,110,253,0.05), rgba(110,168,254,0.08));
                    backdrop-filter: blur(15px);">

                        <div class="card-header border-0"
                             style="background: linear-gradient(90deg, rgba(110,168,254,0.3), transparent);">
                            <h5 class="mb-0 text-white d-flex align-items-center">
                                <i class="fas fa-database me-3" style="color: #6ea8fe;"></i>داده خام IP
                            </h5>
                        </div>

                        <div class="card-body p-4 text-white">
                            <p class="mb-4" style="font-size: 0.95rem; color: #cfd8dc;">
                                اطلاعات IP شما در قالبی جذاب و خوانا نمایش داده شده است:
                            </p>

                            <div class="row g-3">
                                @php
                                    $ipData = [
                                        'IP' => $clientIp,
                                        'کشور' => $countryName,
                                        'قاره' => $continentNameFa,
                                        'سرویس‌دهنده' => $autonomousSystemOrganization,
                                        'کلاس IP' => $prefix,
                                        'عرض جغرافیایی' => $latitude,
                                        'طول جغرافیایی' => $longitude
                                    ];
                                @endphp

                                @foreach($ipData as $key => $value)
                                    <div class="col-md-4">
                                        <div class="p-3 rounded-4"
                                             style="background: rgba(110,168,254,0.05);
                                        border-left: 4px solid #6ea8fe;
                                        backdrop-filter: blur(10px);
                                        transition: transform 0.3s, box-shadow 0.3s;
                                        cursor: default;">
                                            <div class="d-flex align-items-center mb-1">
                                                <i class="fas fa-circle me-2" style="font-size: 0.7rem; color: #20c997;"></i>
                                                <strong style="font-size: 0.85rem; color: #ffffff;">{{ $key }}</strong>
                                            </div>
                                            <div class="text-truncate" style="font-size: 0.95rem; color: #cfd8dc;">
                                                {{ $value }}
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <div class="mt-4 text-center">
                                <button class="btn btn-sm btn-outline-light" onclick="copyRawData()" style="transition: 0.3s;">
                                    <i class="fas fa-copy me-1"></i>کپی داده‌ها
                                </button>
                            </div>

                            <pre id="jsonOutput" class="p-3 mt-3 rounded"
                                 style="background: rgba(0,0,0,0.6); font-family: 'Fira Code', monospace; font-size: 0.85rem;
                            max-height: 250px; overflow-y: auto; border-left: 3px solid #20c997;">
{{ json_encode($ipData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}
                            </pre>
                        </div>
                    </div>
                </div>

                {{-- USER LOCATION MAP --}}
                <div class="col-lg-12 mt-4">
                    <div class="card glass-card border-0 shadow-lg"
                         style="border-radius: 25px; overflow: hidden; border: 1px solid rgba(255,255,255,0.1);
                         background: linear-gradient(145deg, rgba(13,110,253,0.05), rgba(110,168,254,0.08));
                         backdrop-filter: blur(15px);">
                        <div class="card-header border-0"
                             style="background: linear-gradient(90deg, rgba(110,168,254,0.3), transparent);">
                            <h5 class="mb-0 text-white d-flex align-items-center">
                                <i class="fas fa-map-marker-alt me-3" style="color: #6ea8fe;"></i>موقعیت تقریبی شما
                            </h5>
                        </div>
                        <div class="card-body p-0">
                            <div id="userMap" style="height: 350px; width: 100%;"></div>
                        </div>
                    </div>
                </div>

            </div>

            <script>
                function copyRawData() {
                    const data = {!! json_encode($ipData, JSON_UNESCAPED_UNICODE) !!};
                    const text = JSON.stringify(data, null, 2);
                    navigator.clipboard.writeText(text).then(() => {
                        alert('داده‌ها کپی شدند!');
                    }).catch(err => alert('خطا در کپی داده‌ها: ' + err));
                }
            </script>

            {{-- Leaflet.js Map --}}
            <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>
            <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
            <script>
                var map = L.map('userMap').setView([{{ $latitude }}, {{ $longitude }}], 10);

                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,
                    attribution: '© OpenStreetMap'
                }).addTo(map);

                L.marker([{{ $latitude }}, {{ $longitude }}]).addTo(map)
                    .bindPopup("موقعیت تقریبی شما")
                    .openPopup();
            </script>

        </div>
    </main>
@endsection