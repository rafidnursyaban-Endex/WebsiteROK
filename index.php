<?php include 'header.php'; ?>
<link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

<style>
  body {
    font-family: 'Poppins', sans-serif;
    background-color: #f5f5f5;
  }

  .hero {
    background: url('3b959897675e562433683b54f0a83f95.jpg') no-repeat center center/cover;
    color: white;
    text-align: center;
    padding: 120px 20px;
    position: relative;
  }

  .hero::after {
    content: "";
    position: absolute;
    top: 0; left: 0;
    width: 100%; height: 100%;
    background: rgba(0,0,0,0.5); /* efek gelap agar teks terbaca */
  }

  .hero-content {
    position: relative;
    z-index: 2;
  }

  .hero h1 {
    font-family: 'Cinzel', serif;
    font-size: 3rem;
  }

  .hero p {
    font-size: 1.2rem;
    margin-bottom: 20px;
  }

  .feature-card {
    border: none;
    border-radius: 15px;
    overflow: hidden;
    transition: transform 0.3s ease;
  }

  .feature-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.2);
  }
</style>

<!-- Hero Section -->
<div class="hero">
  <div class="hero-content">
    <h1>Selamat Datang di Rise of Kingdoms</h1>
    <p>Tempat berkumpulnya para pemain dan strategi terbaik!</p>
    <a href="tutorial.php" class="btn btn-warning btn-lg">Mulai Belajar</a>
  </div>
</div>

<!-- Features Section -->
<div class="container my-5">
  <div class="row text-center">
    <div class="col-md-4">
      <div class="card feature-card">
        <img src="Building_City_Hall_1_5.webp" class="card-img-top" alt="Kota">
        <div class="card-body">
          <h5 class="card-title">Bangun Kotamu</h5>
          <p class="card-text">Kembangkan sumber daya dan tingkatkan bangunan untuk memperkuat kerajaanmu.</p>
        </div>
      </div>
    </div>
    
    <div class="col-md-4">
      <div class="card feature-card">
        <img src="Rise-of-Kingdoms-alliance.jpg" class="card-img-top" alt="Alliance">
        <div class="card-body">
          <h5 class="card-title">Gabung Aliansi</h5>
          <p class="card-text">Bekerja sama dengan pemain lain untuk mendominasi peta dan memenangkan perang.</p>
        </div>
      </div>
    </div>
    
    <div class="col-md-4">
      <div class="card feature-card">
        <img src="Rise-Of-Kingdoms-Ancient-Egypt.avif" class="card-img-top" alt="Event">
        <div class="card-body">
          <h5 class="card-title">Ikuti Event</h5>
          <p class="card-text">Dapatkan hadiah eksklusif melalui event mingguan dan KvK.</p>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include 'footer.php'; ?>
