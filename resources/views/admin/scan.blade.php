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
        <p><strong>Ticket No:</strong> <span id="ticketQty"></span></p>
        <p><strong>Status:</strong> <span id="ticketStatus"></span></p>
    </div>
</div>

<script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const resultDiv = document.getElementById("result");
    const reader = new Html5Qrcode("reader");

    function onScanSuccess(decodedText, decodedResult) {
        try {
            const data = JSON.parse(decodedText);
            console.log("QR Data:", data);

            function getValue(...keys) {
                for (const key of keys) {
                    if (data[key] !== undefined && data[key] !== null && data[key] !== "") {
                        return data[key];
                    }
                }
                return "N/A";
            }

            document.getElementById("eventTitle").innerText = getValue("event_title", "event", "title");
            document.getElementById("userName").innerText = getValue("user_name", "user", "name");
            document.getElementById("ticketClass").innerText = getValue("class", "ticket_class", "category");
            document.getElementById("ticketQty").innerText = getValue("quantity", "qty", "jumlah", "tickets", "count", "total", "ticket_number");
            document.getElementById("ticketStatus").innerText = getValue("status", "ticket_status", "state");

            resultDiv.style.display = "block";
            reader.stop();
        } catch (e) {
            alert("⚠️ QR Code tidak valid atau format JSON salah.");
            console.error(e);
        }
    }

    reader.start(
        { facingMode: "environment" },
        { fps: 10, qrbox: 250 },
        onScanSuccess,
        (error) => {}
    );
});
</script>
@endsection
