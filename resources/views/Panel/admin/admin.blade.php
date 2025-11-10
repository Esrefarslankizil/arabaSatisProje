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
            border-radius: 20px;
            backdrop-filter: blur(10px);
            box-shadow: 0 6px 25px rgba(0, 0, 0, 0.3);
            overflow: hidden;
        }

        .card-title {
            font-weight: 600;
            font-size: 1.3rem;
            color: #00bcd4;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .table {
            color: #fff;
            vertical-align: middle;
        }

        .table thead {
            background: linear-gradient(90deg, #007bff, #0056b3);
        }

        .table thead th {
            border: none;
            color: #fff;
            font-weight: 500;
            padding: 14px;
        }

        .table tbody tr {
            transition: all 0.2s ease-in-out;
        }

        .table tbody tr:hover {
            background-color: rgba(255, 255, 255, 0.08);
            transform: scale(1.01);
        }

        .btn {
            border: none;
            border-radius: 12px;
            font-weight: 500;
            transition: all 0.2s ease-in-out;
            padding: 6px 14px;
        }

        .btn:hover {
            transform: scale(1.07);
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.3);
        }

        .btn-view {
            background: linear-gradient(90deg, #00bcd4, #0097a7);
            color: #fff;
        }

        .btn-edit {
            background: linear-gradient(90deg, #ff9800, #f57c00);
            color: #fff;
        }

        .btn-delete {
            background: linear-gradient(90deg, #f44336, #d32f2f);
            color: #fff;
        }

        .table-responsive {
            border-radius: 12px;
            overflow: hidden;
        }

    </style>


    <div class="container-fluid px-5 py-4">
        <div class="card p-4">
            <div class="card-body">
                <h5 class="card-title mb-4">
                    <i class="bi bi-car-front-fill me-2"></i>Araç Listesi
                </h5>

                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Marka</th>
                            <th scope="col">Model</th>
                            <th scope="col">Yıl</th>
                            <th scope="col">Renk</th>
                            <th scope="col">Fiyat</th>
                            <th scope="col" class="text-center" colspan="3">İşlemler</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($cars as $index => $car)
                            <tr>
                                <th scope="row">{{ $index + 1 }}</th>
                                <td>{{ $car->model->brand->name ?? '-' }}</td>
                                <td>{{ $car->model->name ?? '-' }}</td>
                                <td>{{ $car->year ?? '-' }}</td>
                                <td>{{ ucfirst($car->color ?? '-') }}</td>
                                <td class="fw-bold text-info">{{ number_format($car->price, 0, ',', '.') }} ₺</td>
                                <td class="text-center">
                                    <a class="btn btn-view btn-sm" href="{{ route('cars.show', $car->id) }}">
                                        <i class="bi bi-eye"></i> Görüntüle
                                    </a>
                                </td>
                                <td class="text-center">
                                    <form action="{{ route('admin.approve.Route', $car->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-view btn-sm">
                                            <i class="bi bi-check-circle"></i> Onayla
                                        </button>
                                    </form>

                                </td>
                                <td class="text-center">
                                    <form action="{{ route('admin.reject.Route', $car->id) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-view btn-sm">
                                            <i class="bi bi-check-circle"></i> Reddet
                                        </button>
                                    </form>

                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-muted py-4">

                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

@endsection
