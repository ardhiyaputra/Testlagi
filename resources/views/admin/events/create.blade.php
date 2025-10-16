@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4 fw-bold text-center">➕ New Event</h2>

    <div class="row g-4">
        <!-- Form -->
        <div class="col-md-6">
            <div class="card shadow-sm p-4">
                <form action="{{ route('admin.events.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <!-- Judul -->
                    <div class="mb-3">
                        <label class="form-label">Event Title</label>
                        <input type="text" name="title" class="form-control" required>
                    </div>

                    <!-- Deskripsi -->
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="4" required></textarea>
                    </div>

                    <!-- ✅ KATEGORI -->
                    <div class="mb-3">
                        <label class="form-label">Category *</label>
                        <select name="category" class="form-select" required>
                            <option value="">-- Pilih Kategori --</option>
                            <option value="featured">🌟 Featured Event (Tampil di Slider Atas)</option>
                            <option value="upcoming">📅 Upcoming Event (Tampil di Slider Bawah)</option>
                        </select>
                        <small class="text-muted">Featured = event unggulan, Upcoming = event mendatang</small>
                    </div>

                    <!-- Tanggal -->
                    <div class="mb-3">
                        <label class="form-label">Date & Time</label>
                        <input type="datetime-local" name="event_date" class="form-control" required>
                    </div>

                    <!-- Location -->
                    <div class="mb-3">
                        <label class="form-label">Location / Venue</label>
                        <input type="text" name="location" class="form-control" placeholder="Contoh: Jakarta Convention Center, Hall A">
                        <small class="text-muted">Opsional - Bisa dikosongkan jika belum ada lokasi pasti</small>
                    </div>

                    <!-- Kuota -->
                    <div class="mb-3">
                        <label class="form-label">Total Quota</label>
                        <input type="number" name="quota" class="form-control" required>
                    </div>

                    <!-- Tiket -->
                    <h5 class="fw-bold mt-3">🎟 Ticket Class</h5>
                    <div class="row">
                        <div class="col-md-6">
                            <label class="form-label">Regular (Quota)</label>
                            <input type="number" name="regular_quota" class="form-control">
                            <label class="form-label mt-2">Price</label>
                            <input type="number" step="0.01" name="regular_price" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">VIP (Quota)</label>
                            <input type="number" name="vip_quota" class="form-control">
                            <label class="form-label mt-2">Price</label>
                            <input type="number" step="0.01" name="vip_price" class="form-control">
                        </div>
                    </div>

                    <!-- Payment -->
                    <div class="mb-3 mt-3">
                        <label class="form-label">Payment Method</label><br>
                        @php
                            $methods = ['Transfer Bank','QRIS','OVO','Gopay','Dana'];
                        @endphp
                        @foreach($methods as $method)
                        <div class="form-check">
                            <input class="form-check-input pay-method" type="checkbox" name="payment_methods[]" value="{{ $method }}">
                            <label class="form-check-label">{{ $method }}</label>
                        </div>
                        @endforeach
                    </div>

                    <!-- Poster -->
                    <div class="mb-3">
                        <label class="form-label">Event Poster</label>
                        <input type="file" name="image" class="form-control">
                    </div>

                    <button type="submit" class="btn btn-primary w-100">🚀 Save Event</button>
                </form>
            </div>
        </div>

        <!-- Live Preview -->
        <div class="col-md-6">
            <div class="card shadow-sm">
                <img id="previewImg" src="https://via.placeholder.com/600x250?text=Preview+Event" class="card-img-top" style="object-fit:cover; max-height:250px;">
                <div class="card-body">
                    <h5 id="previewTitle" class="card-title fw-bold">Event Title</h5>
                    <p id="previewDesc" class="card-text">Event description will appear here...</p>
                    <p class="text-muted"><small id="previewDate">Date: -</small></p>
                    <p class="text-muted"><small id="previewLocation">Location: -</small></p>
                    <p>
                        <span class="badge bg-primary" id="previewReguler">Regular Rp0</span>
                        <span class="badge bg-warning text-dark" id="previewVIP">VIP Rp0</span>
                    </p>
                    <p><strong>Payment Method:</strong> <span id="previewPay">-</span></p>
                    <p><strong>Category:</strong> <span id="previewCategory" class="badge bg-info">-</span></p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
const updatePreview = {
    title: e => document.getElementById("previewTitle").textContent = e.target.value || "Event Title",
    desc: e => document.getElementById("previewDesc").textContent = e.target.value || "Event description will appear here...",
    date: e => document.getElementById("previewDate").textContent = e.target.value ? "Date: " + e.target.value : "Date: -",
    location: e => document.getElementById("previewLocation").textContent = e.target.value ? "Location: " + e.target.value : "Location: -",
    category: e => {
        const val = e.target.value;
        document.getElementById("previewCategory").textContent = val === 'featured' ? '🌟 Featured' : val === 'upcoming' ? '📅 Upcoming' : '-';
    },
    regularPrice: e => document.getElementById("previewReguler").textContent = "Regular Rp" + (e.target.value || 0),
    vipPrice: e => document.getElementById("previewVIP").textContent = "VIP Rp" + (e.target.value || 0),
    payMethod: () => {
        const selected = Array.from(document.querySelectorAll('.pay-method:checked')).map(c => c.value);
        document.getElementById("previewPay").textContent = selected.length ? selected.join(", ") : "-";
    },
    image: e => {
        const file = e.target.files[0];
        if(file){
            const reader = new FileReader();
            reader.onload = () => document.getElementById("previewImg").src = reader.result;
            reader.readAsDataURL(file);
        }
    }
};

document.querySelector('[name="title"]').addEventListener("input", updatePreview.title);
document.querySelector('[name="description"]').addEventListener("input", updatePreview.desc);
document.querySelector('[name="event_date"]').addEventListener("input", updatePreview.date);
document.querySelector('[name="location"]').addEventListener("input", updatePreview.location);
document.querySelector('[name="category"]').addEventListener("change", updatePreview.category);
document.querySelector('[name="regular_price"]').addEventListener("input", updatePreview.regularPrice);
document.querySelector('[name="vip_price"]').addEventListener("input", updatePreview.vipPrice);
document.querySelectorAll('.pay-method').forEach(cb => cb.addEventListener("change", updatePreview.payMethod));
document.querySelector('[name="image"]').addEventListener("change", updatePreview.image);
</script>
@endsection