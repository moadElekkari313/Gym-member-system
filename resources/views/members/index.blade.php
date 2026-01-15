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

        /* Glass Card Style for the Table */
        .glass-card {
            background: var(--glass-bg);
            backdrop-filter: blur(20px);
            border: var(--glass-border);
            border-radius: var(--radius-xl);
            box-shadow: var(--shadow-soft);
            overflow: hidden; /* Important for table rounded corners */
            max-width: 1200px; margin: 0 auto;
        }

        /* Search Bar Styling */
        .glass-input {
            background: rgba(255, 255, 255, 0.6);
            border: 1px solid rgba(2, 132, 199, 0.2);
            backdrop-filter: blur(10px);
            transition: all 0.3s ease;
        }
        .glass-input:focus {
            background: rgba(255, 255, 255, 0.9);
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.1);
        }

        /* Custom Button */
        .btn-primary {
            background: linear-gradient(135deg, var(--primary-blue), #0ea5e9);
            color: white; border-radius: 50px; padding: 0.6rem 1.5rem;
            font-weight: 600; box-shadow: 0 4px 15px rgba(2, 132, 199, 0.3);
            transition: transform 0.2s;
        }
        .btn-primary:hover { transform: translateY(-2px); }

        /* Table Styling */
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
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                        <circle cx="9" cy="7" r="4"></circle>
                        <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                    </svg>
                    Members List
                </h1>
                <p style="color: var(--text-muted); margin-left: 44px; margin-top: -5px;">Manage your gym members and subscriptions</p>
            </div>

            <a href="{{ route('members.create') }}" class="btn-primary flex items-center gap-2">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="12" y1="5" x2="12" y2="19"></line>
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                </svg>
                New Member
            </a>
        </header>

        <div class="max-w-7xl mx-auto mb-6 flex justify-between items-center" style="max-width: 1200px;">
            <form action="{{ route('members.index') }}" method="GET" class="relative w-full max-w-md">
                <div class="flex items-center">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-sky-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <input type="text" name="search" value="{{ request('search') }}"
                        class="glass-input block w-full pl-10 pr-3 py-3 rounded-full leading-5 placeholder-slate-400 focus:outline-none sm:text-sm"
                        placeholder="Search by name or phone...">
                </div>
            </form>
        </div>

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
                            <th class="px-6 py-4 text-left text-xs uppercase tracking-wider">Member</th>
                            <th class="px-6 py-4 text-left text-xs uppercase tracking-wider">Contact</th>
                            <th class="px-6 py-4 text-left text-xs uppercase tracking-wider">Current Plan</th>
                            <th class="px-6 py-4 text-left text-xs uppercase tracking-wider">Status</th>
                            <th class="px-6 py-4 text-right text-xs uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($members as $member)
                            <tr class="transition duration-150 ease-in-out">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <img src="https://ui-avatars.com/api/?name={{ urlencode($member->name) }}&background=0284c7&color=fff&rounded=true&bold=true" class="avatar">
                                        <div class="ml-4">
                                            <div class="text-sm font-bold text-slate-800">{{ $member->name }}</div>
                                            <div class="text-xs text-slate-500">ID: #{{ $member->id }}</div>
                                        </div>
                                    </div>
                                </td>
                                
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-slate-700">{{ $member->phone }}</div>
                                    <div class="text-xs text-slate-400">{{ $member->email ?? 'No email' }}</div>
                                </td>

                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($member->lastSubscription)
                                        <div class="text-sm font-bold text-sky-700">
                                            {{ $member->lastSubscription->plan->name }}
                                        </div>
                                        <div class="text-xs text-slate-500">
                                            Exp: {{ $member->lastSubscription->end_date->format('M d, Y') }}
                                        </div>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-500">
                                            No Plan
                                        </span>
                                    @endif
                                </td>

                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($member->lastSubscription && $member->lastSubscription->status == 1)
                                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full bg-green-100 text-green-700 border border-green-200">
                                            Active
                                        </span>
                                    @elseif($member->lastSubscription && $member->lastSubscription->status == 0)
                                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full bg-gray-100 text-gray-500 border border-gray-200">
                                            Expired
                                        </span>
                                    @else
                                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full bg-red-100 text-red-600 border border-red-200">
                                            Inactive
                                        </span>
                                    @endif
                                </td>

                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <div class="flex items-center justify-end space-x-2">
                                        <a href="{{ route('members.edit', $member->id) }}" class="p-2 text-sky-600 hover:bg-sky-50 rounded-lg transition">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </a>

                                        <form action="{{ route('members.destroy', $member->id) }}" method="POST" onsubmit="return confirm('Delete this member?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-2 text-rose-500 hover:bg-rose-50 rounded-lg transition">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center text-slate-400">
                                    <div class="flex flex-col items-center justify-center">
                                        <svg class="w-16 h-16 text-slate-200 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                        </svg>
                                        <span class="text-xl font-medium text-slate-500">No members found</span>
                                        <p class="text-sm text-slate-400 mt-2">Start by adding a new member to your gym.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</x-app-layout>