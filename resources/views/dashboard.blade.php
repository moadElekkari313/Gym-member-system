<x-app-layout>
    <style>
        :root {
            --bg-gradient-start: #f0f9ff;
            --bg-gradient-end: #e0f2fe;
            --baby-blue-accent: #bae6fd;
            --primary-blue: #0284c7;
            --primary-dark: #0c4a6e;
            --text-main: #0f172a;
            --text-muted: #64748b;
            --success-green: #10b981;
            --glass-bg: rgba(255, 255, 255, 0.7);
            --glass-border: 1px solid rgba(255, 255, 255, 0.8);
            --shadow-soft: 0 10px 40px -10px rgba(14, 165, 233, 0.15);
            --shadow-hover: 0 20px 50px -10px rgba(14, 165, 233, 0.25);
            --radius-xl: 24px;
        }

        .dashboard-wrapper {
            background: linear-gradient(135deg, var(--bg-gradient-start) 0%, var(--bg-gradient-end) 100%);
            min-height: calc(100vh - 65px); 
            color: var(--text-main);
            background-image: 
                radial-gradient(at 0% 0%, rgba(255,255,255,0.8) 0%, transparent 50%),
                radial-gradient(at 100% 100%, rgba(186, 230, 253, 0.6) 0%, transparent 50%);
            background-attachment: fixed;
            padding: 2rem;
            font-family: 'Segoe UI', Inter, system-ui, sans-serif;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 3rem;
            animation: slideDown 0.6s ease-out;
            max-width: 1200px;
            margin-left: auto;
            margin-right: auto;
        }

        .header-text h1 {
            font-size: 2.25rem;
            font-weight: 800;
            color: var(--primary-dark);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .header-text p { color: var(--text-muted); margin-top: 4px; }

        .live-badge {
            background: rgba(255, 255, 255, 0.6);
            backdrop-filter: blur(10px);
            border: 1px solid var(--primary-blue);
            color: var(--primary-blue);
            padding: 0.5rem 1rem;
            border-radius: 100px;
            font-size: 0.85rem;
            font-weight: 700;
            text-transform: uppercase;
            display: flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 12px rgba(2, 132, 199, 0.1);
        }

        .live-dot {
            width: 8px; height: 8px; background: var(--primary-blue);
            border-radius: 50%; animation: pulse 1.5s infinite;
        }

        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-bottom: 2.5rem;
            max-width: 1200px;
            margin-left: auto;
            margin-right: auto;
        }

        .card {
            background: var(--glass-bg);
            backdrop-filter: blur(20px);
            border: var(--glass-border);
            border-radius: var(--radius-xl);
            padding: 2rem;
            box-shadow: var(--shadow-soft);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            animation: fadeInUp 0.6s ease-out forwards;
            opacity: 0;
        }

        .card:hover { transform: translateY(-5px); box-shadow: var(--shadow-hover); background: rgba(255, 255, 255, 0.85); }
        .card::after {
            content: ''; position: absolute; top: 0; left: 0; right: 0; height: 3px;
            background: linear-gradient(90deg, var(--primary-blue), var(--baby-blue-accent));
            opacity: 0; transition: opacity 0.3s ease;
        }
        .card:hover::after { opacity: 1; }

        .card-top { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1.5rem; }
        .label { font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.08em; font-weight: 700; color: var(--primary-blue); }
        .icon-wrapper { width: 48px; height: 48px; background: #f0f9ff; color: var(--primary-blue); border-radius: 14px; display: flex; align-items: center; justify-content: center; }
        .value { font-size: 2.75rem; font-weight: 800; color: var(--primary-dark); line-height: 1; margin-bottom: 0.5rem; }
        .subtext { font-size: 0.9rem; color: var(--text-muted); display: flex; align-items: center; gap: 6px; }
        .trend-up { color: var(--success-green); font-weight: 600; }

        .mini-chart { width: 100%; height: 50px; margin-top: 10px; }
        .chart-line { fill: none; stroke: var(--primary-blue); stroke-width: 2.5; stroke-linecap: round; stroke-linejoin: round; stroke-dasharray: 300; stroke-dashoffset: 300; animation: drawLine 2s ease-out forwards 0.5s; }

        .status-box {
            display: inline-flex; align-items: center; gap: 10px; padding: 8px 16px;
            background: rgba(16, 185, 129, 0.1); border-radius: 12px; color: var(--success-green);
            font-weight: 700; font-size: 1rem; border: 1px solid rgba(16, 185, 129, 0.2); margin-top: 5px;
        }

        .feed-section {
            background: var(--glass-bg); backdrop-filter: blur(20px); border: var(--glass-border);
            border-radius: var(--radius-xl); padding: 2rem; box-shadow: var(--shadow-soft);
            animation: fadeInUp 0.6s ease-out forwards 0.4s; opacity: 0;
            max-width: 1200px; margin-left: auto; margin-right: auto;
        }
        .feed-header { margin-bottom: 1.5rem; padding-bottom: 1rem; border-bottom: 1px solid rgba(0,0,0,0.05); font-weight: 700; color: var(--primary-dark); font-size: 1.1rem; }
        .activity-list { list-style: none; }
        .activity-item { display: flex; align-items: center; padding: 1rem; border-radius: 12px; transition: all 0.2s; margin-bottom: 0.5rem; }
        .activity-item:hover { background: rgba(255, 255, 255, 0.5); transform: translateX(4px); }
        .avatar { width: 42px; height: 42px; border-radius: 50%; object-fit: cover; border: 2px solid white; box-shadow: 0 2px 8px rgba(0,0,0,0.08); margin-right: 1rem; }
        .info { flex: 1; }
        .info strong { color: var(--primary-dark); font-weight: 600; }
        .info span { color: var(--text-muted); font-size: 0.95rem; display: block; }
        .time { font-size: 0.8rem; color: var(--text-muted); background: rgba(0,0,0,0.03); padding: 4px 8px; border-radius: 6px; }

        @keyframes pulse { 0% { transform: scale(1); box-shadow: 0 0 0 0 rgba(2, 132, 199, 0.4); } 70% { transform: scale(1.1); box-shadow: 0 0 0 6px rgba(2, 132, 199, 0); } 100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(2, 132, 199, 0); } }
        @keyframes slideDown { from { opacity: 0; transform: translateY(-20px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes drawLine { to { stroke-dashoffset: 0; } }

        @media (max-width: 768px) {
            .header { flex-direction: column; align-items: flex-start; gap: 1rem; }
            .value { font-size: 2.25rem; }
        }
    </style>

    <div class="dashboard-wrapper">
        
        <header class="header">
            <div class="header-text">
                <h1>
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" color="var(--primary-blue)">
    <rect x="3" y="3" width="7" height="7"></rect>
    <rect x="14" y="3" width="7" height="7"></rect>
    <rect x="14" y="14" width="7" height="7"></rect>
    <rect x="3" y="14" width="7" height="7"></rect>
</svg>
                    Dashboard
                </h1>
                <p>Welcome back, {{ Auth::user()->name }}</p>
            </div>
        </header>

        <div class="dashboard-grid">
            
            <article class="card" style="animation-delay: 0.1s">
                <div class="card-top">
                    <span class="label">Total Members</span>
                    <div class="icon-wrapper">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                        </svg>
                    </div>
                </div>
                <div class="value" data-target="{{ $membersCount }}">0</div>
                <div class="subtext">
                    <span class="trend-up">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="18 15 12 9 6 15"></polyline></svg>
                        All Time
                    </span>
                    <span>registered members</span>
                </div>
            </article>

            <article class="card" style="animation-delay: 0.2s">
                <div class="card-top">
                    <span class="label">Active Subscriptions</span>
                    <div class="icon-wrapper" style="color: var(--primary-blue); background: #e0f2fe;">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="22 12 18 12 15 21 9 3 6 12 2 12"></polyline>
                        </svg>
                    </div>
                </div>
                <div class="value" data-target="{{ $activeSubscriptions }}">0</div>
                <div class="subtext">Members currently valid</div>
                <svg class="mini-chart" viewBox="0 0 100 20" preserveAspectRatio="none">
                    <path class="chart-line" d="M0,18 C10,18 20,5 30,8 C40,11 50,15 60,10 C70,5 80,12 90,5 L100,2" />
                </svg>
            </article>

            <article class="card" style="animation-delay: 0.3s">
                <div class="card-top">
                    <span class="label">Available Plans</span>
                    <div class="icon-wrapper" style="color: var(--success-green); background: #ecfdf5;">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                        </svg>
                    </div>
                </div>
                <div class="value" data-target="{{ $plansCount }}">0</div>
                <div class="status-box">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline>
                    </svg>
                    System Operational
                </div>
            </article>

        </div>

        <section class="feed-section">
            <div class="feed-header">Latest Joined Members</div>
            <ul class="activity-list" id="activityFeed">
                
                @foreach($latestMembers as $member)
                <li class="activity-item">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode($member->name) }}&background=0D8ABC&color=fff&rounded=true" alt="User" class="avatar">
                    <div class="info">
                        <div><strong>{{ $member->name }}</strong> joined the gym</div>
                        <span>
                            @if($member->lastSubscription)
                                Subscribed to {{ $member->lastSubscription->plan->name }}
                            @else
                                Registered Account
                            @endif
                        </span>
                    </div>
                    <span class="time">{{ $member->created_at->diffForHumans() }}</span>
                </li>
                @endforeach

            </ul>
        </section>

    </div>

    <script>
        const counters = document.querySelectorAll('.value');
        const animateCounters = () => {
            counters.forEach(counter => {
                const target = +counter.getAttribute('data-target');
                const duration = 1500; 
                const increment = target / (duration / 20); 
                
                let current = 0;
                const updateCount = () => {
                    current += increment;
                    if(current < target) {
                        counter.innerText = Math.ceil(current);
                        requestAnimationFrame(updateCount);
                    } else {
                        counter.innerText = target;
                    }
                };
                updateCount();
            });
        };

        document.addEventListener('DOMContentLoaded', () => {
            animateCounters();
            
        });
    </script>
</x-app-layout>