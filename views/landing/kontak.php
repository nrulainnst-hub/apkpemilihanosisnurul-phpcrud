<?php
/* HALAMAN KONTAK PANITIA E-VOTING OSIS NURUL */
?>

<style>
.kontak-page,.kontak-page *{box-sizing:border-box}
.kontak-page{width:100%;min-height:85vh;padding:65px 5% 75px;background:linear-gradient(180deg,#f2faff 0%,#fff 70%);color:#475569;font:400 15px/1.8 "Segoe UI",Arial,sans-serif;-webkit-font-smoothing:antialiased}
.kontak-container{width:100%;max-width:1150px;margin:0 auto}
.kontak-heading{margin-bottom:43px;text-align:center}
.kontak-heading h1{margin:0;color:#173b55;font:italic 600 clamp(32px,4.3vw,46px)/1.3 Georgia,"Times New Roman",serif;letter-spacing:-.5px;text-transform:lowercase}
.kontak-heading h1 span{color:#079bd3}
.kontak-heading:after{display:block;width:65px;height:4px;margin:22px auto 18px;border-radius:10px;background:linear-gradient(90deg,#0284c7,#22d3ee);content:""}
.kontak-heading p{max-width:700px;margin:0 auto;color:#718096;font:400 15px/1.9 Georgia,"Times New Roman",serif}
.kontak-grid{display:grid;grid-template-columns:minmax(0,5fr) minmax(0,7fr);gap:25px;align-items:stretch}
.kontak-card{min-width:0;padding:32px;border:1px solid #dceffa;border-radius:18px;background:#fff;box-shadow:0 8px 25px rgba(2,132,199,.055)}
.kontak-card h2{margin:0 0 15px;color:#173b55;font:italic 600 25px/1.4 Georgia,"Times New Roman",serif;text-transform:lowercase}
.kontak-card h2 span{color:#0284c7}
.kontak-description{margin:0 0 27px;color:#718096;font-size:13px;line-height:1.9}
.kontak-info-item{display:flex;align-items:flex-start;gap:13px;margin-bottom:23px}
.kontak-info-item:last-child{margin-bottom:0}
.kontak-info-icon{display:flex;width:45px;height:45px;flex-shrink:0;align-items:center;justify-content:center;border-radius:13px;background:#e5f7ff;color:#0284c7;font-size:18px}
.kontak-info-label{display:block;margin:0 0 3px;color:#718096;font-size:11px;font-weight:600;letter-spacing:.6px;text-transform:lowercase}
.kontak-info-value{display:block;color:#526579;font-size:13px;line-height:1.8;overflow-wrap:anywhere}
.kontak-notice{margin-top:27px;padding:13px 15px;border:1px solid #dceffa;border-radius:12px;background:#f0faff;color:#56748a;font-size:12px;line-height:1.8}
.kontak-map{width:100%;height:390px;overflow:hidden;border:1px solid #dceffa;border-radius:13px;background:#f0faff}
.kontak-map iframe{display:block;width:100%;height:100%;border:0}
.kontak-map-caption{display:flex;align-items:center;gap:9px;margin-top:15px;color:#718096;font-size:12px;line-height:1.7}
.kontak-map-caption i{color:#0284c7;font-size:15px}
@media(max-width:850px){.kontak-page{padding:50px 4% 60px}.kontak-grid{grid-template-columns:1fr;gap:22px}.kontak-card{padding:28px}.kontak-map{height:350px}}
@media(max-width:600px){.kontak-page{padding:40px 18px 45px}.kontak-heading{margin-bottom:30px}.kontak-heading p{font-size:14px}.kontak-card{padding:23px 20px}.kontak-card h2{font-size:22px}.kontak-map{height:300px}}
</style>

<div class="kontak-page">
    <div class="kontak-container">

        <header class="kontak-heading">
            <h1>hubungi <span>panitia pemilihan</span></h1>
            <p>
                butuh bantuan atau memiliki kendala saat menggunakan e-voting osis?
                lihat informasi kontak dan lokasi panitia di bawah ini.
            </p>
        </header>

        <div class="kontak-grid">

            <!-- INFORMASI KONTAK -->
            <section class="kontak-card">
                <h2>informasi <span>kontak</span></h2>

                <p class="kontak-description">
                    hubungi panitia untuk pertanyaan mengenai penggunaan aplikasi
                    dan pelaksanaan pemilihan osis.
                </p>

                <div class="kontak-info-item">
                    <div class="kontak-info-icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <div>
                        <span class="kontak-info-label">lokasi sekretariat</span>
                        <span class="kontak-info-value">
                           SMKN 1 karang baru.
                        </span>
                    </div>
                </div>

                <div class="kontak-info-item">
                    <div class="kontak-info-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div>
                        <span class="kontak-info-label">email panitia</span>
                        <span class="kontak-info-value">
                            @nrulainn.
                        </span>
                    </div>
                </div>

                <div class="kontak-info-item">
                    <div class="kontak-info-icon">
                        <i class="fab fa-whatsapp"></i>
                    </div>
                    <div>
                        <span class="kontak-info-label">nomor kontak</span>
                        <span class="kontak-info-value">
                           08133524376.
                        </span>
                    </div>
                </div>

                <div class="kontak-notice">
                    <i class="fas fa-info-circle"></i>
                    gunakan informasi kontak resmi sekolah untuk memperoleh bantuan yang tepat.
                </div>
            </section>

            <!-- GOOGLE MAPS -->
            <section class="kontak-card">
                <h2>lokasi <span>sekolah</span></h2>

                <p class="kontak-description">
                    temukan lokasi sekolah melalui peta berikut.
                </p>

                <div class="kontak-map">
                    <iframe
                        src="https://www.google.com/maps?q=SMKN+1+Karang+Baru&output=embed"
                        title="Lokasi SMKN 1 Karang Baru"
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        allowfullscreen>
                    </iframe>
                </div>

                <div class="kontak-map-caption">
                    <i class="fas fa-map-marked-alt"></i>
                    <span>peta lokasi sekolah melalui Google Maps.</span>
                </div>
            </section>

        </div>
    </div>
</div>