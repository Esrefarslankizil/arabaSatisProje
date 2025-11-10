@extends('Panel.layouts.app')

@section('content')

    <div class="container-fluid px-5 py-4">

        <div class="card shadow-lg border-0 rounded-4 overflow-hidden">
            <div class="card-header bg-gradient text-white py-3" style="background: linear-gradient(90deg, #007bff, #0056b3);">
                <h4 class="mb-0"><i class="bi bi-car-front-fill me-2"></i>Araç İlanı Ver</h4>
            </div>

            <div class="card-body bg-light p-5">

                <form action="{{route('cars.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="row g-4">

                        <!-- Görsel Yükleme -->
                        <div class="col-12 mb-3">
                            <label for="car-images" class="form-label fw-bold">
                                <i class="bi bi-images me-2"></i>Araç Görselleri
                            </label>
                            <input type="file" class="form-control form-control-lg" id="car-images" name="images[]" accept="image/*" multiple>
                            <small class="text-muted">Birden fazla fotoğraf seçebilirsiniz. (jpg, png desteklenir)</small>
                        </div>

                        <!-- Marka -->
                        <div class="col-md-6 col-lg-3">
                            <label for="brand" class="form-label fw-bold">Marka</label>
                            <select class="form-select form-select-lg" id="brand" name="car_brand">
                                <option value="">Marka Seçin</option>
                                @foreach($carBrands as $brand)
                                    <option value="{{ $brand->id }}">{{ $brand->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Model -->
                        <div class="col-md-6 col-lg-3">
                            <label for="model" class="form-label fw-bold">Model</label>
                            <select class="form-select form-select-lg" id="model" name="car_brand_model">
                                <option value="">Model Seçin</option>
                                @foreach($carBrandModels as $model)
                                    <option value="{{ $model->id }}">{{ $model->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Model Yılı -->
                        <div class="col-md-4 col-lg-2">
                            <label for="year" class="form-label fw-bold">Model Yılı</label>
                            <input type="number" class="form-control form-control-lg" id="year" placeholder="Örn: 2020" name="year">
                        </div>

                        <!-- Fiyat -->
                        <div class="col-md-4 col-lg-2">
                            <label for="price" class="form-label fw-bold">Fiyat (₺)</label>
                            <input type="number" class="form-control form-control-lg" id="price" placeholder="Örn: 950000" name="price">
                        </div>

                        <!-- Kilometre -->
                        <div class="col-md-4 col-lg-2">
                            <label for="km" class="form-label fw-bold">Kilometre</label>
                            <input type="number" class="form-control form-control-lg" id="km" placeholder="Örn: 125000" name="km">
                        </div>

                        <!-- Hasar Durumu -->
                        <div class="col-md-12">
                            <label for="damage" class="form-label fw-bold">Hasar Durumu</label>
                            <input type="text" class="form-control form-control-lg" id="damage" placeholder="Örn: Değişen yok / Sağ çamurluk boyalı" name="damage">
                        </div>

                        <!-- Şehir -->
                        <div class="col-md-6 col-lg-3">
                            <label for="city" class="form-label fw-bold">Şehir</label>
                            <select class="form-select form-select-lg" id="city" name="city_id">
                                <option value="">Şehir Seçin</option>
                                @foreach($cities as $city)
                                    <option value="{{ $city->id }}">{{ $city->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- İlçe -->
                        <div class="col-md-6 col-lg-3">
                            <label for="district" class="form-label fw-bold">İlçe</label>
                            <select class="form-select form-select-lg" id="district" name="district_id">
                                <option value="">İlçe Seçin</option>
                                @foreach($districts as $district)
                                    <option value="{{ $district->id }}">{{ $district->name }}</option>
                                @endforeach
                            </select>
                        </div>


                        <!-- Hasar Durumu (tinyInteger: 1 = Var, 0 = Yok) -->
                        <div class="col-md-6 col-lg-3">
                            <label for="damage_id" class="form-label fw-bold">Hasar Kaydı</label>
                            <select class="form-select form-select-lg" id="damage_id" name="damage_id">
                                <option value="0">Hasarsız</option>
                                <option value="1">Hasarlı</option>
                            </select>
                        </div>

                        <!-- Renk -->
                        <div class="col-md-6 col-lg-3">
                            <label for="color" class="form-label fw-bold">Renk</label>
                            <input type="text" class="form-control form-control-lg" id="color" placeholder="Örn: Beyaz" name="color">
                        </div>

                        <!-- Vites Türü (tinyInteger: 1 = Manuel, 2 = Otomatik, 3 = Yarı Otomatik) -->
                        <div class="col-md-6 col-lg-3">
                            <label for="gear_type" class="form-label fw-bold">Vites Türü</label>
                            <select class="form-select form-select-lg" id="gear_type" name="gear_type">
                                <option value="1">Manuel</option>
                                <option value="2">Otomatik</option>
                                <option value="3">Yarı Otomatik</option>
                            </select>
                        </div>

                        <!-- Yakıt Türü (tinyInteger: 1 = Benzin, 2 = Dizel, 3 = LPG, 4 = Elektrikli, 5 = Hibrit) -->
                        <div class="col-md-6 col-lg-3">
                            <label for="fuel_type" class="form-label fw-bold">Yakıt Türü</label>
                            <select class="form-select form-select-lg" id="fuel_type" name="fuel_type">
                                <option value="1">Benzin</option>
                                <option value="2">Dizel</option>
                                <option value="3">LPG</option>
                                <option value="4">Elektrikli</option>
                                <option value="5">Hibrit</option>
                            </select>
                        </div>

                        <!-- Garanti Durumu (boolean: 1 = Var, 0 = Yok) -->
                        <div class="col-md-6 col-lg-3">
                            <label class="form-label fw-bold d-block">Garanti Durumu</label>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="warranty_status" id="warranty_yes" value="1" checked>
                                <label class="form-check-label" for="warranty_yes">Var</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="warranty_status" id="warranty_no" value="0">
                                <label class="form-check-label" for="warranty_no">Yok</label>
                            </div>
                        </div>


                        <!-- Satıcı Notu -->
                        <div class="col-12">
                            <label for="note" class="form-label fw-bold">Satıcı Notu</label>
                            <textarea class="form-control form-control-lg" id="note" rows="4"
                                      placeholder="Aracınızla ilgili ek açıklama yazabilirsiniz (örnek: yeni lastik takıldı, bakımları yeni yapıldı)"
                                      name="note"></textarea>
                        </div>

                    </div>

                    <!-- Buton -->
                    <div class="text-end mt-4">
                        <button type="submit" class="btn btn-success btn-lg px-5 py-2 shadow-sm">
                            <i class="bi bi-plus-circle me-1"></i> İlanı Ekle
                        </button>
                    </div>

                </form>

            </div>
        </div>

    </div>

@endsection
