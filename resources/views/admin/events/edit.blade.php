@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">Edit Event</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.events.update', $event) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <!-- Title -->
                        <div class="mb-3">
                            <label for="title" class="form-label">Judul Event *</label>
                            <input type="text" name="title" id="title" value="{{ old('title', $event->title) }}" 
                                class="form-control @error('title') is-invalid @enderror" required>
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Description -->
                        <div class="mb-3">
                            <label for="description" class="form-label">Deskripsi *</label>
                            <textarea name="description" id="description" rows="5" 
                                class="form-control @error('description') is-invalid @enderror" 
                                required>{{ old('description', $event->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- ✅ KATEGORI -->
                        <div class="mb-3">
                            <label for="category" class="form-label">Category *</label>
                            <select name="category" id="category" class="form-select @error('category') is-invalid @enderror" required>
                                <option value="">-- Pilih Kategori --</option>
                                <option value="featured" {{ old('category', $event->category) === 'featured' ? 'selected' : '' }}>
                                    🌟 Featured Event (Tampil di Slider Atas)
                                </option>
                                <option value="upcoming" {{ old('category', $event->category) === 'upcoming' ? 'selected' : '' }}>
                                    📅 Upcoming Event (Tampil di Slider Bawah)
                                </option>
                            </select>
                            @error('category')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Event Date -->
                        <div class="mb-3">
                            <label for="event_date" class="form-label">Tanggal Event *</label>
                            <input type="datetime-local" name="event_date" id="event_date" 
                                value="{{ old('event_date', $event->event_date ? date('Y-m-d\TH:i', strtotime($event->event_date)) : '') }}" 
                                class="form-control @error('event_date') is-invalid @enderror" required>
                            @error('event_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Location -->
                        <div class="mb-3">
                            <label for="location" class="form-label">Lokasi</label>
                            <input type="text" name="location" id="location" value="{{ old('location', $event->location) }}" 
                                class="form-control @error('location') is-invalid @enderror">
                            @error('location')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Total Quota -->
                        <div class="mb-3">
                            <label for="quota" class="form-label">Total Kuota *</label>
                            <input type="number" name="quota" id="quota" value="{{ old('quota', $event->quota) }}" 
                                class="form-control @error('quota') is-invalid @enderror" required min="1">
                            @error('quota')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Regular Ticket -->
                        <div class="mb-3 p-3 bg-light rounded">
                            <h5 class="mb-3">Tiket Regular</h5>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="regular_quota" class="form-label">Kuota Regular</label>
                                    <input type="number" name="regular_quota" id="regular_quota" 
                                        value="{{ old('regular_quota', $event->regular_quota) }}" 
                                        class="form-control" min="0">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="regular_price" class="form-label">Harga Regular (Rp)</label>
                                    <input type="number" name="regular_price" id="regular_price" 
                                        value="{{ old('regular_price', $event->regular_price) }}" 
                                        class="form-control" min="0">
                                </div>
                            </div>
                        </div>

                        <!-- VIP Ticket -->
                        <div class="mb-3 p-3 bg-light rounded">
                            <h5 class="mb-3">Tiket VIP</h5>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="vip_quota" class="form-label">Kuota VIP</label>
                                    <input type="number" name="vip_quota" id="vip_quota" 
                                        value="{{ old('vip_quota', $event->vip_quota) }}" 
                                        class="form-control" min="0">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="vip_price" class="form-label">Harga VIP (Rp)</label>
                                    <input type="number" name="vip_price" id="vip_price" 
                                        value="{{ old('vip_price', $event->vip_price) }}" 
                                        class="form-control" min="0">
                                </div>
                            </div>
                        </div>

                        <!-- Payment Methods -->
                        <div class="mb-3">
                            <label class="form-label">Metode Pembayaran</label>
                            @php
                                $availableMethods = ['Transfer Bank', 'QRIS', 'OVO', 'Gopay', 'Dana'];
                                $selectedMethods = json_decode($event->payment_methods, true) ?? [];
                            @endphp
                            <div class="d-flex flex-wrap gap-3">
                                @foreach($availableMethods as $method)
                                    <div class="form-check">
                                        <input type="checkbox" name="payment_methods[]" value="{{ $method }}" 
                                            id="payment_{{ str_replace(' ', '_', $method) }}"
                                            {{ in_array($method, $selectedMethods) ? 'checked' : '' }}
                                            class="form-check-input">
                                        <label class="form-check-label" for="payment_{{ str_replace(' ', '_', $method) }}">
                                            {{ $method }}
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Image -->
                        <div class="mb-4">
                            <label for="image" class="form-label">Gambar Event</label>
                            
                            @if($event->image)
                                <div class="mb-3">
                                    <img src="{{ asset('storage/' . $event->image) }}" alt="{{ $event->title }}" 
                                        class="img-thumbnail" style="max-width: 300px; max-height: 200px;">
                                    <p class="text-muted small mt-2">Gambar saat ini</p>
                                </div>
                            @endif
                            
                            <input type="file" name="image" id="image" accept="image/*" 
                                class="form-control @error('image') is-invalid @enderror">
                            <small class="form-text text-muted">Format: JPG, PNG, JPEG. Max: 2MB. Kosongkan jika tidak ingin mengubah gambar.</small>
                            @error('image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Buttons -->
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('admin.events.index') }}" class="btn btn-secondary">
                                Batal
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle"></i> Update Event
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection