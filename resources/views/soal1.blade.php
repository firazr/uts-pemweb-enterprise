<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Soal 1 – Layout Bootstrap</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    :root{
      --header:#f68c3a;      /* warna oranye */
      --panel:#fde6db;       /* peach muda */
      --divider:#ffffff;     /* garis pemisah putih */
      --text:#2b2b2b;
    }
    body{background:#fff;color:var(--text)}
    .box{background:var(--panel); border:1px solid var(--divider); border-radius:.25rem;}
    .label{font-weight:700}
    .sub{color:#3b3b3b}
    .blinkable{animation:blinker 1s steps(1) infinite}
    @keyframes blinker{50%{opacity:0}}
  </style>
</head>
<body>
  <div class="container my-4 my-md-5">
    <!-- Langsung bagian nama dan alamat dengan background oranye -->
    <div class="row g-0 mb-3">
      <div class="col-12">
        <div class="p-3 rounded" style="background:var(--header);">
          <form id="frmIdentitas" class="row g-2 align-items-end">
            <div class="col-md-4">
              <label class="form-label text-dark fw-bold">Nama</label>
              <input type="text" class="form-control" id="inpNama" placeholder="Tulis nama" required>
            </div>
            <div class="col-md-6">
              <label class="form-label text-dark fw-bold">Alamat</label>
              <input type="text" class="form-control" id="inpAlamat" placeholder="Tulis alamat" required>
            </div>
            <div class="col-md-2 d-grid">
              <button class="btn btn-dark" type="submit">Simpan</button>
            </div>
          </form>
          <div class="mt-3 small fw-bold text-dark">
            <span>Preview:</span>
            <span id="previewText" class="ms-1">(belum diisi)</span>
          </div>
        </div>
      </div>
    </div>

    <!-- Row 2: 2 kolom -->
    <div class="row g-0 mb-2">
      <div class="col-md-6 pe-md-1 mb-2 mb-md-0">
        <div class="box p-3 h-100">
          <div class="label mb-2">Second frame</div>
          <div class="sub">Bulleted list of qualifications</div>
          <ul id="qualList" class="mt-2 mb-3">
            <li>Disiplin</li>
            <li>Komunikatif</li>
            <li>Mampu bekerja tim</li>
          </ul>
          <div class="input-group input-group-sm">
            <input id="inpQual" type="text" class="form-control" placeholder="Tambah poin">
            <button id="btnAddQual" class="btn btn-dark" type="button">Tambah</button>
          </div>
        </div>
      </div>
      <div class="col-md-6 ps-md-1">
        <div class="box p-3 h-100">
          <div class="label mb-2">Third frame</div>
          <div class="sub">Links to favourite sites</div>
          <ul id="favList" class="mt-2 mb-3">
            <li><a href="https://getbootstrap.com" target="_blank">Bootstrap</a></li>
            <li><a href="https://laravel.com/docs" target="_blank">Laravel Docs</a></li>
            <li><a href="https://laracasts.com" target="_blank">Laracasts</a></li>
          </ul>
          <div class="row g-2">
            <div class="col-7"><input id="linkTitle" type="text" class="form-control form-control-sm" placeholder="Judul tautan"></div>
            <div class="col-5"><input id="linkUrl" type="url" class="form-control form-control-sm" placeholder="https://..."></div>
            <div class="col-12 d-grid"><button id="btnAddLink" class="btn btn-dark btn-sm" type="button">Tambah Link</button></div>
          </div>
        </div>
      </div>
    </div>

    <!-- Row 3: 3 kolom -->
    <div class="row g-0">
      <div class="col-md-4 pe-md-1 mb-2 mb-md-0">
        <div class="box p-3 h-100">
          <div class="label mb-2">Fourth frame</div>
          <div class="sub">Scrolling message</div>
          <div class="mt-2">
            <marquee id="mq" class="py-1">Selamat datang</marquee>
            <div class="input-group input-group-sm mt-2">
              <input id="mqText" type="text" class="form-control" placeholder="Ubah pesan ticker">
              <button id="btnMq" class="btn btn-dark" type="button">Ubah</button>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-4 px-md-1 mb-2 mb-md-0">
        <div class="box p-3 h-100">
          <div class="label mb-2">Fifth frame</div>
          <div class="sub">Blinking reminders</div>
          <ul id="remList" class="mt-2">
            <li class="blinkable">Kumpulkan tugas jam 12.45</li>
            <li class="blinkable">Push ke GitHub</li>
          </ul>
          <div class="d-flex gap-2 align-items-center mt-2">
            <input id="remText" type="text" class="form-control form-control-sm" placeholder="Tambah pengingat">
            <button id="btnAddRem" class="btn btn-dark btn-sm" type="button">Tambah</button>
            <button id="btnToggleBlink" class="btn btn-outline-dark btn-sm" type="button">Toggle Blink</button>
          </div>
        </div>
      </div>
      <div class="col-md-4 ps-md-1">
        <div class="box p-3 h-100">
          <div class="label mb-2">Sixth frame</div>
          <div class="sub">Image</div>
          <div class="mt-2 text-center">
            <img id="imgPreview" src="https://images.unsplash.com/photo-1524169358666-79f22534bc6e?q=80&w=600&auto=format&fit=crop" class="img-fluid rounded mb-2" alt="preview">
            <input id="imgFile" type="file" accept="image/*" class="form-control form-control-sm">
          </div>
        </div>
      </div>
    </div>
    <!-- Prev/Next navigation -->
    <div class="d-flex justify-content-between align-items-center mt-3">
      <a class="btn btn-outline-secondary disabled" aria-disabled="true">Prev (Soal 1)</a>
      <a class="btn btn-dark" href="/soal2">Next (Soal 2)</a>
    </div>
  </div>

  <script>
    const frm = document.getElementById('frmIdentitas');
    const preview = document.getElementById('previewText');
    frm.addEventListener('submit', (e)=>{
      e.preventDefault();
      const nama = document.getElementById('inpNama').value.trim();
      const alamat = document.getElementById('inpAlamat').value.trim();
      preview.textContent = nama && alamat ? `${nama} — ${alamat}` : '(belum diisi)';
      frm.reset();
    });

    document.getElementById('btnAddQual').onclick = ()=>{
      const val = document.getElementById('inpQual').value.trim();
      if(!val) return;
      const li = document.createElement('li');
      li.textContent = val;
      document.getElementById('qualList').appendChild(li);
      document.getElementById('inpQual').value = '';
    };

    document.getElementById('btnAddLink').onclick = ()=>{
      const t = document.getElementById('linkTitle').value.trim();
      const u = document.getElementById('linkUrl').value.trim();
      if(!t || !u) return;
      const li = document.createElement('li');
      const a = document.createElement('a');
      a.href = u; a.target = '_blank'; a.textContent = t;
      li.appendChild(a);
      document.getElementById('favList').appendChild(li);
      document.getElementById('linkTitle').value='';
      document.getElementById('linkUrl').value='';
    };

    document.getElementById('btnMq').onclick = ()=>{
      const t = document.getElementById('mqText').value.trim();
      if(t) document.getElementById('mq').textContent = t;
    };

    let blinking = true;
    document.getElementById('btnToggleBlink').onclick = ()=>{
      blinking = !blinking;
      document.querySelectorAll('.blinkable').forEach(el=>{
        el.style.animation = blinking ? 'blinker 1s steps(1) infinite' : 'none';
      });
    };

    document.getElementById('btnAddRem').onclick = ()=>{
      const t = document.getElementById('remText').value.trim();
      if(!t) return;
      const li = document.createElement('li');
      li.className = 'blinkable';
      li.textContent = t;
      li.style.animation = 'blinker 1s steps(1) infinite';
      document.getElementById('remList').appendChild(li);
      document.getElementById('remText').value='';
    };

    document.getElementById('imgFile').addEventListener('change', (e)=>{
      const file = e.target.files?.[0];
      if(!file) return;
      const reader = new FileReader();
      reader.onload = ev => {
        document.getElementById('imgPreview').src = ev.target.result;
      };
      reader.readAsDataURL(file);
    });
  </script>
</body>
</html>