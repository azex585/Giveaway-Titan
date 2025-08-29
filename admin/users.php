<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users Management - GiveAways Titan Admin</title>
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
        .users-list { display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 1.5rem; }
        .user-card { background: white; border-radius: 15px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); padding: 1.5rem; display: flex; flex-direction: column; }
        .user-avatar { width: 60px; height: 60px; border-radius: 50%; background: var(--primary-gold); display: flex; align-items: center; justify-content: center; color: var(--dark-brown); font-weight: bold; font-size: 1.5rem; margin-bottom: 1rem; }
        .user-name { font-family: 'Playfair Display', serif; font-size: 1.2rem; font-weight: 600; color: var(--dark-brown); margin-bottom: 0.25rem; }
        .user-meta { font-size: 0.95rem; color: #6c757d; margin-bottom: 0.5rem; }
        .badge { display: inline-block; padding: 0.3rem 1rem; border-radius: 20px; font-size: 0.85rem; font-weight: 600; margin-bottom: 0.5rem; }
        .badge-online { background: var(--success); color: white; }
        .badge-offline { background: var(--info); color: white; }
        .badge-banned { background: var(--danger); color: white; }
        .badge-unban { background: var(--warning); color: var(--dark-brown); }
        .user-summary { background: var(--light-gold); border-radius: 10px; padding: 1rem; margin-bottom: 2rem; color: var(--dark-brown); font-size: 1.1rem; }
        @media (max-width: 768px) {
            .admin-layout { grid-template-columns: 1fr; }
            .sidebar { display: none; }
            .main-content { padding: 1rem; }
            .users-list { grid-template-columns: 1fr; }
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
                    <a href="giveaways.php" class="nav-link">
                        <i class="bi bi-gift"></i>
                        Giveaways
                    </a>
                </li>
                <li class="nav-item">
                    <a href="users.php" class="nav-link active">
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
                <h1 class="page-title">Users Management</h1>
                <p class="page-subtitle">View users by category and review their status</p>
            </div>
            <!-- User Summary -->
            <div class="user-summary">
                <strong>Summary:</strong> Total Users: 3,825 &nbsp;|&nbsp; Online: 120 &nbsp;|&nbsp; Offline: 3,650 &nbsp;|&nbsp; Banned: 55 &nbsp;|&nbsp; Unban Requests: 7
            </div>
            <!-- Tabs for filtering users -->
            <div class="tabs">
                <button class="tab-btn active" data-tab="online">Online</button>
                <button class="tab-btn" data-tab="offline">Offline</button>
                <button class="tab-btn" data-tab="banned">Banned</button>
                <button class="tab-btn" data-tab="unban">Unban Requests</button>
                <button class="tab-btn" data-tab="all">All</button>
            </div>
            <!-- Users List -->
            <div class="users-list" id="usersList">
                <!-- User cards will be rendered by JS -->
            </div>
            <!-- Pagination -->
            <div id="pagination" style="margin-top:2rem; display:flex; justify-content:center; gap:0.5rem;"></div>
        </div>
    </div>
    <script>
        // Demo user data (expand as needed)
        const demoUsers = [];
        for(let i=1;i<=400;i++){
            let status = 'offline';
            if(i%10===0) status = 'online';
            if(i%25===0) status = 'banned';
            if(i%50===0) status = 'unban';
            demoUsers.push({
                id: i,
                name: `User ${i}`,
                avatar: `U${i}`,
                status,
                joined: `2025-08-${(i%30+1).toString().padStart(2,'0')}`
            });
        }

        const tabBtns = document.querySelectorAll('.tab-btn');
        const usersList = document.getElementById('usersList');
        const pagination = document.getElementById('pagination');
        let currentTab = 'online';
        let currentPage = 1;
        const USERS_PER_PAGE = 100;

        function renderUsers() {
            usersList.innerHTML = '';
            let filtered = demoUsers.filter(u => currentTab==='all' || u.status===currentTab);
            let totalPages = Math.ceil(filtered.length/USERS_PER_PAGE);
            let start = (currentPage-1)*USERS_PER_PAGE;
            let end = start+USERS_PER_PAGE;
            filtered.slice(start,end).forEach(u => {
                const card = document.createElement('div');
                card.className = 'user-card';
                card.setAttribute('data-status',u.status);
                card.innerHTML = `
                    <div class="user-avatar">${u.avatar}</div>
                    <span class="badge badge-${u.status}">${u.status.charAt(0).toUpperCase()+u.status.slice(1)}</span>
                    <div class="user-name">${u.name}</div>
                    <div class="user-meta">ID: ${u.id} &nbsp;|&nbsp; Joined: ${u.joined}</div>
                `;
                usersList.appendChild(card);
            });
            // Pagination
            pagination.innerHTML = '';
            for(let p=1;p<=totalPages;p++){
                const btn = document.createElement('button');
                btn.textContent = p;
                btn.className = 'tab-btn'+(p===currentPage?' active':'');
                btn.onclick = ()=>{currentPage=p;renderUsers();};
                pagination.appendChild(btn);
            }
        }

        tabBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                tabBtns.forEach(b => b.classList.remove('active'));
                this.classList.add('active');
                currentTab = this.getAttribute('data-tab');
                currentPage = 1;
                renderUsers();
            });
        });

        renderUsers();
    </script>
</body>
</html>
