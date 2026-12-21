@if ($galeri->details->isNotEmpty())
    @php
        $carouselId = 'galeri-carousel-'.$galeri->id;
    @endphp

    <div class="gallery-viewer">
        <div id="{{ $carouselId }}" class="carousel slide" data-bs-interval="false" aria-roledescription="carousel">
            <div class="carousel-inner bg-light">
                @foreach ($galeri->details as $detail)
                    <div class="carousel-item {{ $loop->first ? 'active' : '' }}">
                        <a href="{{ app(\App\Support\PublicFileStorage::class)->url($detail->foto) }}" target="_blank" rel="noopener"
                            aria-label="Buka foto {{ $loop->iteration }} dalam ukuran asli">
                            <img src="{{ app(\App\Support\PublicFileStorage::class)->url($detail->foto) }}"
                                alt="Foto {{ $galeri->judul }} {{ $loop->iteration }}"
                                class="d-block w-100"
                                style="height: 70vh; max-height: 760px; min-height: 320px; object-fit: contain;">
                        </a>
                    </div>
                @endforeach
            </div>

            @if ($galeri->details->count() > 1)
                <button class="carousel-control-prev" type="button" data-bs-target="#{{ $carouselId }}"
                    data-bs-slide="prev" aria-label="Foto sebelumnya">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#{{ $carouselId }}"
                    data-bs-slide="next" aria-label="Foto berikutnya">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                </button>
            @endif
        </div>

        <div class="d-flex flex-wrap justify-content-center gap-2 mt-3" aria-label="Pilih foto galeri">
            @foreach ($galeri->details as $detail)
                <button type="button"
                    class="gallery-thumbnail btn p-0 border border-2 {{ $loop->first ? 'border-primary' : 'border-light' }}"
                    data-bs-target="#{{ $carouselId }}" data-bs-slide-to="{{ $loop->index }}"
                    aria-label="Tampilkan foto {{ $loop->iteration }}"
                    aria-current="{{ $loop->first ? 'true' : 'false' }}">
                    <img src="{{ app(\App\Support\PublicFileStorage::class)->url($detail->foto) }}" alt=""
                        style="width: 96px; height: 68px; object-fit: cover;">
                </button>
            @endforeach
        </div>
    </div>

    <script>
        (function () {
            const carousel = document.getElementById(@json($carouselId));
            const thumbnails = carousel.parentElement.querySelectorAll('.gallery-thumbnail');

            carousel.addEventListener('slide.bs.carousel', function (event) {
                thumbnails.forEach(function (thumbnail, index) {
                    const isActive = index === event.to;

                    thumbnail.classList.toggle('border-primary', isActive);
                    thumbnail.classList.toggle('border-light', !isActive);
                    thumbnail.setAttribute('aria-current', isActive ? 'true' : 'false');
                });
            });
        })();
    </script>
@else
    <p class="text-muted">Belum ada foto di galeri ini.</p>
@endif
