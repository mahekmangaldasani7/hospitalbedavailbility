<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Our Services</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .services { padding: 50px 0; }
        .service-card { transition: transform 0.3s; }
        .service-card:hover { transform: translateY(-10px); box-shadow: 0 10px 20px rgba(0,0,0,0.2); }
        h2 { text-align:center; margin-bottom:50px; }
    </style>
</head>
<body>

<div class="container services">
    <h2>Our Hospital Services</h2>
    <div class="row g-4">
        <div class="col-md-4">
            <div class="card service-card text-center p-4">
                <i class="fa-solid fa-bed fa-3x mb-3 text-primary"></i>
                <h5>Bed Management</h5>
                <p>Real-time bed availability monitoring and updates for efficient patient management.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card service-card text-center p-4">
                <i class="fa-solid fa-user-doctor fa-3x mb-3 text-primary"></i>
                <h5>Medical Consultation</h5>
                <p>Access expert doctors for consultations and medical guidance at your convenience.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card service-card text-center p-4">
                <i class="fa-solid fa-hospital fa-3x mb-3 text-primary"></i>
                <h5>Emergency Services</h5>
                <p>Quick emergency response and ambulance services to ensure timely medical help.</p>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>