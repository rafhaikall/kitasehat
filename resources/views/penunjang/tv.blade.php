<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>KitaSehat - Layar Antrean</title>
<style>
body{margin:0;font-family:"Segoe UI",sans-serif;background:#f3f7f6;color:#17302c}
header{background:#0b5d52;color:#fff;padding:14px 24px;display:flex;gap:16px;flex-wrap:wrap;align-items:center}
header div{margin-left:auto;display:flex;gap:10px;align-items:center}
button{font:inherit;padding:6px 10px;border:1px solid #fff;border-radius:4px;background:transparent;color:#fff;cursor:pointer}
main{max-width:1000px;margin:auto;padding:24px}
.utama{background:#fff;padding:20px;margin-bottom:20px;display:flex;justify-content:space-between;flex-wrap:wrap;gap:12px}
.nomor{font-size:3rem;font-weight:700;color:#0b5d52;line-height:1}
.tabel{overflow-x:auto;background:#fff;margin-bottom:20px}
table{border-collapse:collapse;width:100%}
th,td{text-align:left;padding:12px;border-bottom:1px solid #dbe7e4}
.besar{font-size:1.3rem;font-weight:700;color:#0b5d52}
</style>
</head>
<body>
<header>
  <strong>Antrean KitaSehat</strong>
  <span>{{ $snapshot['tanggal'] }}</span>
  <div>
    <button id="btnSuara" type="button">Aktifkan suara</button>
    <span id="jam">{{ $snapshot['updated_at'] }}</span>
  </div>
</header>
<main>
  <div class="utama" aria-live="polite">
    <div>
      <div>Panggilan terbaru</div>
      <div class="nomor" id="spot-num">{{ $snapshot['latest_call']['nomor'] ?? '-' }}</div>
      <div id="spot-pasien">{{ $snapshot['latest_call']['pasien'] ?? 'Belum ada panggilan' }}</div>
    </div>
    <div>
      <div>Tujuan</div>
      <div class="besar" id="spot-dest">{{ $snapshot['latest_call']['tujuan'] ?? '-' }}</div>
      <div id="spot-time">{{ $snapshot['latest_call']['waktu'] ?? '' }}</div>
    </div>
  </div>

  <div class="tabel"><table>
    <tr><th>Poli</th><th>Dipanggil</th><th>Pasien</th><th>Menunggu</th></tr>
    <tbody id="poli-body">
      @foreach ($snapshot['polis'] as $p)
        <tr>
          <td>{{ $p['nama_poli'] }}</td>
          <td class="besar">{{ $p['nomor'] }}</td>
          <td>{{ $p['pasien'] ?? '-' }}</td>
          <td>{{ $p['menunggu'] }}</td>
        </tr>
      @endforeach
    </tbody>
  </table></div>

  <div class="tabel"><table>
    <tr><th>Apotek</th><th>Dipanggil</th><th>Pasien</th><th>Diracik</th></tr>
    <tr>
      <td>Loket apotek</td>
      <td class="besar" id="apt-num">{{ $snapshot['apotek']['nomor'] }}</td>
      <td id="apt-pasien">{{ $snapshot['apotek']['pasien'] ?? '-' }}</td>
      <td id="apt-racik">{{ $snapshot['apotek']['jumlah_racik'] }}</td>
    </tr>
    <tr><th>Laboratorium</th><td colspan="3" id="lab-count">{{ $snapshot['jumlah_lab'] }} pasien</td></tr>
  </table></div>
</main>
<script>
const url = @json(route('penunjang.tv.data'));
let suaraAktif = false;
let lastKey = @json($snapshot['latest_call']['key'] ?? null);
const btn = document.getElementById('btnSuara');

function bicara(teks) {
  if (!('speechSynthesis' in window)) return;
  speechSynthesis.cancel();
  const u = new SpeechSynthesisUtterance(teks);
  u.lang = 'id-ID';
  u.rate = 0.9;
  speechSynthesis.speak(u);
}

btn.addEventListener('click', () => {
  suaraAktif = !suaraAktif;
  btn.textContent = suaraAktif ? 'Suara aktif' : 'Aktifkan suara';
  if (suaraAktif) bicara('Suara panggilan aktif.');
});

setInterval(() => {
  const n = new Date();
  document.getElementById('jam').textContent = n.toTimeString().slice(0, 8);
}, 1000);

function esc(s) {
  const d = document.createElement('div');
  d.textContent = s ?? '';
  return d.innerHTML;
}

async function muat() {
  try {
    const r = await fetch(url, { headers: { Accept: 'application/json' } });
    if (!r.ok) return;
    const d = await r.json();
    document.getElementById('poli-body').innerHTML = d.polis.map(p =>
      `<tr><td>${esc(p.nama_poli)}</td><td class="besar">${esc(p.nomor)}</td><td>${esc(p.pasien || '-')}</td><td>${Number(p.menunggu)}</td></tr>`
    ).join('');
    document.getElementById('apt-num').textContent = d.apotek.nomor;
    document.getElementById('apt-pasien').textContent = d.apotek.pasien || '-';
    document.getElementById('apt-racik').textContent = d.apotek.jumlah_racik;
    document.getElementById('lab-count').textContent = `${d.jumlah_lab} pasien`;
    if (d.latest_call) {
      document.getElementById('spot-num').textContent = d.latest_call.nomor;
      document.getElementById('spot-pasien').textContent = d.latest_call.pasien || '-';
      document.getElementById('spot-dest').textContent = d.latest_call.tujuan;
      document.getElementById('spot-time').textContent = d.latest_call.waktu;
      if (d.latest_call.key !== lastKey) {
        lastKey = d.latest_call.key;
        if (suaraAktif) bicara(`Nomor antrean ${d.latest_call.nomor_ucap}, silakan menuju ${d.latest_call.tujuan}.`);
      }
    }
  } catch (e) {}
}
setInterval(muat, 4000);
</script>
</body>
</html>
