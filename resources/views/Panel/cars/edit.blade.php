@extends('Panel.layouts.app')

@section('content')

    <div class="container-fluid px-5 py-4">

        <div class="card shadow-lg border-0 rounded-4 overflow-hidden">
            <div class="card-header bg-gradient text-white py-3" style="background: linear-gradient(90deg, #28a745, #218838);">
                <h4 class="mb-0"><i class="bi bi-pencil-square me-2"></i>İlan Güncelle</h4>
            </div>

            <div class="card-body bg-light p-5">

                <form action="{{ route('cars.update', $car) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row g-4">

                        <!-- Marka -->
                        <div class="col-md-6 col-lg-3">
                            <label for="brand" class="form-label fw-bold">Marka</label>
                            <select class="form-select form-select-lg" id="brand" name="car_brand">
                                <option value="">Marka Seçin</option>
                                @foreach($carBrands as $brand)
                                    <option @selected($brand->id == $car->model->brand->id) value="{{ $brand->id }}">
                                        {{ $brand->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Model -->
                        <div class="col-md-6 col-lg-3">
                            <label for="model" class="form-label fw-bold">Model</label>
                            <select class="form-select form-select-lg" id="model" name="car_brand_model">
                                <option value="">Model Seçin</option>
                                @foreach($carBrandModels as $model)
                                    <option @selected($model->id == $car->model->id) value="{{ $model->id }}">{{ $model->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Model Yılı -->
                        <div class="col-md-4 col-lg-2">
                            <label for="year" class="form-label fw-bold">Model Yılı</label>
                            <input value="{{ $car->year }}" type="number" class="form-control form-control-lg" id="year" name="year" placeholder="Örn: 2020">
                        </div>

                        <!-- Fiyat -->
                        <div class="col-md-4 col-lg-2">
                            <label for="price" class="form-label fw-bold">Fiyat (₺)</label>
                            <input value="{{ $car->price }}" type="number" class="form-control form-control-lg" id="price" name="price" placeholder="Örn: 950000">
                        </div>

                        <!-- Kilometre -->
                        <div class="col-md-4 col-lg-2">
                            <label for="km" class="form-label fw-bold">Kilometre</label>
                            <input value="{{ $car->km }}" type="number" class="form-control form-control-lg" id="km" name="km" placeholder="Örn: 125000">
                        </div>

                        <!-- Hasar Durumu -->
                        <div class="col-md-12">
                            <label for="damage" class="form-label fw-bold">Hasar Durumu</label>
                            <input value="{{ $car->damage }}" type="text" class="form-control form-control-lg" id="damage" name="damage" placeholder="Örn: Değişen yok / Sağ çamurluk boyalı">
                        </div>

                        <!-- Şehir -->
                        <div class="col-md-6 col-lg-3">
                            <label for="city" class="form-label fw-bold">Şehir</label>
                            <select class="form-select form-select-lg" id="city" name="city_id">
                                <option value="">Şehir Seçin</option>
                                @foreach($cities as $city)
                                    <option @selected($car->district->city->id == $city->id) value="{{ $city->id }}">{{ $city->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- İlçe -->
                        <div class="col-md-6 col-lg-3">
                            <label for="district" class="form-label fw-bold">İlçe</label>
                            <select class="form-select form-select-lg" id="district" name="district_id">
                                <option value="">İlçe Seçin</option>
                                @foreach($districts as $district)
                                    <option @selected($car->district->id == $district->id) value="{{ $district->id }}">{{ $district->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Hasar Kaydı -->
                        <div class="col-md-6 col-lg-3">
                            <label for="damage_id" class="form-label fw-bold">Hasar Kaydı</label>
                            <select class="form-select form-select-lg" id="damage_id" name="damage_id">
                                <option @if($car->damage_id == 0) selected @endif value="0">Hasarsız</option>
                                <option @if($car->damage_id == 1) selected @endif value="1">Hasarlı</option>
                            </select>
                        </div>

                        <!-- Renk -->
                        <div class="col-md-6 col-lg-3">
                            <label for="color" class="form-label fw-bold">Renk</label>
                            <input value="{{ $car->color }}" type="text" class="form-control form-control-lg" id="color" name="color" placeholder="Örn: Beyaz">
                        </div>

                        <!-- Vites Türü -->
                        <div class="col-md-6 col-lg-3">
                            <label for="gear_type" class="form-label fw-bold">Vites Türü</label>
                            <select class="form-select form-select-lg" id="gear_type" name="gear_type">
                                <option @if($car->gear_type == 1) selected @endif value="1">Manuel</option>
                                <option @if($car->gear_type == 2) selected @endif value="2">Otomatik</option>
                                <option @if($car->gear_type == 3) selected @endif value="3">Yarı Otomatik</option>
                            </select>
                        </div>

                        <!-- Yakıt Türü -->
                        <div class="col-md-6 col-lg-3">
                            <label for="fuel_type" class="form-label fw-bold">Yakıt Türü</label>
                            <select class="form-select form-select-lg" id="fuel_type" name="fuel_type">
                                <option @if($car->fuel_type == 1) selected @endif value="1">Benzin</option>
                                <option @if($car->fuel_type == 2) selected @endif value="2">Dizel</option>
                                <option @if($car->fuel_type == 3) selected @endif value="3">LPG</option>
                                <option @if($car->fuel_type == 4) selected @endif value="4">Elektrikli</option>
                                <option @if($car->fuel_type == 5) selected @endif value="5">Hibrit</option>
                            </select>
                        </div>

                        <!-- Garanti Durumu -->
                        <div class="col-md-6 col-lg-3">
                            <label class="form-label fw-bold d-block">Garanti Durumu</label>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="warranty_status" id="warranty_yes" value="1" @if($car->warranty_status) checked @endif>
                                <label class="form-check-label" for="warranty_yes">Var</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="warranty_status" id="warranty_no" value="0" @if(!$car->warranty_status) checked @endif>
                                <label class="form-check-label" for="warranty_no">Yok</label>
                            </div>
                        </div>

                        <!-- Satıcı Notu -->
                        <div class="col-12">
                            <label for="note" class="form-label fw-bold">Satıcı Notu</label>
                            <textarea class="form-control form-control-lg" id="note" rows="4"
                                      name="note"
                                      placeholder="Aracınızla ilgili ek açıklama yazabilirsiniz (örnek: yeni lastik takıldı, bakımları yeni yapıldı)">{{ old('note', $car->description) }}</textarea>
                        </div>

                    </div>

                    <!-- Buton -->
                    <div class="text-end mt-4">
                        <button type="submit" class="btn btn-primary btn-lg px-5 py-2 shadow-sm">
                            <i class="bi bi-save me-1"></i> Güncelle
                        </button>
                    </div>

                </form>

            </div>
        </div>

    </div>

@endsection
