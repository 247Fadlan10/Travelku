<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tambah Booking</title>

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
            display:flex;
            justify-content:center;
            align-items:center;
            padding:40px 20px;
            color:white;
        }

        .booking-card{

            width:100%;
            max-width:850px;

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
            font-size:36px;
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

        textarea.form-control{
            min-height:130px;
            resize:none;
        }

        .btn-save{

            width:100%;

            border:none;

            padding:16px;

            border-radius:18px;

            font-weight:700;

            font-size:16px;

            color:white;

            background:
            linear-gradient(135deg,#2563eb,#1d4ed8);

            transition:0.3s;

        }

        .btn-save:hover{
            transform:translateY(-2px);
            box-shadow:0 12px 24px rgba(37,99,235,0.35);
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

        @media(max-width:768px){

            .booking-card{
                padding:25px;
            }

            .page-title{
                font-size:28px;
            }

        }

    </style>

</head>

<body>

<div class="booking-card">

    <h1 class="page-title">
        Tambah Booking
    </h1>

    <p class="page-subtitle">
        Tambahkan data booking wisata dengan lengkap
    </p>

    @if ($errors->any())

        <div class="alert-modern mb-4">

            <ul class="mb-0">

                @foreach ($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif

    <form action="{{ route('bookings.store') }}"
          method="POST">

        @csrf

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
                    placeholder="Masukkan nama pemesan">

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
                    placeholder="08xxxxxxxxxx">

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
                    placeholder="Nama paket wisata">

                </div>

            </div>

            {{-- TANGGAL --}}
            <div class="col-md-6 mb-4">

                <label class="form-label">
                    Tanggal Keberangkatan
                </label>

                <input type="date"
                name="departure_date"
                class="form-control">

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
                    placeholder="Jumlah peserta">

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
                    placeholder="Harga per orang">

                </div>

            </div>

        </div>

        <div class="section-divider"></div>

        {{-- CATATAN --}}
        <div class="mb-4">

            <label class="form-label">
                Catatan Tambahan
            </label>

            <textarea name="notes"
            class="form-control"
            placeholder="Tambahkan catatan booking jika diperlukan"></textarea>

        </div>

        {{-- BUTTON --}}
        <button type="submit" class="btn-save">

            <i class="bi bi-check-circle"></i>

            Simpan Booking

        </button>

    </form>

</div>

</body>
</html>