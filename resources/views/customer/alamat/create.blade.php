@extends('customer.layout')

@section('title', 'Tambah Alamat')

@section('konten')

<div class="alamat-page">

    <a href="{{ route('customer.alamat.index') }}" class="alamat-back">
        <i class="fas fa-arrow-left"></i>
        Kembali ke Daftar Alamat
    </a>

    <section class="alamat-form-header">
        <div class="alamat-form-header-icon">
            <i class="fas fa-map-marked-alt"></i>
        </div>

        <div>
            <span class="alamat-eyebrow">ALAMAT PENGIRIMAN</span>
            <h1>Tambah Alamat Baru</h1>
            <p>Lengkapi informasi penerima dan alamat tujuan pengiriman.</p>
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

    <form action="{{ route('customer.alamat.store') }}"
          method="POST"
          class="alamat-form-card">

        @csrf

        <div class="alamat-form-section-title">
            <i class="fas fa-user-circle"></i>
            <div>
                <h3>Informasi Penerima</h3>
                <p>Masukkan identitas penerima paket.</p>
            </div>
        </div>

        <div class="alamat-form-grid">

            <div class="alamat-field">
                <label for="recipient_name">Nama Penerima <span>*</span></label>
                <input type="text" id="recipient_name" name="recipient_name"
                       value="{{ old('recipient_name') }}"
                       placeholder="Masukkan nama penerima"
                       required>
                @error('recipient_name')
                    <small class="alamat-field-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="alamat-field">
                <label for="phone">Nomor Telepon <span>*</span></label>
                <input type="text" id="phone" name="phone"
                       value="{{ old('phone') }}"
                       placeholder="Contoh: 081234567890"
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
                <p>Masukkan lokasi lengkap tujuan pengiriman.</p>
            </div>
        </div>

        <div class="alamat-form-grid">

            <div class="alamat-field">
                <label for="province">Provinsi <span>*</span></label>
                <input type="text" id="province" name="province"
                       value="{{ old('province') }}"
                       placeholder="Contoh: Riau"
                       required>
                @error('province')
                    <small class="alamat-field-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="alamat-field">
                <label for="city">Kota/Kabupaten <span>*</span></label>
                <input type="text" id="city" name="city"
                       value="{{ old('city') }}"
                       placeholder="Contoh: Pekanbaru"
                       required>
                @error('city')
                    <small class="alamat-field-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="alamat-field">
                <label for="district">Kecamatan <span>*</span></label>
                <input type="text" id="district" name="district"
                       value="{{ old('district') }}"
                       placeholder="Masukkan kecamatan"
                       required>
                @error('district')
                    <small class="alamat-field-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="alamat-field">
                <label for="postal_code">Kode Pos <span>*</span></label>
                <input type="text" id="postal_code" name="postal_code"
                       value="{{ old('postal_code') }}"
                       placeholder="Masukkan kode pos"
                       required>
                @error('postal_code')
                    <small class="alamat-field-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="alamat-field full">
                <label for="full_address">Alamat Lengkap <span>*</span></label>
                <textarea id="full_address" name="full_address"
                          placeholder="Nama jalan, nomor rumah, RT/RW, kelurahan, patokan lokasi, dan detail lainnya..."
                          required>{{ old('full_address') }}</textarea>
                @error('full_address')
                    <small class="alamat-field-error">{{ $message }}</small>
                @enderror
            </div>

        </div>

        <label class="alamat-default-option">
            <input type="checkbox" name="is_default" value="1"
                   id="is_default"
                   {{ old('is_default') ? 'checked' : '' }}>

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
                Simpan Alamat
            </button>
        </div>

    </form>

</div>

@endsection