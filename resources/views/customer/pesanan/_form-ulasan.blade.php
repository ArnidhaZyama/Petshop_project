<form action="{{ $aksi }}" method="POST" class="review-form">
    @csrf

    @if ($metode === 'PUT')
        @method('PUT')
    @else
        <input type="hidden" name="product_id" value="{{ $produkId }}">
    @endif

    <div class="review-field">
        <span class="review-label">Rating</span>

        <div class="star-input">
            @for ($i = 5; $i >= 1; $i--)
                <input type="radio" name="rating" id="bintang-{{ $itemId }}-{{ $i }}"
                    value="{{ $i }}" {{ (int) $ratingAwal === $i ? 'checked' : '' }} required>
                <label for="bintang-{{ $itemId }}-{{ $i }}" title="{{ $i }} bintang">
                    <i class="fas fa-star"></i>
                </label>
            @endfor
        </div>
    </div>

    <div class="review-field">
        <label for="komentar-{{ $itemId }}" class="review-label">Komentar (opsional)</label>
        <textarea id="komentar-{{ $itemId }}" name="comment" rows="3" maxlength="1000"
            placeholder="Ceritakan pengalamanmu dengan produk ini...">{{ $komentarAwal }}</textarea>
    </div>

    <button type="submit" class="review-submit">{{ $labelTombol }}</button>
</form>