<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Input Keterlambatan Siswa</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>
*{box-sizing:border-box;font-family:'Poppins',sans-serif;} 
body{
    margin:0;
    background:#f4f4f5;
    padding:20px;
    color:#020617;
}

.card{
    max-width:1000px;
    margin:auto;
    background:white;
    border-radius:18px;
    box-shadow:0 20px 50px rgba(0,0,0,.08);
    overflow:hidden;
}

.header{
    padding:22px;
    text-align:center;
    border-bottom:1px solid #e5e7eb;
}

.form-area{padding:25px;}

label{
    font-weight:600;
    font-size:13px;
    display:block;
    margin-bottom:6px;
}

input,textarea,select{
    width:100%;
    padding:12px 14px;
    border-radius:10px;
    border:1px solid #e5e7eb;
    font-size:14px;
    background:#fafafa;
}

input:focus, textarea:focus, select:focus{
    outline:none;
    border-color:#020617;
    background:white;
}

.btn{
    background:#020617;
    color:white;
    border:none;
    padding:13px;
    border-radius:10px;
    width:100%;
    font-weight:600;
    cursor:pointer;
}

.btn:hover{opacity:.9;}

.search-result{
    background:white;
    border:1px solid #e5e7eb;
    border-radius:12px;
    margin-top:6px;
    max-height:220px;
    overflow:auto;
    display:none;
    position:relative;
    z-index:50;
}

.search-result div{
    padding:12px;
    border-bottom:1px solid #f1f1f1;
    cursor:pointer;
}

.search-result div:hover{
    background:#f4f4f5;
}

.not-found{
    padding:12px;
    text-align:center;
    color:#64748b;
    font-style:italic;
}

table{
    width:100%;
    border-collapse:collapse;
    margin-top:25px;
    font-size:13px;
}

th,td{
    padding:12px;
    border-bottom:1px solid #e5e7eb;
    text-align:left;
}

th{
    background:#fafafa;
    font-weight:600;
}

.badge{
    background:#020617;
    color:white;
    padding:4px 12px;
    border-radius:20px;
    font-size:11px;
}

@media(max-width:600px){
    .form-area{padding:18px;}
    th,td{font-size:12px;}
}
</style>
</head>
<body>

<div class="card">

<div class="header">
    <h2>INPUT KETERLAMBATAN SISWA</h2>
</div>

<div class="form-area">

@if(session('success'))
<div style="background:#020617;color:white;padding:12px;border-radius:10px;margin-bottom:15px;">
    {{ session('success') }}
</div>
@endif

<form action="{{ route('petugas.keterlambatan.store') }}" method="POST">
@csrf

<!-- GURU PIKET -->
<label>Guru Piket</label>
<select name="guru_piket" required>
    <option value="">-- Pilih Guru Piket --</option>
    <option value=""></option>
</select>

<br><br>

<label>Cari Siswa</label>
<input type="text" id="searchSiswa" placeholder="Klik lalu pilih nama siswa..." autocomplete="off">
<div class="search-result" id="resultSiswa"></div>

<input type="hidden" name="siswa_id" id="siswa_id">
<br>
<label>Kelas</label>
<input type="text" id="kelasView" readonly>
<br><br>
<label>Tanggal</label>
<input type="date" name="tanggal" required>
<br><br>
<label>Alasan Keterlambatan</label>
<textarea name="alasan" rows="3" required></textarea>
<br><br>
<button class="btn">SIMPAN DATA</button>
</form>

<h3 style="margin-top:40px;">RIWAYAT KETERLAMBATAN</h3>

<table>
<thead>
<tr>
    <th>No</th>
    <th>Tanggal</th>
    <th>Nama</th>
    <th>Kelas</th>
    <th>Alasan</th>
</tr>
</thead>
<tbody>
@foreach($riwayat as $i => $r)
<tr>
    <td>{{ $i+1 }}</td>
    <td>{{ $r->tanggal }}</td>
    <td>{{ $r->siswa->nama }}</td>
    <td><span class="badge">{{ $r->siswa->kelas->nama_kelas }}</span></td>
    <td>{{ $r->alasan }}</td>
</tr>
@endforeach
</tbody>
</table>

</div>
</div>

<script>
const searchInput = document.getElementById("searchSiswa");
const resultBox = document.getElementById("resultSiswa");
const kelasView = document.getElementById("kelasView");
const siswaIdInput = document.getElementById("siswa_id");

searchInput.addEventListener("focus", loadSiswa);
searchInput.addEventListener("input", loadSiswa);

function loadSiswa(){
    let val = searchInput.value.trim();

    fetch(`/petugas/searchSiswa?q=${val}`)
        .then(res => res.json())
        .then(data => {

            resultBox.innerHTML = "";

            if(data.length === 0){
                resultBox.innerHTML = `<div class="not-found">Tidak ada nama siswa tersebut</div>`;
                resultBox.style.display = "block";
                return;
            }

            data.forEach(s => {

                // 🔥 AMBIL NAMA KELAS DARI SEMUA KEMUNGKINAN STRUKTUR JSON
                let namaKelas = "";

                if(s.kelas && s.kelas.nama_kelas){
                    namaKelas = s.kelas.nama_kelas;
                }else if(s.nama_kelas){
                    namaKelas = s.nama_kelas;
                }else if(s.kelas_siswa){
                    namaKelas = s.kelas_siswa;
                }else{
                    namaKelas = "(Kelas tidak ditemukan)";
                }

                let div = document.createElement("div");

                div.innerHTML = `
                    <b>${s.nama}</b><br>
                    <small style="color:#64748b">Kelas: ${namaKelas}</small>
                `;

                div.onclick = function(){
                    searchInput.value = s.nama;
                    kelasView.value = namaKelas; // ✅ PASTI KEISI
                    siswaIdInput.value = s.id;
                    resultBox.style.display = "none";
                };

                resultBox.appendChild(div);
            });

            resultBox.style.display = "block";
        });
}

document.addEventListener("click", function(e){
    if(!searchInput.contains(e.target) && !resultBox.contains(e.target)){
        resultBox.style.display = "none";
    }
});
</script>


</body>
</html>
