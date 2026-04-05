@extends('layouts.app')

@section('title','Data Siswa')

@section('css')
<style>
*{
    font-family:'Poppins',sans-serif;
}

/* ===== WRAPPER ===== */
.table-wrapper{
    background:#fff;
    padding:24px;
    border-radius:14px;
    box-shadow:0 10px 30px rgba(0,0,0,.08);
}

/* ===== HEADER ===== */
.header-section{
    display:flex;
    justify-content:space-between;
    align-items:center;
    margin-bottom:20px;
}

.header-left{
    display:flex;
    align-items:center;
    gap:12px;
}

.toggle-btn{
    border:1px solid #cbd5e1;
    background:#fff;
    padding:6px 10px;
    border-radius:8px;
    cursor:pointer;
}

.header-section h4{
    font-weight:700;
    color:#0f172a;
    margin:0;
}

/* ===== TABLE ===== */
table{
    width:100%;
    border-collapse:separate;
    border-spacing:0;
    border:1px solid #e5e7eb;
}

th,td{
    border:1px solid #e5e7eb;
    padding:12px;
    text-align:center;
    vertical-align:middle;
}

th{
    background:#0f172a;
    color:#fff;
    font-weight:600;
}

tbody tr:hover{
    background:#f1f5f9;
}

td:nth-child(2),
td:nth-child(3){
    text-align:left;
}

/* ===== BADGE ===== */
.badge{
    padding:6px 14px;
    border-radius:20px;
}

/* ===== MODAL ===== */
.modal-custom{
    position:fixed;
    inset:0;
    background:rgba(0,0,0,.5);
    display:none;
    align-items:center;
    justify-content:center;
    z-index:9999;
}

.modal-custom.show{
    display:flex;
}

.modal-box{
    background:#fff;
    width:100%;
    max-width:500px;
    border-radius:14px;
    padding:22px;
    animation:zoom .25s ease;
}

@keyframes zoom{
    from{transform:scale(.9);opacity:0}
    to{transform:scale(1);opacity:1}
}

/* ===== SIDEBAR TOGGLE ===== */
body.sidebar-collapsed .sidebar{
    width:70px;
}

body.sidebar-collapsed .sidebar span,
body.sidebar-collapsed .sidebar .menu-text{
    display:none;
}

body.sidebar-collapsed .main-content{
    margin-left:70px;
}
</style>
@endsection

@section('content')

<div class="table-wrapper">

    <!-- HEADER -->
    <div class="header-section">
        <div class="header-left">
            <!-- <button class="toggle-btn" id="toggleSidebar">
                <i class="fas fa-bars"></i>
            </button> -->

            <h4>
                <i class="fas fa-user-graduate"></i>
                Data Siswa Kelas {{ $kelas->nama_kelas }}
            </h4>
        </div>

        <div>
            <button onclick="openModal()" class="btn btn-success btn-sm">
                <i class="fas fa-plus"></i> Tambah
            </button>
            <button onclick="openExcel()" class="btn btn-primary btn-sm">
                <i class="fas fa-file-excel"></i> Upload Excel
            </button>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    <!-- TABLE -->
    <table>
        <thead>
            <tr>
                <th width="60">No</th>
                <th>NIS</th>
                <th>Nama</th>
                <th width="120">Total Telat</th>
                <th width="200">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($kelas->siswa as $s)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $s->nis }}</td>
                <td>{{ $s->nama }}</td>
                <td>
                    <span class="badge bg-dark">
                        {{ $s->keterlambatan->count() }}x
                    </span>
                </td>
                <td>
                    <button onclick="openKet({{ $s->id }})" class="btn btn-info btn-sm">
                        <i class="fas fa-info-circle"></i>
                    </button>

                    <a href="{{ route('siswa.cetak',$s->id) }}" target="_blank"
                       class="btn btn-success btn-sm">
                        <i class="fas fa-print"></i>
                    </a>

                    <form action="{{ route('siswa.destroy',$s->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button onclick="return confirm('Yakin hapus siswa ini?')"
                                class="btn btn-danger btn-sm">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5">Belum ada data siswa</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- ===== MODAL TAMBAH ===== -->
<div class="modal-custom" id="modalTambah">
    <div class="modal-box">
        <h5 class="mb-3"><i class="fas fa-user-plus"></i> Tambah Siswa</h5>

        <form method="POST" action="{{ route('siswa.store') }}">
            @csrf
            <input type="hidden" name="kelas_id" value="{{ $kelas->id }}">

            <div class="mb-3">
                <label class="form-label">NIS</label>
                <input name="nis" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Nama</label>
                <input name="nama" class="form-control" required>
            </div>

            <div class="text-end">
                <button type="button" onclick="closeModal()" class="btn btn-secondary">Batal</button>
                <button class="btn btn-success">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- ===== MODAL EXCEL ===== -->
<div class="modal-custom" id="modalExcel">
    <div class="modal-box">
        <h5 class="mb-3"><i class="fas fa-file-excel"></i> Upload Excel</h5>

        <form method="POST" action="{{ route('siswa.import') }}" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="kelas_id" value="{{ $kelas->id }}">

            <input type="file" name="file" class="form-control mb-3" required>

            <div class="text-end">
                <button type="button" onclick="closeExcel()" class="btn btn-secondary">Batal</button>
                <button class="btn btn-primary">Upload</button>
            </div>
        </form>
    </div>
</div>

<!-- ===== MODAL KETERANGAN ===== -->
<div class="modal-custom" id="modalKet">
    <div class="modal-box" style="max-width:650px">
        <h5 class="mb-3"><i class="fas fa-clock"></i> Riwayat Keterlambatan</h5>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Alasan</th>
                </tr>
            </thead>
            <tbody id="ketBody"></tbody>
        </table>

        <div class="text-end">
            <button onclick="closeKet()" class="btn btn-secondary">Tutup</button>
        </div>
    </div>
</div>

@endsection

@section('js')
<script>
function openModal(){
    document.getElementById('modalTambah').classList.add('show')
}
function closeModal(){
    document.getElementById('modalTambah').classList.remove('show')
}

function openExcel(){
    document.getElementById('modalExcel').classList.add('show')
}
function closeExcel(){
    document.getElementById('modalExcel').classList.remove('show')
}

function openKet(id){
    fetch('/siswa/' + id + '/keterangan')
        .then(res => res.json())
        .then(data => {
            let html = ''
            if(data.length === 0){
                html = `<tr><td colspan="3">Belum pernah telat</td></tr>`
            }else{
                data.forEach((v,i)=>{
                    html += `
                        <tr>
                            <td>${i+1}</td>
                            <td>${v.tanggal}</td>
                            <td>${v.alasan}</td>
                        </tr>`
                })
            }
            document.getElementById('ketBody').innerHTML = html
            document.getElementById('modalKet').classList.add('show')
        })
}
function closeKet(){
    document.getElementById('modalKet').classList.remove('show')
}

// TOGGLE SIDEBAR
document.getElementById('toggleSidebar')?.addEventListener('click',()=>{
    document.body.classList.toggle('sidebar-collapsed')
})
</script>
@endsection
