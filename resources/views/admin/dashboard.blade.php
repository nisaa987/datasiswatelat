@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content') 
<style>
.topbar {
    display: flex;
    align-items: center;
    gap: 15px;
    margin-bottom: 30px;
}

.toggle-btn {
    font-size: 20px;
    cursor: pointer;
    color: #0A1A2F;
}

h1 {
    font-size: 22px;
    margin: 0;
}

/* CARDS */
.cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.card {
    background: #ffffff;
    padding: 22px;
    border-radius: 14px;
    box-shadow: 0 6px 20px rgba(0,0,0,.06);
}

.card h3 {
    font-size: 14px;
    color: #6b7280;
}

.card p {
    font-size: 28px;
    font-weight: 700;
    margin-top: 10px;
    color: #0A1A2F;
}

/* BOX */
.box {
    background: #ffffff;
    padding: 22px;
    border-radius: 14px;
    box-shadow: 0 6px 20px rgba(0,0,0,.06);
    margin-bottom: 30px;
}

select {
    width: 100%;
    padding: 12px;
    border-radius: 8px;
    border: 1px solid #d1d5db;
    font-size: 14px;
}
</style>

<div class="topbar">
    <!-- <i class="fas fa-bars toggle-btn" onclick="toggleSidebar()"></i> -->
    <h1>Dashboard Admin</h1>
</div>

<div class="cards">
    <div class="card">
        <h3>Total Kelas</h3>
        <p>{{ $totalKelas }}</p>
    </div>
    <div class="card">
        <h3>Total Siswa</h3>
        <p>{{ $totalSiswa }}</p>
    </div>
    <div class="card">
        <h3>Total Petugas</h3>
        <p>{{ $totalPetugas }}</p>
    </div>
</div>

<div class="box">
    <h3>Top 5 Kelas Dengan Siswa Terbanyak</h3>
    <canvas id="chart"></canvas>
</div>

<div class="box">
    <h3>Lihat Data Siswa</h3>
    <select onchange="if(this.value) window.location.href=this.value">
        <option value="">-- Pilih Kelas --</option>
        @foreach($kelas as $k)
            <option value="/admin/data-siswa/{{ $k->id }}">
                {{ $k->nama_kelas }}
            </option>
        @endforeach
    </select>
</div>

<div class="box">
    <h3>Kalender Keterlambatan Siswa</h3>

    <div style="
        display:grid;
        grid-template-columns:repeat(auto-fit,minmax(320px,1fr));
        gap:18px;
        margin-top:15px;
    ">
    @foreach($keterlambatanPerHari as $tanggal => $items)
        <a href="{{ route('admin.keterlambatan.harian', $tanggal) }}"
           style="text-decoration:none;color:inherit;">

        <div style="
            border:1px solid #e5e7eb;
            border-radius:12px;
            padding:16px;
        ">
            <strong>
                {{ \Carbon\Carbon::parse($tanggal)->translatedFormat('d F Y') }}
            </strong>

            <p style="margin:6px 0;color:#6b7280;">
                {{ $items->count() }} siswa terlambat
            </p>

            <ul style="padding-left:18px;margin:0;">
                @foreach($items->take(4) as $r)
                    <li style="font-size:13px;">
                        {{ $r->siswa->nama }}
                        <small>({{ $r->siswa->kelas->nama_kelas }})</small>
                    </li>
                @endforeach

                @if($items->count() > 4)
                    <li style="font-size:12px;color:#6b7280;">
                        +{{ $items->count() - 4 }} lainnya
                    </li>
                @endif
            </ul>
        </div>
        </a>
    @endforeach
    </div>
</div>


@endsection

@section('js')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
new Chart(document.getElementById('chart'), {
    type: 'bar',
    data: {
        labels: {!! json_encode($topKelas->pluck('nama_kelas')) !!},
        datasets: [{
            label: 'Jumlah Siswa',
            data: {!! json_encode($topKelas->pluck('siswa_count')) !!}
        }]
    },
    options: {
        plugins: { legend: { display: false } },
        scales: {
            y: {
                beginAtZero: true,
                ticks: { stepSize: 1, precision: 0 }
            }
        }
    }
});
</script>
@endsection
