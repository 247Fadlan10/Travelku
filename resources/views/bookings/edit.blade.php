<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Booking</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>

        *{
            font-family:'Inter',sans-serif;
        }

        body{
            min-height:100vh;

            background:
            radial-gradient(circle at top left,#1e293b,#0f172a 45%,#020617 100%);

            padding:40px 20px;

            color:white;
        }

        .edit-card{

            max-width:950px;
            margin:auto;

            background:rgba(255,255,255,0.06);

            border:1px solid rgba(255,255,255,0.08);

            backdrop-filter:blur(18px);
            -webkit-backdrop-filter:blur(18px);

            border-radius:30px;

            padding:40px;

            box-shadow:
            0 10px 40px rgba(0,0,0,0.4);

        }

        .page-title{
            font-size:38px;
            font-weight:800;
            margin-bottom:8px;
            color:white;
        }

        .page-subtitle{
            color:#94a3b8;
            margin-bottom:35px;
        }

        .form-label{
            color:#cbd5e1;
            font-weight:600;
            margin-bottom:10px;
        }

        .form-control,
        .form-select{

            background:rgba(255,255,255,0.06);

            border:1px solid rgba(255,255,255,0.08);

            border-radius:18px;

            color:white;

            padding:15px 18px;

            transition:0.3s;

        }

        .form-control::placeholder{
            color:#94a3b8;
        }

        .form-control:focus,
        .form-select:focus{

            background:rgba(255,255,255,0.08);

            border-color:#3b82f6;

            box-shadow:0 0 0 4px rgba(59,130,246,0.2);

            color:white;

        }

        .form-select option{
            background:#0f172a;
            color:white;
        }

        textarea.form-control{
            min-height:130px;
            resize:none;
        }

        .input-group-text{

            background:rgba(255,255,255,0.06);

            border:1px solid rgba(255,255,255,0.08);

            color:#94a3b8;

            border-radius:18px 0 0 18px;

        }

        .form-control.with-icon{
            border-left:none;
            border-radius:0 18px 18px 0;
        }

        .section-divider{
            width:100%;
            height:1px;
            background:rgba(255,255,255,0.06);
            margin:30px 0;
        }

        .btn-modern{

            border:none;

            padding:15px 22px;

            border-radius:18px;

            font-weight:700;

            transition:0.3s;

        }

        .btn-modern:hover{
            transform:translateY(-2px);
        }

        .btn-update{

            background:
            linear-gradient(135deg,#2563eb,#1d4ed8);

            color:white;

        }

        .btn-update:hover{
            box-shadow:0 12px 24px rgba(37,99,235,0.35);
        }

        .btn-back{

            background:
            linear-gradient(135deg,#475569,#334155);

            color:white;

        }

        .alert-modern{

            background:rgba(239,68,68,0.12);

            border:1px solid rgba(239,68,68,0.25);

            color:#fecaca;

            border-radius:18px;

            padding:18px;

        }

        .alert-modern ul{
            margin-bottom:0;
        }

        @media(max-width:768px){

            .edit-card{
                padding:25px;
            }

            .page-title{
                font-size:28px;
            }

        }

    </style>

</head>

<body>

<div class="edit-card">

    <h1 class="page-title">
        Edit Booking
    </h1>

    <p class="page-subtitle">
        Perbarui data booking wisata dengan tampilan modern dan profesional
    </p>

    {{-- ERROR --}}
    @if ($errors->any())

        <div class="alert-modern mb-4">

            <ul>

                @foreach ($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif

    <form action="{{ route('bookings.update', $booking->id) }}"
          method="POST">

        @csrf
        @method('PUT')

        <div class="row">

            {{-- NAMA --}}
            <div class="col-md-6 mb-4">

                <label class="form-label">
                    Nama Pemesan
                </label>

                <div class="input-group">

                    <span class="input-group-text">
                        <i class="bi bi-person"></i>
                    </span>

                    <input type="text"
                    name="customer_name"
                    class="form-control with-icon"
                    value="{{ old('customer_name', $booking->customer_name) }}">

                </div>

            </div>

            {{-- KONTAK --}}
            <div class="col-md-6 mb-4">

                <label class="form-label">
                    Kontak
                </label>

                <div class="input-group">

                    <span class="input-group-text">
                        <i class="bi bi-telephone"></i>
                    </span>

                    <input type="text"
                    name="contact"
                    class="form-control with-icon"
                    value="{{ old('contact', $booking->contact) }}">

                </div>

            </div>

            {{-- PAKET --}}
            <div class="col-md-6 mb-4">

                <label class="form-label">
                    Paket Wisata
                </label>

                <div class="input-group">

                    <span class="input-group-text">
                        <i class="bi bi-airplane"></i>
                    </span>

                    <input type="text"
                    name="package_name"
                    class="form-control with-icon"
                    value="{{ old('package_name', $booking->package_name) }}">

                </div>

            </div>

            {{-- TANGGAL --}}
            <div class="col-md-6 mb-4">

                <label class="form-label">
                    Tanggal Keberangkatan
                </label>

                <input type="date"
                name="departure_date"
                class="form-control"
                value="{{ old('departure_date', $booking->departure_date) }}">

            </div>

            {{-- PESERTA --}}
            <div class="col-md-6 mb-4">

                <label class="form-label">
                    Jumlah Peserta
                </label>

                <div class="input-group">

                    <span class="input-group-text">
                        <i class="bi bi-people"></i>
                    </span>

                    <input type="number"
                    name="participants"
                    class="form-control with-icon"
                    min="1"
                    value="{{ old('participants', $booking->participants) }}">

                </div>

            </div>

            {{-- HARGA --}}
            <div class="col-md-6 mb-4">

                <label class="form-label">
                    Harga per Orang
                </label>

                <div class="input-group">

                    <span class="input-group-text">
                        Rp
                    </span>

                    <input type="number"
                    name="price_per_person"
                    class="form-control with-icon"
                    min="0"
                    value="{{ old('price_per_person', $booking->price_per_person) }}">

                </div>

            </div>

            {{-- STATUS --}}
            <div class="col-md-6 mb-4">

                <label class="form-label">
                    Status Booking
                </label>

                <select name="status"
                class="form-select">

                    <option value="Menunggu"
                    {{ $booking->status == 'Menunggu' ? 'selected' : '' }}>
                        Menunggu
                    </option>

                    <option value="Dikonfirmasi"
                    {{ $booking->status == 'Dikonfirmasi' ? 'selected' : '' }}>
                        Dikonfirmasi
                    </option>

                    <option value="Selesai"
                    {{ $booking->status == 'Selesai' ? 'selected' : '' }}>
                        Selesai
                    </option>

                    <option value="Dibatalkan"
                    {{ $booking->status == 'Dibatalkan' ? 'selected' : '' }}>
                        Dibatalkan
                    </option>

                </select>

            </div>

        </div>

        <div class="section-divider"></div>

        {{-- CATATAN --}}
        <div class="mb-4">

            <label class="form-label">
                Catatan Tambahan
            </label>

            <textarea name="notes"
            class="form-control">{{ old('notes', $booking->notes) }}</textarea>

        </div>

        {{-- BUTTON --}}
        <div class="d-flex gap-3">

            <button type="submit"
            class="btn btn-modern btn-update">

                <i class="bi bi-check-circle"></i>

                Update Booking

            </button>

            <a href="{{ route('bookings.index') }}"
            class="btn btn-modern btn-back">

                <i class="bi bi-arrow-left"></i>

                Kembali

            </a>

        </div>

    </form>

</div>

</body>
</html>