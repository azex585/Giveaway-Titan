<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Select Winner - GiveAways Titan Admin</title>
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
		.giveaway-summary { background: var(--light-gold); border-radius: 10px; padding: 1rem; margin-bottom: 2rem; color: var(--dark-brown); font-size: 1.1rem; }
		.participants-table { width: 100%; border-collapse: collapse; background: white; border-radius: 15px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); margin-bottom: 2rem; }
		.participants-table th, .participants-table td { padding: 1rem; text-align: left; border-bottom: 1px solid #e9ecef; }
		.participants-table th { background: var(--light-gold); font-weight: 600; color: var(--dark-brown); }
		.profile-photo { width: 40px; height: 40px; border-radius: 50%; object-fit: cover; background: var(--primary-gold); }
		.export-btn { padding: 0.7rem 1.5rem; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; font-size: 1rem; background: var(--primary-gold); color: white; margin-bottom: 2rem; }
		@media (max-width: 768px) {
			.admin-layout { grid-template-columns: 1fr; }
			.sidebar { display: none; }
			.main-content { padding: 1rem; }
			.participants-table th, .participants-table td { padding: 0.5rem; }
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
				<h1 class="page-title">Select Winner</h1>
				<p class="page-subtitle">Review all participants and export the list for integrity</p>
			</div>
			<!-- Giveaway Photo and Info -->
			<div style="display:flex;align-items:center;gap:2rem;margin-bottom:2rem;flex-wrap:wrap;">
				<img id="giveawayPhoto" src="../assets/brand images/icon.png" alt="Giveaway Photo" style="max-width:120px;max-height:120px;border-radius:15px;box-shadow:0 4px 20px rgba(0,0,0,0.08);background:#F5E6B8;">
				<div>
					<div class="giveaway-summary" id="giveawaySummary"></div>
					<div style="font-size:1.1rem;color:var(--dark-brown);margin-bottom:0.5rem;">
						<strong>Participants:</strong> <span id="participantsCount"></span> &nbsp;|&nbsp; <strong>Winners:</strong> <span id="winnersCount"></span>
					</div>
				</div>
			</div>
			<!-- Select Winner(s) Button -->
			<button id="selectWinnerBtn" class="export-btn" style="margin-bottom:1rem;"></button>
			<!-- Export PDF Button -->
			<button class="export-btn" onclick="alert('PDF export is a backend feature.');"><i class="bi bi-file-earmark-pdf"></i> Export PDF</button>
			<!-- Participants Table -->
			<table class="participants-table" id="participantsTable">
				<thead>
					<tr>
						<th>Entry #</th>
						<th>Profile Photo</th>
						<th>Username</th>
						<th>Entry Date & Time</th>
					</tr>
				</thead>
				<tbody>
					<!-- Filled by JS -->
				</tbody>
			</table>
		</div>
	</div>
	<script>
		// Demo: Get giveaway ID from URL
		const urlParams = new URLSearchParams(window.location.search);
		const giveawayId = urlParams.get('id') || 1;
		// Demo giveaways
		const giveaways = {
			1: {
				title: 'iPhone 15 Pro Max',
				prize: '$1,200',
				description: 'Win the latest iPhone!',
				date: 'Aug 20, 2025 - Sep 10, 2025',
				photo: '../assets/brand images/icon.png',
				winners: 1
			},
			2: {
				title: 'Gaming Setup Bundle',
				prize: '$2,000',
				description: 'Ultimate gaming setup!',
				date: 'Aug 1, 2025 - Aug 25, 2025',
				photo: '../assets/brand images/icon.png',
				winners: 3
			}
		};
		// Demo participants
		const participants = [];
		for(let i=1;i<=50;i++){
			participants.push({
				entry: i,
				username: `user${i}`,
				photo: '../assets/brand images/icon.png',
				date: `2025-08-${(i%30+1).toString().padStart(2,'0')} ${(8+i%12).toString().padStart(2,'0')}:${(i%60).toString().padStart(2,'0')}`
			});
		}
		// Fill giveaway summary and info
		const g = giveaways[giveawayId];
		document.getElementById('giveawaySummary').innerHTML = `
			<strong>${g.title}</strong><br>
			Prize: ${g.prize}<br>
			<span>${g.description}</span><br>
			<i class="bi bi-calendar"></i> ${g.date}
		`;
		document.getElementById('giveawayPhoto').src = g.photo;
		document.getElementById('participantsCount').textContent = participants.length;
		document.getElementById('winnersCount').textContent = g.winners;
		// Select Winner(s) Button
		const selectBtn = document.getElementById('selectWinnerBtn');
		selectBtn.innerHTML = `<i class="bi bi-star"></i> Select ${g.winners === 1 ? 'Winner' : 'Winners'}`;
		selectBtn.onclick = function(){ alert('Winner selection will be implemented in backend.'); };
		// Fill participants table
		const tbody = document.getElementById('participantsTable').querySelector('tbody');
		participants.forEach(p => {
			const tr = document.createElement('tr');
			tr.innerHTML = `
				<td>${p.entry}</td>
				<td><img src="${p.photo}" alt="Profile" class="profile-photo"></td>
				<td>${p.username}</td>
				<td>${p.date}</td>
			`;
			tbody.appendChild(tr);
		});
	</script>
</body>
</html>
