<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>TravelKu Professional Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>

        *{
            font-family:'Inter',sans-serif;
        }

        body{
            background:
            radial-gradient(circle at top left,#1e293b,#0f172a 45%,#020617 100%);
            min-height:100vh;
            overflow-x:hidden;
            color:white;
        }

        .container-fluid{
            padding:40px;
        }

        /* HEADER */

        .topbar{
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:35px;
        }

        .dashboard-title{
            font-size:38px;
            font-weight:800;
            color:white;
            margin-bottom:6px;
            letter-spacing:-1px;
        }

        .dashboard-subtitle{
            color:#94a3b8;
            font-size:15px;
        }

        /* GLASS CARD */

        .glass-card{
            background:rgba(255,255,255,0.06);
            backdrop-filter:blur(18px);
            -webkit-backdrop-filter:blur(18px);

            border:1px solid rgba(255,255,255,0.08);

            border-radius:26px;

            box-shadow:
            0 10px 30px rgba(0,0,0,0.35);

            transition:0.35s ease;
        }

        .glass-card:hover{
            transform:translateY(-5px);
        }

        /* SUMMARY */

        .summary-card{
            padding:28px;
            position:relative;
            overflow:hidden;
        }

        .summary-card::before{
            content:'';
            position:absolute;
            width:180px;
            height:180px;
            background:rgba(255,255,255,0.04);
            border-radius:50%;
            top:-80px;
            right:-60px;
        }

        .summary-label{
            color:#94a3b8;
            font-size:15px;
            margin-bottom:8px;
        }

        .summary-value{
            font-size:34px;
            font-weight:800;
            color:white;
        }

        .summary-icon{
            width:75px;
            height:75px;
            border-radius:22px;
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:30px;
            color:white;
            position:absolute;
            right:25px;
            bottom:25px;
        }

        .primary-gradient{
            background:linear-gradient(135deg,#3b82f6,#2563eb);
        }

        .success-gradient{
            background:linear-gradient(135deg,#10b981,#059669);
        }

        /* BUTTON */

        .btn-modern{
            border:none;
            border-radius:16px;
            padding:12px 22px;
            font-weight:600;
            transition:0.3s;
        }

        .btn-modern:hover{
            transform:translateY(-2px);
        }

        .btn-primary-modern{
            background:linear-gradient(135deg,#2563eb,#1d4ed8);
            color:white;
        }

        .btn-success-modern{
            background:linear-gradient(135deg,#10b981,#059669);
            color:white;
        }

        .btn-warning-modern{
            background:linear-gradient(135deg,#f59e0b,#d97706);
            color:white;
        }

        .btn-danger-modern{
            background:linear-gradient(135deg,#ef4444,#dc2626);
            color:white;
        }

        /* FILTER */

        .filter-section{
            padding:28px;
            margin-top:30px;
            margin-bottom:30px;
        }

        .form-control,
        .form-select{
            background:rgba(255,255,255,0.06);
            border:1px solid rgba(255,255,255,0.08);
            border-radius:16px;
            color:white;
            padding:14px;
        }

        .form-control::placeholder{
            color:#94a3b8;
        }

        .form-control:focus,
        .form-select:focus{
            background:rgba(255,255,255,0.08);
            color:black;
            border-color:#3b82f6;
            box-shadow:0 0 0 4px rgba(59,130,246,0.2);
        }

        label{
            color:#cbd5e1;
            margin-bottom:10px;
            font-weight:500;
        }

        /* TABLE */

        .table-section{
            padding:25px;
        }

        .table{
            color:white;
            margin-bottom:0;
        }

        .table thead th{
            background:rgba(255,255,255,0.04);
            border:none;
            padding:18px;
            color:#cbd5e1;
            font-size:13px;
            text-transform:uppercase;
            letter-spacing:0.5px;
        }

        .table tbody td{
            border-color:rgba(255,255,255,0.05);
            padding:18px;
            vertical-align:middle;
        }

        .table tbody tr{
            transition:0.3s;
        }

        .table tbody tr:hover{
            background:rgba(255,255,255,0.03);
        }

        /* BADGE */

        .badge-status{
            padding:10px 16px;
            border-radius:30px;
            font-size:12px;
            font-weight:700;
        }

        /* PAGINATION */

        .pagination{
            gap:8px;
        }

        .page-link{
            background:rgba(255,255,255,0.06);
            border:none;
            color:white;
            border-radius:12px;
        }

        .page-link:hover{
            background:#2563eb;
            color:white;
        }

        /* RESPONSIVE */

        @media(max-width:768px){

            .container-fluid{
                padding:20px;
            }

            .dashboard-title{
                font-size:28px;
            }

            .topbar{
                flex-direction:column;
                align-items:start;
                gap:20px;
            }

        }

    </style>

</head>

<body>

<div class="container-fluid">

    {{-- HEADER --}}
    <div class="topbar">

        <div>

            <h1 class="dashboard-title">
                TravelKu Dashboard
            </h1>

            <div class="dashboard-subtitle">
                Booking Management System
            </div>

        </div>

        <div class="d-flex gap-2 align-items-center">

            <a href="/bookings-export"
            class="btn btn-modern btn-success-modern">

                <i class="bi bi-download"></i>
                Export CSV

            </a>

            <a href="{{ route('bookings.create') }}"
            class="btn btn-modern btn-primary-modern">

                <i class="bi bi-plus-circle"></i>
                Tambah Booking

            </a>

            {{-- LOGOUT --}}
            <form action="{{ route('logout') }}"
            method="POST">

                @csrf

                <button type="submit"
                class="btn btn-modern btn-danger-modern">

                    <i class="bi bi-box-arrow-right"></i>

                    Logout

                </button>

            </form>

        </div>

    </div>

    {{-- SUMMARY --}}
    <div class="row g-4">

        <div class="col-lg-6">

            <div class="glass-card summary-card">

                <div class="summary-label">
                    Total Booking
                </div>

                <div class="summary-value">
                    {{ $totalBookings }}
                </div>

                <div class="summary-icon primary-gradient">
                    <i class="bi bi-calendar-check"></i>
                </div>

            </div>

        </div>

        <div class="col-lg-6">

            <div class="glass-card summary-card">

                <div class="summary-label">
                    Estimasi Pendapatan
                </div>

                <div class="summary-value text-success">
                    Rp {{ number_format($totalRevenue,0,',','.') }}
                </div>

                <div class="summary-icon success-gradient">
                    <i class="bi bi-cash-stack"></i>
                </div>

            </div>

        </div>

    </div>

    {{-- FILTER --}}
    <div class="glass-card filter-section">

        <form method="GET">

            <div class="row">

                <div class="col-lg-3 mb-3">

                    <label>Pencarian</label>

                    <input type="text"
                    name="search"
                    class="form-control"
                    placeholder="Cari nama / kontak">

                </div>

                <div class="col-lg-2 mb-3">

                    <label>Status</label>

                    <select name="status" class="form-select">

                        <option value="">
                            Semua Status
                        </option>

                        <option value="Menunggu">
                            Menunggu
                        </option>

                        <option value="Dikonfirmasi">
                            Dikonfirmasi
                        </option>

                        <option value="Selesai">
                            Selesai
                        </option>

                        <option value="Dibatalkan">
                            Dibatalkan
                        </option>

                    </select>

                </div>

                <div class="col-lg-2 mb-3">

                    <label>Paket Wisata</label>

                    <input type="text"
                    name="package_name"
                    class="form-control"
                    placeholder="Cari paket">

                </div>

                <div class="col-lg-2 mb-3">

                    <label>Tanggal Awal</label>

                    <input type="date"
                    name="start_date"
                    class="form-control">

                </div>

                <div class="col-lg-2 mb-3">

                    <label>Tanggal Akhir</label>

                    <input type="date"
                    name="end_date"
                    class="form-control">

                </div>

                <div class="col-lg-1 mb-3 d-flex align-items-end">

                    <button class="btn btn-modern btn-primary-modern w-100">

                        <i class="bi bi-search"></i>

                    </button>

                </div>

            </div>

        </form>

    </div>

    {{-- TABLE --}}
    <div class="glass-card table-section">

        <div class="table-responsive">

            <table class="table align-middle">

                <thead>

                    <tr>

                        <th>Nama</th>
                        <th>Kontak</th>
                        <th>Paket</th>
                        <th>Tanggal</th>
                        <th>Peserta</th>
                        <th>Harga</th>
                        <th>Status</th>
                        <th>Catatan</th>
                        <th>Aksi</th>

                    </tr>

                </thead>

                <tbody>

                @forelse($bookings as $booking)

                    <tr>

                        <td class="fw-bold">
                            {{ $booking->customer_name }}
                        </td>

                        <td>
                            {{ $booking->contact }}
                        </td>

                        <td>
                            {{ $booking->package_name }}
                        </td>

                        <td>
                            {{ $booking->departure_date }}
                        </td>

                        <td>
                            {{ $booking->participants }} Orang
                        </td>

                        <td class="fw-bold text-success">
                            Rp {{ number_format($booking->price_per_person,0,',','.') }}
                        </td>

                        <td>

                            @if($booking->status == 'Menunggu')

                                <span class="badge bg-warning badge-status">
                                    Menunggu
                                </span>

                            @elseif($booking->status == 'Dikonfirmasi')

                                <span class="badge bg-primary badge-status">
                                    Dikonfirmasi
                                </span>

                            @elseif($booking->status == 'Selesai')

                                <span class="badge bg-success badge-status">
                                    Selesai
                                </span>

                            @else

                                <span class="badge bg-danger badge-status">
                                    Dibatalkan
                                </span>

                            @endif

                        </td>

                        <td>
                            {{ $booking->notes }}
                        </td>

                        <td>

                            <div class="d-flex gap-2">

                                <a href="{{ route('bookings.edit', $booking->id) }}"
                                class="btn btn-sm btn-modern btn-warning-modern">

                                    <i class="bi bi-pencil-square"></i>

                                </a>

                                <form action="{{ route('bookings.destroy', $booking->id) }}"
                                method="POST">

                                    @csrf
                                    @method('DELETE')

                                    <button class="btn btn-sm btn-modern btn-danger-modern"
                                    onclick="return confirm('Hapus booking?')">

                                        <i class="bi bi-trash"></i>

                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="9" class="text-center py-5 text-secondary">

                            <i class="bi bi-database-x fs-1 d-block mb-3"></i>

                            Belum ada data booking

                        </td>

                    </tr>

                @endforelse

                </tbody>

            </table>

            <div class="mt-4">
                {{ $bookings->links() }}
            </div>

        </div>

    </div>

</div>

</body>
</html>