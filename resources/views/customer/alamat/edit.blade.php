@extends('customer.layout')

@section('title', 'Edit Alamat')

@section('konten')

<div class="alamat-page">

    <a href="{{ route('customer.alamat.index') }}" class="alamat-back">
        <i class="fas fa-arrow-left"></i>
        Kembali ke Daftar Alamat
    </a>

    <section class="alamat-form-header">
        <div class="alamat-form-header-icon">
            <i class="fas fa-edit"></i>
        </div>

        <div>
            <span class="alamat-eyebrow">PENGELOLAAN ALAMAT</span>
            <h1>Edit Alamat</h1>
            <p>Perbarui informasi penerima dan alamat pengirimanmu.</p>
        </div>
    </section>

    @if($errors->any())
        <div class="alamat-alert alert-error">
            <i class="fas fa-exclamation-circle"></i>
            <div>
                <strong>Periksa kembali data yang kamu masukkan.</strong>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <form action="{{ route('customer.alamat.update', $alamat->id) }}"
          method="POST"
          class="alamat-form-card">

        @csrf
        @method('PUT')

        <div class="alamat-form-section-title">
            <i class="fas fa-user-circle"></i>
            <div>
                <h3>Informasi Penerima</h3>
                <p>Perbarui identitas penerima paket.</p>
            </div>
        </div>

        <div class="alamat-form-grid">

            <div class="alamat-field">
                <label for="recipient_name">Nama Penerima <span>*</span></label>
                <input type="text" id="recipient_name" name="recipient_name"
                       value="{{ old('recipient_name', $alamat->recipient_name) }}"
                       required>
                @error('recipient_name')
                    <small class="alamat-field-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="alamat-field">
                <label for="phone">Nomor Telepon <span>*</span></label>
                <input type="text" id="phone" name="phone"
                       value="{{ old('phone', $alamat->phone) }}"
                       required>
                @error('phone')
                    <small class="alamat-field-error">{{ $message }}</small>
                @enderror
            </div>

        </div>

        <div class="alamat-form-section-title address-title">
            <i class="fas fa-map-marker-alt"></i>
            <div>
                <h3>Detail Alamat</h3>
                <p>Perbarui lokasi lengkap tujuan pengiriman.</p>
            </div>
        </div>

        <div class="alamat-form-grid">

            <div class="alamat-field">
                <label for="province">Provinsi <span>*</span></label>
                <input type="text" id="province" name="province"
                       value="{{ old('province', $alamat->province) }}"
                       required>
                @error('province')
                    <small class="alamat-field-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="alamat-field">
                <label for="city">Kota/Kabupaten <span>*</span></label>
                <input type="text" id="city" name="city"
                       value="{{ old('city', $alamat->city) }}"
                       required>
                @error('city')
                    <small class="alamat-field-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="alamat-field">
                <label for="district">Kecamatan <span>*</span></label>
                <input type="text" id="district" name="district"
                       value="{{ old('district', $alamat->district) }}"
                       required>
                @error('district')
                    <small class="alamat-field-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="alamat-field">
                <label for="postal_code">Kode Pos <span>*</span></label>
                <input type="text" id="postal_code" name="postal_code"
                       value="{{ old('postal_code', $alamat->postal_code) }}"
                       required>
                @error('postal_code')
                    <small class="alamat-field-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="alamat-field full">
                <label for="full_address">Alamat Lengkap <span>*</span></label>
                <textarea id="full_address" name="full_address" required>{{ old('full_address', $alamat->full_address) }}</textarea>
                @error('full_address')
                    <small class="alamat-field-error">{{ $message }}</small>
                @enderror
            </div>

        </div>

        <label class="alamat-default-option">
            <input type="checkbox" name="is_default" value="1"
                   id="is_default"
                   {{ old('is_default', $alamat->is_default) ? 'checked' : '' }}>

            <span class="default-checkbox-custom">
                <i class="fas fa-check"></i>
            </span>

            <span>
                <strong>Jadikan sebagai alamat utama</strong>
                <small>Gunakan alamat ini sebagai alamat utama pengiriman.</small>
            </span>
        </label>

        <div class="alamat-form-actions">
            <a href="{{ route('customer.alamat.index') }}" class="alamat-cancel-button">
                Batal
            </a>

            <button type="submit" class="alamat-submit-button">
                <i class="fas fa-save"></i>
                Simpan Perubahan
            </button>
        </div>

    </form>

</div>

@endsection