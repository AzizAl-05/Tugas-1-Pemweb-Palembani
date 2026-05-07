<div class="card card-custom border-0 shadow-sm" style="border-radius: 20px; overflow: hidden;">
    <div class="d-flex flex-column flex-md-row align-items-stretch">
        
        <div class="p-4 d-flex flex-column justify-content-center align-items-center" style="background: var(--olive); width: 100%; max-width: 380px; min-height: 450px;">
            <div class="position-relative">
                <div class="rounded-circle p-2 shadow" style="background: rgba(255,255,255,0.15); border: 1px solid rgba(255,255,255,0.2);">
                    <img src="img/profile.png" 
                         alt="Abdul Aziz" 
                         class="rounded-circle shadow-sm" 
                         style="width: 220px; height: 220px; object-fit: cover; border: 4px solid var(--white); display: block;">
                </div>
                <div class="mt-4 text-center">
                    <span class="badge rounded-pill bg-white text-success px-3 py-2 shadow-sm fw-bold border" style="font-size: 0.65rem; letter-spacing: 1px;">
                        <i class="bi bi-circle-fill me-1" style="font-size: 0.5rem;"></i> AVAILABLE FOR HIRE
                    </span>
                </div>
            </div>
        </div>

        <div class="p-4 p-lg-5 bg-white flex-grow-1 d-flex flex-column justify-content-between">
            <div>
                <div class="mb-3">
                    <h2 class="fw-bold mb-1" style="font-family:'Playfair Display',serif; color:var(--brown); font-size: 2rem;">
                        Hi, I'm <span style="color:var(--olive)">Abdul Aziz Al Palembani</span>
                    </h2>
                    <p class="text-amber fw-bold small text-uppercase tracking-widest" style="font-size: 0.75rem;">Web Developer & BI Developer Enthusiast</p>
                </div>

                <p class="mb-4 text-muted" style="font-size:0.95rem; line-height:1.7; text-align: justify;">
                    Saya adalah mahasiswa Teknik Informatika di STT Terpadu Nurul Fikri yang memiliki passion tinggi dalam dunia pengembangan perangkat lunak. 
                    Berfokus pada ekosistem <strong>PHP dan Laravel</strong>, saya berpengalaman dalam mentransformasi ide kompleks menjadi aplikasi web yang responsif. 
                    Saya juga mendalami manajemen basis data (SQL) untuk mendukung langkah saya menjadi seorang Business Intelligence Developer yang handal.
                </p>

                <div class="d-flex gap-2 mb-4">
                    <div class="skill-badge-mini" title="PHP"><i class="bi bi-filetype-php" style="color:#777BB4"></i></div>
                    <div class="skill-badge-mini" title="Laravel"><i class="bi bi-box-fill" style="color:#FF2D20"></i></div>
                    <div class="skill-badge-mini" title="MySQL"><i class="bi bi-database-fill" style="color:#00758F"></i></div>
                    <div class="skill-badge-mini" title="Git"><i class="bi bi-git" style="color:#F1502F"></i></div>
                </div>
            </div>

            <div class="row g-2 mt-auto">
                <div class="col-6">
                    <a href="index.php?page=contact" class="btn btn-gold w-100 py-3 fw-bold d-flex align-items-center justify-content-center">
                        Contact Me<i class="bi bi-arrow-right small ms-2"></i>
                    </a>
                </div>
                <div class="col-6">
                    <a href="index.php?page=about" class="btn btn-outline-custom w-100 py-3 fw-bold d-flex align-items-center justify-content-center">
                        About Me<i class="bi bi-person-fill small ms-2"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.skill-badge-mini {
    width: 42px;
    height: 42px;
    background: #faf6f0;
    border: 1px solid #ddd0bb;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.3rem;
    transition: 0.2s;
}

.skill-badge-mini:hover {
    transform: translateY(-3px);
    background: white;
    box-shadow: 0 5px 12px rgba(0,0,0,0.06);
}

.btn-gold { 
    background: #c8963a; 
    color: white; 
    border: none; 
    border-radius: 12px;
    font-size: 0.9rem;
    box-shadow: 0 4px 10px rgba(200, 150, 58, 0.2);
}

.btn-outline-custom { 
    color: #5c6b4a; 
    border: 2px solid #ddd0bb; 
    border-radius: 12px;
    background: white;
    font-size: 0.9rem;
}

.btn-gold:hover, .btn-outline-custom:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 15px rgba(0,0,0,0.1);
}
</style>