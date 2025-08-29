<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Draws Management - GiveAways Titan Admin</title>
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
		.draws-list { display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 1.5rem; }
		.draw-card { background: white; border-radius: 15px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); padding: 1.5rem; display: flex; flex-direction: column; cursor: pointer; transition: box-shadow 0.2s; }
		.draw-card:hover { box-shadow: 0 8px 30px rgba(75,46,26,0.15); }
		.draw-title { font-family: 'Playfair Display', serif; font-size: 1.3rem; font-weight: 600; color: var(--dark-brown); margin-bottom: 0.5rem; }
		.draw-details { font-size: 0.95rem; color: #6c757d; margin-bottom: 0.5rem; }
		.draw-meta { display: flex; gap: 1.5rem; margin-bottom: 0.5rem; font-size: 0.95rem; }
		.badge-waiting { background: var(--warning); color: var(--dark-brown); display: inline-block; padding: 0.3rem 1rem; border-radius: 20px; font-size: 0.85rem; font-weight: 600; margin-bottom: 0.5rem; }
		@media (max-width: 768px) {
			.admin-layout { grid-template-columns: 1fr; }
			.sidebar { display: none; }
			.main-content { padding: 1rem; }
			.draws-list { grid-template-columns: 1fr; }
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
					<a href="draws.php" class="nav-link active">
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
					<a href="giveaways.php" class="nav-link">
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
				<h1 class="page-title">Draws Management</h1>
				<p class="page-subtitle">Select winners for giveaways waiting for draw</p>
			</div>
			<!-- Draws List -->
			<div class="draws-list" id="drawsList">
				<!-- Cards will be rendered by JS -->
			</div>
		</div>
	</div>
	<script>
		// Demo giveaways waiting for draw
		const waitingDraws = [
			{
				id: 1,
				title: 'iPhone 15 Pro Max',
				prize: '$1,200',
				participants: 500,
				winners: 1,
				description: 'Win the latest iPhone!',
				date: 'Aug 20, 2025 - Sep 10, 2025'
			},
			{
				id: 2,
				title: 'Gaming Setup Bundle',
				prize: '$2,000',
				participants: 1000,
				winners: 3,
				description: 'Ultimate gaming setup!',
				date: 'Aug 1, 2025 - Aug 25, 2025'
			}
		];
		const drawsList = document.getElementById('drawsList');
		waitingDraws.forEach(draw => {
			const card = document.createElement('div');
			card.className = 'draw-card';
			card.onclick = ()=>{window.location.href = `select-winner.php?id=${draw.id}`;};
			card.innerHTML = `
				<span class="badge-waiting">Waiting for Draw</span>
				<div class="draw-title">${draw.title}</div>
				<div class="draw-details">Prize: ${draw.prize}</div>
				<div class="draw-meta">
					<span><i class="bi bi-people"></i> Participants: ${draw.participants}</span>
					<span><i class="bi bi-trophy"></i> Winners: ${draw.winners}</span>
				</div>
				<div class="draw-details">${draw.description}</div>
				<div class="draw-details"><i class="bi bi-calendar"></i> ${draw.date}</div>
			`;
			drawsList.appendChild(card);
		});
	</script>
</body>
</html>
