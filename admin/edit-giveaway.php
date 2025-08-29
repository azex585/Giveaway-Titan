<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Giveaway - GiveAways Titan Admin</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <style>
        :root {
            --primary-gold: #D4A642;
            --secondary-bronze: #8B5A2B;
            --dark-brown: #4B2E1A;
            --light-gold: #F5E6B8;
            --success: #28a745;
            --info: #17a2b8;
            --warning: #ffc107;
            --danger: #dc3545;
            --light: #f8f9fa;
            --dark: #343a40;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            color: var(--dark);
            line-height: 1.6;
        }
        .admin-layout { display: grid; grid-template-columns: 280px 1fr; min-height: 100vh; }
        .sidebar { background: linear-gradient(180deg, var(--dark-brown) 0%, var(--secondary-bronze) 100%); color: white; padding: 2rem 0; box-shadow: 2px 0 10px rgba(0,0,0,0.1);}
        .sidebar-brand { text-align: center; padding: 0 1.5rem 2rem; border-bottom: 1px solid rgba(255,255,255,0.1); margin-bottom: 2rem;}
        .sidebar-brand img { width: 50px; height: 50px; border-radius: 50%; margin-bottom: 1rem;}
        .sidebar-brand h2 { font-family: 'Playfair Display', serif; font-size: 1.5rem; font-weight: 600; color: var(--primary-gold);}
        .nav-menu { list-style: none; padding: 0 1rem;}
        .nav-item { margin-bottom: 0.5rem;}
        .nav-link { display: flex; align-items: center; padding: 0.75rem 1rem; color: rgba(255,255,255,0.8); text-decoration: none; border-radius: 8px; transition: all 0.3s ease;}
        .nav-link:hover, .nav-link.active { background: rgba(212, 166, 66, 0.2); color: var(--primary-gold); transform: translateX(5px);}
        .nav-link i { margin-right: 0.75rem; font-size: 1.1rem;}
        .main-content { padding: 2rem; overflow-y: auto;}
        .page-header { background: white; padding: 2rem; border-radius: 15px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); margin-bottom: 2rem; border-left: 4px solid var(--primary-gold);}
        .page-title { font-family: 'Playfair Display', serif; font-size: 2.5rem; font-weight: 600; color: var(--dark-brown); margin-bottom: 0.5rem;}
        .page-subtitle { color: #6c757d; font-size: 1.1rem;}
        .edit-form { background: white; padding: 2rem; border-radius: 15px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); max-width: 600px; margin: 0 auto; }
        .edit-form h3 { font-family: 'Playfair Display', serif; color: var(--dark-brown); margin-bottom: 1rem; }
        .form-group { margin-bottom: 1.2rem; display: flex; flex-direction: column; }
        .form-group label { font-weight: 500; margin-bottom: 0.5rem; color: var(--dark-brown); }
        .form-group input, .form-group textarea { padding: 0.75rem; border: 1px solid #e9ecef; border-radius: 8px; font-size: 1rem; }
        .form-group input[type="file"] { padding: 0.25rem; }
        .form-actions { display: flex; gap: 1rem; margin-top: 1rem; }
        .btn { padding: 0.7rem 1.5rem; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; font-size: 1rem; transition: all 0.3s ease; }
        .btn-primary { background: var(--primary-gold); color: white; }
        .btn-secondary { background: var(--info); color: white; }
        @media (max-width: 768px) {
            .admin-layout { grid-template-columns: 1fr; }
            .sidebar { display: none; }
            .main-content { padding: 1rem; }
            .edit-form { padding: 1rem; }
        }
    </style>
</head>
<body>
    <div class="admin-layout">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="sidebar-brand">
                <img src="../assets/brand images/icon.png" alt="GiveAways Titan">
                <h2>Admin Panel</h2>
            </div>
            <ul class="nav-menu">
                <li class="nav-item">
                    <a href="dashboard.php" class="nav-link">
                        <i class="bi bi-speedometer2"></i>
                        Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a href="draws.php" class="nav-link">
                        <i class="bi bi-shuffle"></i>
                        Draws
                    </a>
                </li>
                <li class="nav-item">
                    <a href="statistics.php" class="nav-link">
                        <i class="bi bi-bar-chart"></i>
                        Statistics
                    </a>
                </li>
                <li class="nav-item">
                    <a href="giveaways.php" class="nav-link active">
                        <i class="bi bi-gift"></i>
                        Giveaways
                    </a>
                </li>
                <li class="nav-item">
                    <a href="users.php" class="nav-link">
                        <i class="bi bi-people"></i>
                        Users
                    </a>
                </li>
                <li class="nav-item">
                    <a href="logout.php" class="nav-link">
                        <i class="bi bi-box-arrow-right"></i>
                        Logout
                    </a>
                </li>
            </ul>
        </div>
        <!-- Main Content -->
        <div class="main-content">
            <!-- Page Header -->
            <div class="page-header">
                <h1 class="page-title">Edit Giveaway</h1>
                <p class="page-subtitle">Modify the details of your giveaway</p>
            </div>
            <!-- Giveaway Photo -->
            <div style="text-align:center; margin-bottom:2rem;">
                <img src="../assets/brand images/icon.png" alt="Giveaway Photo" style="max-width:220px; max-height:220px; border-radius:15px; box-shadow:0 4px 20px rgba(0,0,0,0.08); background:#F5E6B8;">
            </div>
            <!-- Edit Giveaway Form -->
            <form class="edit-form" id="editGiveawayForm">
                <h3>Edit Giveaway</h3>
                <div class="form-group">
                    <label for="description">Description / Title</label>
                    <input type="text" id="description" name="description" value="iPhone 15 Pro Max" required>
                </div>
                <div class="form-group">
                    <label for="prize">Prize Value</label>
                    <input type="text" id="prize" name="prize" value="$1,200" required>
                </div>
                <div class="form-group">
                    <label for="date_begin">Start Date</label>
                    <input type="date" id="date_begin" name="date_begin" value="2025-08-20" required>
                </div>
                <div class="form-group">
                    <label for="date_end">End Date</label>
                    <input type="date" id="date_end" name="date_end" value="2025-09-10" required>
                </div>
                <div class="form-group">
                    <label for="max_participants">Max Participants</label>
                    <input type="number" id="max_participants" name="max_participants" value="500" min="1" required>
                </div>
                <div class="form-group">
                    <label for="max_winners">Max Winners</label>
                    <input type="number" id="max_winners" name="max_winners" value="1" min="1" required>
                </div>
                <div class="form-group">
                    <label for="image">Giveaway Image</label>
                    <input type="file" id="image" name="image" accept="image/*">
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Save Changes</button>
                    <a href="giveaways.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Cancel</a>
                </div>
            </form>
        </div>
    </div>
    <script>
        document.getElementById('editGiveawayForm').addEventListener('submit', function(e) {
            e.preventDefault();
            alert('This is a frontend demo. Backend integration required to save changes.');
        });
    </script>
</body>
</html>
