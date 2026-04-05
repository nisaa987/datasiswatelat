@extends('layouts.app')

@section('title','Data Petugas')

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
    max-width:480px;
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

    <div class="header-section">
        <div class="header-left">
            <!-- GARIS 3 -->
            <button class="toggle-btn" id="toggleSidebar">
                <i class="fas fa-bars"></i>
            </button>

            <h4><i class="fas fa-users"></i> Data Petugas</h4>
        </div>

        <button onclick="openModal()" class="btn btn-success">
            <i class="fas fa-user-plus"></i> Tambah Petugas
        </button>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table>
        <thead>
            <tr>
                <th width="60">No</th>
                <th>Nama</th>
                <th>Email</th>
                <th width="120">Role</th>
                <th width="100">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($petugas as $p)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $p->name }}</td>
                <td>{{ $p->email }}</td>
                <td>
                    <span class="badge {{ $p->role == 'admin' ? 'bg-danger' : 'bg-primary' }}">
                        {{ ucfirst($p->role) }}
                    </span>
                </td>
                <td>
                    <form action="{{ url('/admin/petugas/'.$p->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button onclick="return confirm('Yakin hapus petugas ini?')" class="btn btn-outline-danger btn-sm">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5">Belum ada data petugas</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- ===== MODAL TAMBAH ===== -->
<div class="modal-custom" id="modalTambah">
    <div class="modal-box">
        <h5 class="mb-3"><i class="fas fa-user-plus"></i> Tambah Petugas</h5>

        <form method="POST" action="{{ url('/admin/petugas/store') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label">Nama</label>
                <input name="name" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input name="email" type="email" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input name="password" type="password" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Role</label>
                <select name="role" class="form-control" required>
                    <option value="">-- Pilih Role --</option>
                    <option value="admin">Admin</option>
                    <option value="petugas">Petugas</option>
                </select>
            </div>

            <div class="text-end">
                <button type="button" onclick="closeModal()" class="btn btn-secondary">Batal</button>
                <button class="btn btn-success">Simpan</button>
            </div>
        </form>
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

// TOGGLE SIDEBAR
document.getElementById('toggleSidebar')?.addEventListener('click',()=>{
    document.body.classList.toggle('sidebar-collapsed')
})
</script>
@endsection
