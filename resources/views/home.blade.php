<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Galeri Foto Random Stylish</title>
<section class="hero-section">
            <div class="container">
                <h1 class="display-6 mb-2">{{$username}}</h1>
                <p class="lead mb-0">{{$last_login}}</p>
            </div>
</section>
<style>
  @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap');

  body {
    font-family: 'Poppins', sans-serif;
    margin: 0;
    background: linear-gradient(135deg, #6a11cb 0%, #2575fc 50%, #ff6a00 100%);
    color: #fff;
    min-height: 100vh;
    display: flex;
    flex-direction: column;
  }
  header {
    padding: 2rem;
    text-align: center;
    font-size: 2.8rem;
    font-weight: 600;
    color: #fff;
    text-shadow: 0 0 20px rgba(255 255 255 / 0.6);
  }
  #btnReload {
    display: block;
    margin: 0 auto 2rem auto;
    padding: 0.8rem 2.5rem;
    font-weight: 700;
    background: linear-gradient(45deg, #ff6a00, #ee0979, #6a11cb);
    background-size: 300% 300%;
    color: #fff;
    border: none;
    border-radius: 30px;
    cursor: pointer;
    box-shadow: 0 6px 20px rgba(255 106 0, 0.6);
    transition: background-position 3s ease, box-shadow 0.3s ease, transform 0.2s ease;
  }
  #btnReload:hover {
    background-position: 100% 0;
    box-shadow: 0 10px 30px rgba(255 106 0, 0.8);
    transform: scale(1.1);
  }
  .gallery {
    max-width: 1200px;
    margin: 0 auto 3rem auto;
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
    gap: 2rem;
    padding: 0 1rem;
  }
  .gallery-item {
    position: relative;
    border-radius: 50%;
    overflow: hidden;
    cursor: pointer;
    filter: drop-shadow(0 6px 12px rgba(255 106 0, 0.7));
    animation: fadeInUp 0.6s ease forwards;
    opacity: 0;
    transform: translateY(20px);
    background: radial-gradient(circle at center, #fff4 30%, transparent 70%);
  }
  .gallery-item img {
    width: 160px;
    height: 160px;
    object-fit: cover;
    border-radius: 50%;
    transition: transform 0.4s ease, filter 0.4s ease;
  }
  .gallery-item:hover img {
    transform: scale(1.15);
    filter: drop-shadow(0 0 15px #ff6a00cc);
  }
  .caption {
    position: absolute;
    bottom: 10px;
    left: 50%;
    transform: translateX(-50%);
    background: rgba(20, 20, 20, 0.7);
    padding: 6px 16px;
    border-radius: 25px;
    font-weight: 700;
    color: #fff;
    font-size: 0.9rem;
    opacity: 0;
    transition: opacity 0.4s ease;
    pointer-events: none;
    user-select: none;
    text-shadow: 0 0 4px rgba(0,0,0,0.8);
  }
  .gallery-item:hover .caption {
    opacity: 1;
  }
  footer {
    text-align: center;
    padding: 1rem;
    background: rgba(0,0,0,0.25);
    color: #fff;
    font-weight: 700;
    font-size: 0.9rem;
    margin-top: auto;
    text-shadow: 0 0 8px rgba(0,0,0,0.5);
  }

  @keyframes fadeInUp {
    to {
      opacity: 1;
      transform: translateY(0);
    }
  }
</style>
</head>
<body>

<header>Galeri Foto Random Stylish</header>

<button id="btnReload" aria-label="Reload gambar">🔄 Muat Ulang Gambar</button>

<section class="gallery" id="gallery">
  <!-- Gambar muncul di sini -->
</section>

<footer>© 2025 Galeri Foto Stylish. All rights reserved.</footer>

<script>
  const gallery = document.getElementById('gallery');
  const btnReload = document.getElementById('btnReload');
  const count = 12; // jumlah gambar

  const captions = [
    "Indah", "Menawan", "Epic", "Alami", "Menyegarkan",
    "Magis", "Damai", "Eksotis", "Mempesona", "Unik",
    "Cerah", "Misterius"
  ];

  function loadImages() {
    gallery.innerHTML = ''; // clear dulu
    for(let i=0; i < count; i++) {
      const div = document.createElement('div');
      div.className = 'gallery-item';
      div.style.animationDelay = `${i * 0.1}s`;

      const img = document.createElement('img');
      img.src = `https://source.unsplash.com/random/160x160?sig=${Date.now() + i}`;
      img.alt = 'Foto Random';

      const cap = document.createElement('div');
      cap.className = 'caption';
      cap.textContent = captions[i % captions.length];

      div.appendChild(img);
      div.appendChild(cap);
      gallery.appendChild(div);
    }
  }

  btnReload.addEventListener('click', () => {
    btnReload.disabled = true;
    btnReload.textContent = 'Memuat...';
    setTimeout(() => {
      loadImages();
      btnReload.textContent = '🔄 Muat Ulang Gambar';
      btnReload.disabled = false;
    }, 1000);
  });

  loadImages();
</script>

</body>
</html>
