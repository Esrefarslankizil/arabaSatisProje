@extends('Panel.layouts.app')

@section('content')

    <style>
        body {
            background: linear-gradient(135deg, #1f1f2e, #2c2c3c);
            font-family: 'Poppins', sans-serif;
            color: #f1f1f1;
        }

        .card {
            background: rgba(255, 255, 255, 0.05);
            border: none;
            border-radius: 15px;
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 25px rgba(0,0,0,0.2);
            color: #fff;
            padding: 20px;
            margin-bottom: 2rem;
        }

        .card-header {
            border-bottom: 1px solid rgba(255,255,255,0.1);
            margin-bottom: 1rem;
        }

        .table {
            color: #fff;
        }

        .table th {
            width: 30%;
            color: #9fe7ff;
            font-weight: 500;
        }

        .table td {
            color: #e5e5e5;
        }

        img.car-image {
            border-radius: 15px;
            max-width: 100%;
            box-shadow: 0 4px 15px rgba(0,0,0,0.3);
            transition: transform 0.3s ease-in-out;
        }

        img.car-image:hover {
            transform: scale(1.03);
        }

        .section-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: #00bcd4;
            margin-bottom: 1rem;
        }

        .highlight {
            color: #7fff91;
            font-weight: bold;
        }

        .container {
            max-width: 1100px;
        }
    </style>

    <div class="container mt-5">

        <!-- 🚘 Araç Görselleri -->


        <!-- 📋 Araç Bilgileri -->
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0 section-title">Araç Detayları</h4>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr><th>Marka</th><td>{{ $car->model->brand->name ?? '-' }}</td></tr>
                    <tr><th>Model</th><td>{{ $car->model->name ?? '-' }}</td></tr>
                    <tr><th>Model Yılı</th><td>{{ $car->year ?? '-' }}</td></tr>
                    <tr><th>Fiyat</th><td class="highlight">{{ number_format($car->price, 0, ',', '.') }} ₺</td></tr>
                    <tr><th>Kilometre</th><td>{{ number_format($car->km, 0, ',', '.') }} km</td></tr>

                    <!-- 🔹 Yeni Eklenen Alanlar -->
                    <tr>
                        <th>Hasar Kaydı</th>
                        <td>
                            @if($car->damage_id == 1)
                                <span class="text-danger fw-bold">Hasarlı</span>
                            @elseif($car->damage_id == 0)
                                <span class="text-success fw-bold">Hasarsız</span>
                            @else
                                Belirtilmemiş
                            @endif
                        </td>
                    </tr>

                    <tr><th>Hasar Açıklaması</th><td>{{ $car->damage ?? 'Belirtilmemiş' }}</td></tr>
                    <tr><th>Renk</th><td>{{ ucfirst($car->color) ?? '-' }}</td></tr>

                    <tr>
                        <th>Vites Türü</th>
                        <td>
                            @switch($car->gear_type)
                                @case(1) Manuel @break
                                @case(2) Otomatik @break
                                @case(3) Yarı Otomatik @break
                                @default Belirtilmemiş
                            @endswitch
                        </td>
                    </tr>

                    <tr>
                        <th>Yakıt Türü</th>
                        <td>
                            @switch($car->fuel_type)
                                @case(1) Benzin @break
                                @case(2) Dizel @break
                                @case(3) LPG @break
                                @case(4) Elektrikli @break
                                @case(5) Hibrit @break
                                @default Belirtilmemiş
                            @endswitch
                        </td>
                    </tr>

                    <tr>
                        <th>Garanti Durumu</th>
                        <td>
                            @if($car->warranty_status)
                                <span class="text-success fw-bold">Var</span>
                            @else
                                <span class="text-warning fw-bold">Yok</span>
                            @endif
                        </td>
                    </tr>

                    <!-- 🔹 Konum ve Not -->
                    <tr><th>Bulunduğu Şehir</th><td>{{ $car->district->city->name ?? '-' }}</td></tr>
                    <tr><th>Bulunduğu İlçe</th><td>{{ $car->district->name ?? '-' }}</td></tr>
                    <tr><th>Satıcı Notu</th><td>{{ $car->description ?? 'Yok' }}</td></tr>
                </table>
            </div>
        </div>

        <!-- 👤 Satıcı Bilgileri -->
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0 section-title">Satıcı Bilgileri</h4>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr><th>Ad Soyad</th><td>{{ $car->user->name ?? 'Belirtilmemiş' }}</td></tr>
                    <tr><th>İletişim</th><td>{{ $car->user->email ?? '-' }}</td></tr>
                </table>
            </div>
        </div>

    </div>

@endsection
