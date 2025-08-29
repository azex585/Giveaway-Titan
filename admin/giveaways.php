<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Giveaways Management - GiveAways Titan Admin</title>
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
		.tabs { display: flex; gap: 1rem; margin-bottom: 2rem; }
		.tab-btn { padding: 0.5rem 1.5rem; border: 2px solid var(--primary-gold); background: transparent; color: var(--primary-gold); border-radius: 25px; cursor: pointer; font-weight: 500; transition: all 0.3s ease; }
		.tab-btn.active, .tab-btn:hover { background: var(--primary-gold); color: white; }
		.giveaway-form { background: white; padding: 2rem; border-radius: 15px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); margin-bottom: 2rem; }
		.giveaway-form h3 { font-family: 'Playfair Display', serif; color: var(--dark-brown); margin-bottom: 1rem; }
		.form-row { display: flex; gap: 1.5rem; margin-bottom: 1rem; }
		.form-group { flex: 1; display: flex; flex-direction: column; }
		.form-group label { font-weight: 500; margin-bottom: 0.5rem; color: var(--dark-brown); }
		.form-group input, .form-group textarea { padding: 0.75rem; border: 1px solid #e9ecef; border-radius: 8px; font-size: 1rem; }
		.form-group input[type="file"] { padding: 0.25rem; }
		.form-actions { display: flex; gap: 1rem; margin-top: 1rem; }
	.btn { padding: 0.3rem 0.7rem; border: none; border-radius: 6px; font-weight: 500; cursor: pointer; font-size: 0.95rem; transition: all 0.3s ease; }
		.btn-primary { background: var(--primary-gold); color: white; }
		.btn-secondary { background: var(--info); color: white; }
		.btn-danger { background: var(--danger); color: white; }
		.btn-warning { background: var(--warning); color: var(--dark-brown); }
		.giveaways-list { display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 1.5rem; }
		.giveaway-card { background: white; border-radius: 15px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); padding: 1.5rem; display: flex; flex-direction: column; }
		.giveaway-image { width: 100%; height: 180px; object-fit: cover; border-radius: 10px; margin-bottom: 1rem; background: var(--light-gold); }
		.giveaway-title { font-family: 'Playfair Display', serif; font-size: 1.3rem; font-weight: 600; color: var(--dark-brown); margin-bottom: 0.5rem; }
		.giveaway-details { font-size: 0.95rem; color: #6c757d; margin-bottom: 0.5rem; }
		.giveaway-meta { display: flex; gap: 1.5rem; margin-bottom: 0.5rem; font-size: 0.95rem; }
		.giveaway-actions { display: flex; gap: 0.5rem; margin-top: 1rem; }
		.badge { display: inline-block; padding: 0.3rem 1rem; border-radius: 20px; font-size: 0.85rem; font-weight: 600; margin-bottom: 0.5rem; }
		.badge-running { background: var(--success); color: white; }
		.badge-ended { background: var(--danger); color: white; }
		.badge-waiting { background: var(--warning); color: var(--dark-brown); }
		@media (max-width: 768px) {
			.admin-layout { grid-template-columns: 1fr; }
			.sidebar { display: none; }
			.main-content { padding: 1rem; }
			.giveaways-list { grid-template-columns: 1fr; }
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
				<h1 class="page-title">Giveaways Management</h1>
				<p class="page-subtitle">Create, manage, and review all platform giveaways</p>
			</div>
			<!-- Create Giveaway Form -->
			<form class="giveaway-form" id="giveawayForm">
				<h3>Create a New Giveaway</h3>
				<div class="form-row">
					<div class="form-group">
						<label for="description">Description / Title</label>
						<input type="text" id="description" name="description" required>
					</div>
					<div class="form-group">
						<label for="prize">Prize Value</label>
						<input type="text" id="prize" name="prize" required>
					</div>
				</div>
				<div class="form-row">
					<div class="form-group">
						<label for="date_begin">Start Date</label>
						<input type="date" id="date_begin" name="date_begin" required>
					</div>
					<div class="form-group">
						<label for="date_end">End Date</label>
						<input type="date" id="date_end" name="date_end" required>
					</div>
				</div>
				<div class="form-row">
					<div class="form-group">
						<label for="max_participants">Max Participants</label>
						<input type="number" id="max_participants" name="max_participants" min="1" required>
					</div>
					<div class="form-group">
						<label for="max_winners">Max Winners</label>
						<input type="number" id="max_winners" name="max_winners" min="1" required>
					</div>
				</div>
				<div class="form-row">
					<div class="form-group">
						<label for="image">Giveaway Image</label>
						<input type="file" id="image" name="image" accept="image/*">
					</div>
				</div>
				<div class="form-actions">
					<button type="submit" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Create Giveaway</button>
				</div>
			</form>
			<!-- Tabs for filtering giveaways -->
			<div class="tabs">
				<button class="tab-btn active" data-tab="running">Running</button>
				<button class="tab-btn" data-tab="ended">Ended</button>
				<button class="tab-btn" data-tab="waiting">Waiting for Draw</button>
				<button class="tab-btn" data-tab="all">All</button>
			</div>
			<!-- Giveaways List -->
			<div class="giveaways-list" id="giveawaysList">
				<!-- Example Giveaway Card (repeat for each giveaway) -->
				<div class="giveaway-card" data-status="running">
					<img src="../assets/brand images/icon.png" alt="Giveaway" class="giveaway-image">
					<span class="badge badge-running">Running</span>
					<div class="giveaway-title">iPhone 15 Pro Max</div>
					<div class="giveaway-details">Prize: $1,200</div>
					<div class="giveaway-meta">
						<span><i class="bi bi-calendar"></i> Aug 20, 2025 - Sep 10, 2025</span>
						<span><i class="bi bi-people"></i> Max Participants: 500</span>
						<span><i class="bi bi-trophy"></i> Max Winners: 1</span>
					</div>
					<div class="giveaway-details">"Win the latest iPhone!"</div>
					<div class="giveaway-actions">
						<a href="edit-giveaway.php?id=1" class="btn btn-secondary"><i class="bi bi-pencil"></i> Modify</a>
					</div>
				</div>
				<div class="giveaway-card" data-status="ended">
					<img src="../assets/brand images/icon.png" alt="Giveaway" class="giveaway-image">
					<span class="badge badge-ended">Ended</span>
					<div class="giveaway-title">MacBook Air M2</div>
					<div class="giveaway-details">Prize: $999</div>
					<div class="giveaway-meta">
						<span><i class="bi bi-calendar"></i> Jul 10, 2025 - Aug 1, 2025</span>
						<span><i class="bi bi-people"></i> Max Participants: 300</span>
						<span><i class="bi bi-trophy"></i> Max Winners: 1</span>
					</div>
					<div class="giveaway-details">"Win a MacBook Air!"</div>
					<div class="giveaway-actions">
						<a href="edit-giveaway.php?id=2" class="btn btn-secondary"><i class="bi bi-pencil"></i> Modify</a>
					</div>
				</div>
				<div class="giveaway-card" data-status="waiting">
					<img src="../assets/brand images/icon.png" alt="Giveaway" class="giveaway-image">
					<span class="badge badge-waiting">Waiting for Draw</span>
					<div class="giveaway-title">Gaming Setup Bundle</div>
					<div class="giveaway-details">Prize: $2,000</div>
					<div class="giveaway-meta">
						<span><i class="bi bi-calendar"></i> Aug 1, 2025 - Aug 25, 2025</span>
						<span><i class="bi bi-people"></i> Max Participants: 1000</span>
						<span><i class="bi bi-trophy"></i> Max Winners: 3</span>
					</div>
					<div class="giveaway-details">"Ultimate gaming setup!"</div>
					<div class="giveaway-actions">
						<a href="edit-giveaway.php?id=3" class="btn btn-secondary"><i class="bi bi-pencil"></i> Modify</a>
					</div>
				</div>
			</div>
		</div>
	</div>
	<script>
		// Tab filtering logic (frontend only)
		const tabBtns = document.querySelectorAll('.tab-btn');
		const giveawaysList = document.getElementById('giveawaysList');
		tabBtns.forEach(btn => {
			btn.addEventListener('click', function() {
				tabBtns.forEach(b => b.classList.remove('active'));
				this.classList.add('active');
				const tab = this.getAttribute('data-tab');
				Array.from(giveawaysList.children).forEach(card => {
					if (tab === 'all' || card.getAttribute('data-status') === tab) {
						card.style.display = '';
					} else {
						card.style.display = 'none';
					}
				});
			});
		});
		// Form submit (frontend only, no backend)
		document.getElementById('giveawayForm').addEventListener('submit', function(e) {
			e.preventDefault();
			alert('Giveaway creation is a frontend demo. Backend integration required.');
		});
	</script>
</body>
</html>
