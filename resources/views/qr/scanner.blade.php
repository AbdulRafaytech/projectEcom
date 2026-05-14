@extends('layouts.app')

@section('content')
<div class="container text-center py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card glass p-5">
                <h2 class="fw-bold mb-4">QR <span class="text-accent">Scanner</span></h2>
                <p class="text-secondary mb-4">Scan the QR code on your table to access the restaurant's menu and order directly.</p>

                <div class="position-relative mx-auto mb-4" style="width: 300px; height: 300px; border: 2px solid var(--accent-color); border-radius: 20px; overflow: hidden;">
                    <!-- Simulated Camera View -->
                    <div class="w-100 h-100 bg-dark d-flex align-items-center justify-content-center overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1595079676339-1534801ad6cf?w=500&auto=format&fit=crop&q=60&ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxzZWFyY2h8NHx8cmVzdGF1cmFudCUyMHRhYmxlfGVufDB8fDB8fDA%3D" class="w-100 h-100" style="object-fit: cover; opacity: 0.5;">
                        <div class="position-absolute w-75 h-75 border border-accent border-4 opacity-50" style="border-style: dashed !important;"></div>
                        <!-- Scanning Animation Line -->
                        <div class="position-absolute w-100 bg-accent opacity-75 shadow-lg" id="scan-line" style="height: 2px; top: 0;"></div>
                    </div>
                </div>

                <div id="scan-status" class="mb-4">
                    <span class="badge bg-secondary p-2"><i class="bi bi-camera me-2"></i> Initializing Camera...</span>
                </div>

                <button class="btn btn-primary btn-lg w-100" onclick="simulateScan()">
                    <i class="bi bi-qr-code"></i> Mock Scan Code
                </button>
            </div>
        </div>
    </div>
</div>

<style>
#scan-line {
    animation: scan 3s linear infinite;
}

@keyframes scan {
    0% { top: 0; }
    50% { top: 100%; }
    100% { top: 0; }
}

.border-accent {
    border-color: var(--accent-color) !important;
}
</style>

<script>
function simulateScan() {
    const status = document.getElementById('scan-status');
    status.innerHTML = '<span class="badge bg-warning text-dark p-2"><i class="bi bi-hourglass-split me-2"></i> Scanning...</span>';

    setTimeout(() => {
        status.innerHTML = '<span class="badge bg-success p-2"><i class="bi bi-check-circle me-2"></i> Code Detected!</span>';

        setTimeout(() => {
            // Redirect to a random restaurant (e.g. Burger King)
            window.location.href = "{{ route('restaurants.show', 1) }}";
        }, 1000);
    }, 2000);
}

// Initial status update
setTimeout(() => {
    document.getElementById('scan-status').innerHTML = '<span class="badge bg-info p-2"><i class="bi bi-eye me-2"></i> Ready to scan</span>';
}, 1500);
</script>
@endsection
