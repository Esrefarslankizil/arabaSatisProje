@extends('Panel.layouts.app')

@section('content')

    <style>
        body {
            background: linear-gradient(135deg, #1f1f2e, #2c2c3c);
            color: #f1f1f1;
            font-family: 'Poppins', sans-serif;
        }

        .main-card {
            background: rgba(255, 255, 255, 0.05);
            border: none;
            border-radius: 15px;
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 25px rgba(0,0,0,0.2);
            color: #fff;
            padding: 2rem;
            margin: 0 auto;
            width: 95%; /* Geniş ekran kaplama oranı */
        }

        .card-header {
            background: transparent;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            padding-bottom: 1rem;
        }

        .table {
            color: #fff;
            border-collapse: separate;
            border-spacing: 0 10px;
        }

        .table thead {
            background: rgba(255,255,255,0.08);
            color: #9fe7ff;
            border-radius: 10px;
        }

        .table tbody tr {
            background-color: rgba(255,255,255,0.03);
            transition: all 0.2s ease-in-out;
        }

        .table tbody tr:hover {
            background-color: rgba(255,255,255,0.1);
            transform: scale(1.01);
        }

        .btn-custom {
            border-radius: 30px;
            padding: 8px 18px;
            transition: 0.3s ease;
        }

        .btn-custom:hover {
            background-color: #00bcd4;
            color: #fff;
            transform: translateY(-2px);
        }

        .price {
            color: #7fff91;
            font-weight: 600;
        }

        .badge {
            background-color: #007bff30;
            color: #9fe7ff;
            font-weight: 500;
        }
    </style>





    <div class="card">

        <div class="card-body">


            <form action="{{ route('home') }}" method="GET" class="mb-4">
                <div class="row g-3 align-items-end">

                    <!-- Marka -->
                    <div class="col-md-2">
                        <label class="form-label fw-bold text-light">Marka</label>
                        <select name="brand_id" class="form-select form-select-sm">
                            <option value="">Tüm Markalar</option>
                            @foreach($brands as $brand)
                                <option value="{{ $brand->id }}" @selected(request('brand') == $brand->id)>
                                    {{ $brand->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Model -->
                    <div class="col-md-2">
                        <label class="form-label fw-bold text-light">Model</label>
                        <select name="model_id" class="form-select form-select-sm">
                            <option value="">Tüm Modeller</option>
                            @foreach($models as $model)
                                <option value="{{ $model->id }}" @selected(request('model') == $model->id)>
                                    {{ $model->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Şehir -->
                    <div class="col-md-2">
                        <label class="form-label fw-bold text-light">Şehir</label>
                        <select name="city_name" class="form-select form-select-sm">
                            <option value="">Tüm Şehirler</option>
                            @foreach($cities as $city)
                                <option value="{{ $city->name }}" >
                                    {{ $city->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Yıl -->
                    <div class="col-md-2">
                        <label class="form-label fw-bold text-light">Model Yılı</label>
                        <select name="year" id="year" class="form-select form-select-sm">
                            <option value="">Tüm Yıllar</option>
                            @for($y = date('Y'); $y >= 1990; $y--)
                                <option value="{{ $y }}" >{{ $y }}</option>
                            @endfor
                        </select>
                    </div>

                    <!-- Fiyat -->
                    <div class="col-md-2">
                        <label class="form-label fw-bold text-light">Fiyat (₺)</label>
                        <div class="d-flex gap-2">
                            <input type="number" class="form-control form-control-sm" name="minPrice" placeholder="Min">
                            <input type="number" class="form-control form-control-sm" name="maxPrice" placeholder="Max">
                        </div>
                    </div>

                    <!-- KM -->
                    <div class="col-md-2">
                        <label class="form-label fw-bold text-light">Kilometre</label>
                        <div class="d-flex gap-2">
                            <input type="number" class="form-control form-control-sm" name="minKm" placeholder="Min">
                            <input type="number" class="form-control form-control-sm" name="maxKm" placeholder="Max">
                        </div>
                    </div>

                    <!-- Buton -->
                    <div class="col-md-12 text-end mt-3">
                        <button type="submit" class="btn btn-info btn-sm px-4">
                            <i class="bi bi-funnel"></i> Filtrele
                        </button>
                        <a href="{{ route('home') }}" class="btn btn-outline-light btn-sm px-4">
                            <i class="bi bi-x-circle"></i> Temizle
                        </a>
                    </div>

                </div>
            </form>











        </div>
    </div>


    <div class="container-fluid mt-4">
        <div class="main-card">

            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="fw-bold mb-0">
                    <i class="bi bi-car-front-fill me-2 text-info"></i>Satılık Araçlar
                </h3>
                <a href="{{ route('cars.create') }}" class="btn btn-outline-info btn-custom">
                    <i class="bi bi-plus-circle"></i> Yeni İlan Ekle
                </a>
            </div>

            <div class="card-body mt-3">


                <div class="table-responsive">
                    <table class="table align-middle text-center">
                        <thead>
                        <tr>
                            <th>#</th>
                            <th>Marka</th>
                            <th>Model</th>
                            <th>Model Yılı</th>
                            <th>Renk</th>
                            <th>Fiyat</th>
                            <th>İşlem</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($cars as $index => $c)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $c->model->brand->name ?? '-' }}</td>
                                <td>{{ $c->model->name ?? '-' }}</td>
                                <td>{{ $c->year ?? '-' }}</td>
                                <td><span class="badge">{{ $c->color ?? 'Belirtilmemiş' }}</span></td>
                                <td class="price">{{ number_format($c->price, 0, ',', '.') }} ₺</td>
                                <td>
                                    <a href="{{ route('cars.show', $c->id) }}" class="btn btn-outline-info btn-custom">
                                        <i class="bi bi-eye"></i> Görüntüle
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-muted py-4">Henüz ilan eklenmemiş.</td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>





        </div>
    </div>

@endsection
