<?php
session_start();

// Check karein ki kya admin session set hai
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Daunify</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            --accent-color: #3b82f6;
            --home-gradient: linear-gradient(45deg, #10b981, #3b82f6);
        }

        body {
            background: #f8fafc;
            font-family: 'Plus Jakarta Sans', sans-serif;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            overflow: hidden;
        }

        /* Abstract Background shapes */
        .bg-shape {
            position: absolute;
            z-index: -1;
            filter: blur(80px);
            border-radius: 50%;
        }
        .shape-1 { width: 300px; height: 300px; background: rgba(59, 130, 246, 0.1); top: -10%; left: -10%; }
        .shape-2 { width: 400px; height: 400px; background: rgba(147, 51, 234, 0.1); bottom: -10%; right: -10%; }

        .dashboard-container {
            width: 100%;
            max-width: 900px;
            padding: 20px;
            text-align: center;
        }

        .welcome-text {
            color: #1e293b;
            font-weight: 800;
            font-size: 2.5rem;
            margin-bottom: 10px;
        }

        .admin-badge {
            background: #dbeafe;
            color: #1e40af;
            padding: 5px 15px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.9rem;
            display: inline-block;
            margin-bottom: 40px;
        }

        .action-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 25px;
            margin-top: 20px;
            margin-bottom: 30px;
        }

        .nav-card {
            background: white;
            padding: 40px 30px;
            border-radius: 24px;
            text-decoration: none;
            color: #334155;
            border: 1px solid #e2e8f0;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            display: flex;
            flex-direction: column;
            align-items: center;
            box-shadow: 0 10px 25px rgba(0,0,0,0.02);
        }

        .nav-card i {
            font-size: 2.5rem;
            margin-bottom: 15px;
            color: var(--accent-color);
            transition: 0.3s;
        }

        .nav-card span {
            font-weight: 700;
            font-size: 1.2rem;
        }

        .nav-card:hover {
            transform: translateY(-12px);
            box-shadow: 0 20px 40px rgba(59, 130, 246, 0.12);
            border-color: var(--accent-color);
            color: var(--accent-color);
        }

        .nav-card:hover i { transform: scale(1.2); }

        /* Home Page Button */
        .home-btn {
            background: var(--home-gradient);
            color: white;
            text-decoration: none;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 12px 30px;
            border-radius: 50px;
            transition: 0.3s;
            box-shadow: 0 10px 20px rgba(16, 185, 129, 0.2);
            margin-bottom: 15px;
        }

        .home-btn:hover {
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(16, 185, 129, 0.3);
        }

        .logout-btn {
            color: #ef4444;
            text-decoration: none;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px;
            transition: 0.3s;
            font-size: 0.9rem;
        }

        .logout-btn:hover {
            opacity: 0.8;
        }

        .stagger-in {
            animation: slideUp 0.8s ease forwards;
            opacity: 0;
        }

        @keyframes slideUp {
            from { transform: translateY(30px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
    </style>
</head>
<body>

<div class="bg-shape shape-1"></div>
<div class="bg-shape shape-2"></div>

<div class="dashboard-container text-center">
    <div class="stagger-in" style="animation-delay: 0.1s;">
        <h1 class="welcome-text">Hello, <?php echo ucwords($_SESSION['admin']); ?>!</h1>
        <span class="admin-badge"><i class="bi bi-patch-check-fill me-1"></i> Daunify System Admin</span>
    </div>

    <div class="action-grid">
        <a href="add_property.php" class="nav-card stagger-in" style="animation-delay: 0.2s;">
            <i class="bi bi-building-add"></i>
            <span>Add Property</span>
            <small class="text-muted mt-2">Create new property listings</small>
        </a>

        <a href="add_locality.php" class="nav-card stagger-in" style="animation-delay: 0.3s;">
            <i class="bi bi-geo-alt"></i>
            <span>Add Locality</span>
            <small class="text-muted mt-2">Manage project locations</small>
        </a>
    </div>

    <div class="stagger-in" style="animation-delay: 0.4s;">
        <a href="index.php" class="home-btn">
            <i class="bi bi-house-door-fill"></i> View Website Home
        </a>
        
        <br>
        
        <a href="logout.php" class="logout-btn">
            <i class="bi bi-box-arrow-right"></i> Secure Logout
        </a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>