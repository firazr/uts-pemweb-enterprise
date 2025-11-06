<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Quiz PemWeb Enterprise – Soal 2</title>
<style>
  body{font-family:Arial, sans-serif; max-width:800px; margin:40px auto; padding:0 20px;
       background:#f9f9f9; color:#333}
  .gallery{display:flex; gap:10px; margin-bottom:25px}
  .gallery img{width:150px; height:120px; border:1px solid #ddd; border-radius:5px; cursor:pointer;
               box-shadow:0 2px 4px rgba(0,0,0,.05); transition:transform .2s ease}
  .gallery img:hover{transform:scale(1.05)}
  p{margin-top:0; margin-bottom:25px; text-align:justify; line-height:1.6}
  button{margin-right:8px; padding:8px 15px; border:none; border-radius:5px; background:#e0e0e0; cursor:pointer;
         transition:background-color .2s ease}
  button:hover{background:#d0d0d0}
  #keranjang{margin-top:25px; border:1px solid #ccc; background:#fff; border-radius:5px; min-height:100px;
             padding:10px; display:flex; flex-wrap:wrap; gap:8px}
  #keranjang img{width:100px; height:80px; margin:0; border:1px solid #eee; border-radius:4px; cursor:pointer;
                 box-shadow:0 1px 3px rgba(0,0,0,.1)}
  #status{margin-top:15px; font-size:14px; color:#555; font-style:italic}
  /* nav */
  .navwrap{display:flex; justify-content:space-between; align-items:center; margin:20px 0}
  .linkbtn{display:inline-block; text-decoration:none; background:#222; color:#fff; padding:8px 14px; border-radius:6px}
  .linkbtn.light{background:#e0e0e0; color:#222}
</style>
</head>
<body>

  <h2 style="text-align:center; margin-bottom:20px;">
    Firaz Rafi Nibras — 41523010112
  </h2>
  <div class="gallery">
      <img src="/thumbnails/flo1.jpg" alt="Flower 1">
      <img src="/thumbnails/flo2.jpg" alt="Flower 2">
      <img src="/thumbnails/flo3.jpg" alt="Flower 3">
  </div>

  <p id="text">
    Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.
    Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure
    dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non
    proident, sunt in culpa qui officia deserunt mollit anim id est laborum.
  </p>

  <button id="changeText">Change Text Color</button>
  <button id="changeBackground">Change Background Color</button>
  <div id="keranjang"></div>
  <p id="status">The flower basket currently contains 0 flowers.</p>

<script>
  const gallery = document.querySelectorAll('.gallery img');
  const keranjang = document.getElementById('keranjang');
  const status = document.getElementById('status');
  const text = document.getElementById('text');
  const btnText = document.getElementById('changeText');
  const btnBg = document.getElementById('changeBackground');

  let jumlahBunga = 0;

  gallery.forEach(img => {
    img.addEventListener('click', () => {
      const clone = img.cloneNode(true);
      clone.addEventListener('click', () => {
        clone.remove();
        jumlahBunga--;
        updateStatus();
      });
      keranjang.appendChild(clone);
      jumlahBunga++;
      updateStatus();
    });
  });

  btnText.addEventListener('click', () => {
    const warna = prompt("Enter text color (e.g., red, blue, green):");
    if (warna) text.style.color = warna;
  });

  btnBg.addEventListener('click', () => {
    const warna = prompt("Enter background color (e.g., yellow, lightblue):");
    if (warna) document.body.style.backgroundColor = warna;
  });

  function updateStatus() {
    status.textContent = `The flower basket currently contains ${jumlahBunga} flower${jumlahBunga !== 1 ? 's' : ''}.`;
  }
</script>

  <div class="navwrap">
    <a class="linkbtn light" href="/soal1">Prev (Soal 1)</a>
    <a class="linkbtn" href="/soal1">Next (Kembali ke Soal 1)</a>
  </div>

</body>
</html>
