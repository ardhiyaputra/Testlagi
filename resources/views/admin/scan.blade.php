@extends('layouts.app')

@section('content')
<div class="container text-center py-5 text-light" style="min-height: 100vh; background: #0a0a0a;">
    <h2 class="fw-bold mb-4">🎫 Ticket Scanner (Admin Panel)</h2>

    <div id="reader" style="width: 400px; margin: 0 auto;"></div>

    <div id="result" class="mt-4 p-4 bg-dark rounded-4 shadow" style="display:none;">
        <h4 class="mb-3 text-success fw-bold">✅ Ticket Found</h4>
        <p><strong>Event:</strong> <span id="eventTitle"></span></p>
        <p><strong>User:</strong> <span id="userName"></span></p>
        <p><strong>Class:</strong> <span id="ticketClass"></span></p>
        <p><strong>Quantity:</strong> <span id="ticketQty"></span></p>
        <p><strong>Status:</strong> <span id="ticketStatus"></span></p>
    </div>
</div>

<!-- Library html5-qrcode -->
<script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        const resultDiv = document.getElementById("result");
        const reader = new Html5Qrcode("reader");

        function onScanSuccess(decodedText, decodedResult) {
            try {
                const data = JSON.parse(decodedText);

                // Isi data ke tampilan
                document.getElementById("eventTitle").innerText = data.event_title;
                document.getElementById("userName").innerText = data.user_name;
                document.getElementById("ticketClass").innerText = data.class;
                document.getElementById("ticketQty").innerText = data.quantity;
                document.getElementById("ticketStatus").innerText = data.status;

                resultDiv.style.display = "block";
                reader.stop(); // stop scanning setelah dapat hasil
            } catch (e) {
                alert("⚠️ QR Code tidak valid.");
            }
        }

        function onScanFailure(error) {
            // bisa dikosongin
        }

        reader.start(
            { facingMode: "environment" }, // kamera belakang
            { fps: 10, qrbox: 250 },
            onScanSuccess,
            onScanFailure
        );
    });
</script>
@endsection
