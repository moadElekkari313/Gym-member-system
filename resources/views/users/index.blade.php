<x-app-layout>
    <style>
        :root {
            --bg-gradient-start: #f0f9ff;
            --bg-gradient-end: #e0f2fe;
            --primary-blue: #0284c7;
            --primary-dark: #0c4a6e;
            --text-main: #0f172a;
            --text-muted: #64748b;
            --glass-bg: rgba(255, 255, 255, 0.7);
            --glass-border: 1px solid rgba(255, 255, 255, 0.8);
            --shadow-soft: 0 10px 40px -10px rgba(14, 165, 233, 0.15);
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
            display: flex; justify-content: space-between; align-items: center;
            margin-bottom: 2rem; max-width: 1200px; margin-left: auto; margin-right: auto;
        }

        .header h1 {
            font-size: 2rem; font-weight: 800; color: var(--primary-dark);
            display: flex; align-items: center; gap: 12px;
        }

        .glass-card {
            background: var(--glass-bg);
            backdrop-filter: blur(20px);
            border: var(--glass-border);
            border-radius: var(--radius-xl);
            box-shadow: var(--shadow-soft);
            overflow: hidden;
            max-width: 1200px; margin: 0 auto;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-blue), #0ea5e9);
            color: white; border-radius: 50px; padding: 0.6rem 1.5rem;
            font-weight: 600; box-shadow: 0 4px 15px rgba(2, 132, 199, 0.3);
            transition: transform 0.2s;
        }
        .btn-primary:hover { transform: translateY(-2px); }

        th { color: var(--primary-dark); font-weight: 700; letter-spacing: 0.05em; background: rgba(240, 249, 255, 0.5); }
        td { color: var(--text-main); }
        tr:hover td { background: rgba(255, 255, 255, 0.6); }
        
        .avatar { width: 40px; height: 40px; border-radius: 50%; border: 2px solid white; box-shadow: 0 2px 5px rgba(0,0,0,0.05); }
    </style>

    <div class="dashboard-wrapper">
        
        <header class="header">
            <div>
                <h1>
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" color="var(--primary-blue)">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                        <path d="M8 11h8"></path>
                        <path d="M12 15V7"></path> 
                        </svg>
                    Users Management
                </h1>
                <p style="color: var(--text-muted); margin-left: 44px; margin-top: -5px;">System administrators and staff members</p>
            </div>

            <a href="{{ route('users.create') }}" class="btn-primary flex items-center gap-2">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="12" y1="5" x2="12" y2="19"></line>
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                </svg>
                Add New User
            </a>
        </header>

        @if(session('success'))
            <div style="max-width: 1200px; margin: 0 auto 1.5rem auto;" class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl flex items-center shadow-sm">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                {{ session('success') }}
            </div>
        @endif

        <div class="glass-card">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200/50">
                    <thead>
                        <tr>
                            <th class="px-6 py-4 text-left text-xs uppercase tracking-wider">User Name</th>
                            <th class="px-6 py-4 text-left text-xs uppercase tracking-wider">Email Address</th>
                            <th class="px-6 py-4 text-left text-xs uppercase tracking-wider">Role</th>
                            <th class="px-6 py-4 text-right text-xs uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($users as $user)
                        
                        
                            <tr class="transition duration-150 ease-in-out">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background={{ $user->hasRole('admin') ? 'ef4444' : '0284c7' }}&color=fff&rounded=true&bold=true" class="avatar">
                                        <div class="ml-4">
                                            <div class="text-sm font-bold text-slate-800">{{ $user->name }}</div>
                                            <div class="text-xs text-slate-500">ID: #{{ $user->id }}</div>
                                        </div>
                                    </div>
                                </td>
                                
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-slate-700">{{ $user->email }}</div>
                                </td>

                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($user->hasRole('admin'))
                                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full bg-red-100 text-red-700 border border-red-200">
                                            Administrator
                                        </span>
                                    @else
                                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full bg-sky-100 text-sky-700 border border-sky-200">
                                            Staff Member
                                        </span>
                                    @endif
                                </td>

                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <div class="flex items-center justify-end space-x-2">
                                        <a href="{{ route('users.edit', $user->id) }}" class="p-2 text-sky-600 hover:bg-sky-50 rounded-lg transition" title="Edit User">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</x-app-layout>