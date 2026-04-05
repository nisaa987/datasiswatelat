@extends('layouts.app')

@section('title', 'Data Siswa')

@section('css')
<style>
*{
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

/* CONTAINER */
.page-container{
    max-width:1200px;
    margin:0 auto;
    padding:40px 30px;
}

/* TOPBAR */
.topbar{
    display:flex;
    align-items:center;
    gap:15px;
    margin-bottom:30px;
}

.toggle-btn{
    font-size:22px;
    cursor:pointer;
    color:#0a1f44;
}

.topbar h2{
    margin:0;
    font-size:22px;
    font-weight:700;
    color:#0a1f44;
}

/* TITLE */
.page-title{
    text-align:center;
    font-size:34px;
    font-weight:700;
    margin-bottom:30px;
    color:#0a1f44;
}

/* BUTTON */
.top-bar{
    text-align:center;
    margin-bottom:40px;
}

.btn-add{
    background:linear-gradient(135deg,#1e3a8a,#0a1f44);
    color:white;
    border:none;
    padding:14px 30px;
    border-radius:14px;
    font-size:16px;
    cursor:pointer;
    box-shadow:0 14px 35px rgba(2,6,23,.35);
    transition:.3s;
}

.btn-add:hover{
    transform:translateY(-3px) scale(1.05);
}

/* GRID */
.kelas{
    display:grid;
    grid-template-columns:repeat(auto-fill,minmax(240px,1fr));
    gap:30px;
}

/* CARD */
.kelas-item{
    position:relative;
}

.card{
    display:flex;
    justify-content:center;
    align-items:center;
    height:140px;
    background:linear-gradient(145deg,#0a1f44,#071633);
    border-radius:22px;
    text-align:center;
    transition:.35s;
    box-shadow:0 18px 40px rgba(2,6,23,.35);
    color:white;
    text-decoration:none;
    font-size:22px;
    font-weight:600;
}

.card:hover{
    transform:translateY(-10px) scale(1.03);
    box-shadow:0 30px 60px rgba(2,6,23,.45);
}

/* SHINE
.card::before{
    content:"";
    position:absolute;
    inset:0;
    background:linear-gradient(120deg,transparent,rgba(255,255,255,.25),transparent);
    transform:translateX(-100%);
    transition:.7s;
}
.card:hover::before{
    transform:translateX(100%);
} */

/* GLOW */
.card::after{
    content:"";
    position:absolute;
    inset:0;
    border-radius:22px;
    padding:1px;
    background:linear-gradient(135deg,#1e3a8a,#38bdf8,#1e3a8a);
    -webkit-mask:
        linear-gradient(#000 0 0) content-box,
        linear-gradient(#000 0 0);
    -webkit-mask-composite:xor;
    pointer-events:none;
}

/* EDIT */
.edit-btn{
    position:absolute;
    top:10px;
    right:10px;
    background:rgba(255,255,255,.2);
    border:none;
    color:white;
    border-radius:8px;
    padding:6px 8px;
    cursor:pointer;
}

/* MODAL */
.modal{
    display:none;
    position:fixed;
    inset:0;
    background:rgba(2,6,23,.6);
    justify-content:center;
    align-items:center;
    z-index:999;
}

.modal-box{
    background:white;
    padding:25px;
    border-radius:16px;
    width:320px;
}

.modal-box input{
    width:100%;
    padding:10px;
    margin-top:10px;
}

.actions{
    display:flex;
    justify-content:flex-end;
    gap:10px;
    margin-top:15px;
}
</style>
@endsection

@section('content')
<div class="page-container">

    <!-- <div class="topbar">
        <i class="fas fa-bars toggle-btn" onclick="toggleSidebar()"></i>
        <h2>Data Siswa</h2>
    </div> -->

    <div class="page-title">📘 Daftar Kelas</div>

    <div class="top-bar">
        <button class="btn-add" onclick="openTambah()">+ Tambah Kelas</button>
    </div>

    <div class="kelas">
        @foreach ($kelas as $k)
            <div class="kelas-item">
                <a href="{{ url('/admin/data-siswa/' . $k->id) }}" class="card">
                    {{ $k->nama_kelas }}
                </a>
                <button class="edit-btn"
                    onclick="event.stopPropagation(); event.preventDefault(); openEdit({{ $k->id }}, '{{ $k->nama_kelas }}')">
                    ✏️
                </button>
            </div>
        @endforeach
    </div>

</div>

<!-- MODAL TAMBAH -->
<div class="modal" id="modalTambah">
    <div class="modal-box">
        <h3>Tambah Kelas</h3>
        <form method="POST" action="{{ route('kelas.store') }}">
            @csrf
            <input type="text" name="nama_kelas" required>
            <div class="actions">
                <button type="button" onclick="closeTambah()">Batal</button>
                <button type="submit">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL EDIT -->
<div class="modal" id="modalEdit" style="display:none">
    <div class="modal-box">
        <h3>Edit Kelas</h3>

        <form method="POST" id="formEdit">
            @csrf
            @method('PUT')

            <input type="text" name="nama_kelas" id="editNama" required>

            <div class="actions">
                <button type="button" onclick="closeEdit()">Batal</button>
                <button type="submit">Update</button>
            </div>
        </form>
    </div>
</div>

@endsection

@section('js')
<script>
const modalTambah = document.getElementById('modalTambah');
const modalEdit   = document.getElementById('modalEdit');
const editNama    = document.getElementById('editNama');
const formEdit    = document.getElementById('formEdit');

function openTambah(){
    modalTambah.style.display='flex';
}
function closeTambah(){
    modalTambah.style.display='none';
}
function openEdit(id, nama){
    const form = document.getElementById('formEdit');

    form.action = "{{ route('admin.siswa.update', ':id') }}".replace(':id', id);

    document.getElementById('editNama').value = nama;
    document.getElementById('modalEdit').style.display = 'flex';
}

function closeEdit(){
    document.getElementById('modalEdit').style.display = 'none';
}
</script>
@endsection
