document.addEventListener("DOMContentLoaded", function () {
    const sectionWrapper = document.getElementById("custom-bootstrap-section");

    // Pastikan elemen ada sebelum lanjut
    if (!sectionWrapper) return;

    // Buat Shadow DOM agar Bootstrap hanya aktif di dalamnya
    const shadowRoot = sectionWrapper.attachShadow({ mode: "open" });

    // Tambahkan Bootstrap 5 ke dalam Shadow DOM
    const bootstrapCss = document.createElement("link");
    bootstrapCss.rel = "stylesheet";
    bootstrapCss.href = "https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css";

    const bootstrapJs = document.createElement("script");
    bootstrapJs.src = "https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js";
    bootstrapJs.defer = true;

    // Tambahkan style khusus agar tidak bentrok dengan global styles
    const customStyle = document.createElement("style");
    customStyle.textContent = `
        .btn { font-size: 14px; padding: 10px 20px; }
        .carousel { max-width: 100%; }
        .card { border-radius: 10px; }
    `;

    // Masukkan semua elemen ke dalam Shadow DOM
    shadowRoot.appendChild(bootstrapCss);
    shadowRoot.appendChild(bootstrapJs);
    shadowRoot.appendChild(customStyle);

    // Tambahkan konten section ke dalam Shadow DOM
    shadowRoot.innerHTML += `
        <section class="section section-no-background m-none">
            <div class="container">
                <!-- Galeri Video -->
                <div class="row">
                    <div class="col-lg-6 col-md-6 col-sm-12">
                        <h2 class="text-center mb-4" style="font-weight: bold; color:rgb(22, 24, 26);">
                            Video Informasi <i class="fas fa-video"></i>
                        </h2>
                        <div class="text-center mb-3">
                            <iframe width="100%" height="350" src="https://www.youtube.com/embed/YOUR_VIDEO_ID" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>

                            <a href="playlist" class="btn btn-primary btn-lg mt-3 d-inline-flex align-items-center justify-content-center" style="border-radius: 50px; background: linear-gradient(45deg,rgb(88, 184, 155),rgb(41, 125, 72)); color: #fff; text-transform: uppercase;">
                                <i class="fas fa-play-circle me-2"></i> Lihat Video Lainnya
                            </a>
                        </div>
                    </div>

                    <!-- Infografis -->
                    <div class="col-lg-6 col-md-6 col-sm-12">
                        <h2 class="text-center mb-4" style="font-weight: bold; color:rgb(15, 18, 23);">
                            Infografis <i class="fas fa-image"></i>
                        </h2>
                        <div id="infografisCarousel" class="carousel slide" data-bs-ride="carousel">
                            <div class="carousel-inner">
                                <div class="carousel-item active">
                                    <div class="row justify-content-center">
                                        <div class="col-md-6">
                                            <div class="card shadow-sm border-0 mb-3">
                                                <img src="https://via.placeholder.com/300" alt="Infografis 1" class="card-img-top" style="object-fit: cover; height: 250px;">
                                                <div class="card-body text-center">
                                                    <h5 class="card-title mb-2">HACKER VS CRACKER</h5>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="card shadow-sm border-0 mb-3">
                                                <img src="https://via.placeholder.com/300" alt="Infografis 2" class="card-img-top" style="object-fit: cover; height: 250px;">
                                                <div class="card-body text-center">
                                                    <h5 class="card-title mb-2">SERING MENDENGAR DE JAVU?</h5>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="carousel-item">
                                    <div class="row justify-content-center">
                                        <div class="col-md-6">
                                            <div class="card shadow-sm border-0 mb-3">
                                                <img src="https://via.placeholder.com/300" alt="Infografis 3" class="card-img-top" style="object-fit: cover; height: 250px;">
                                                <div class="card-body text-center">
                                                    <h5 class="card-title mb-2">Infografis Lainnya</h5>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Carousel Controls -->
                            <div class="text-center mt-4">
                                <button class="btn btn-primary btn-lg me-2" type="button" data-bs-target="#infografisCarousel" data-bs-slide="prev">
                                    <i class="fas fa-arrow-left"></i> Sebelumnya
                                </button>
                                <button class="btn btn-primary btn-lg" type="button" data-bs-target="#infografisCarousel" data-bs-slide="next">
                                    Berikutnya <i class="fas fa-arrow-right"></i>
                                </button>
                            </div>
                            <div class="text-center mt-4">
                                <a href="#" class="btn btn-outline-primary btn-lg">
                                    <i class="fas fa-image"></i> Infografis Lainnya
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    `;
});
