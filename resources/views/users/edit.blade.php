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

        .glass-card {
            background: var(--glass-bg);
            backdrop-filter: blur(20px);
            border: var(--glass-border);
            border-radius: var(--radius-xl);
            box-shadow: var(--shadow-soft);
            padding: 2.5rem;
            max-width: 800px;
            margin: 0 auto;
        }

        .glass-input {
            background: rgba(255, 255, 255, 0.5);
            border: 1px solid rgba(2, 132, 199, 0.15);
            backdrop-filter: blur(5px);
            transition: all 0.3s ease;
            border-radius: 12px;
        }
        .glass-input:focus {
            background: rgba(255, 255, 255, 0.9);
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.1);
            outline: none;
        }

        .section-title {
            color: var(--primary-blue);
            font-size: 0.85rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 1.5rem;
            padding-bottom: 0.5rem;
            border-bottom: 1px solid rgba(2, 132, 199, 0.1);
            display: flex; align-items: center; gap: 8px;
        }

        .btn-submit {
            background: linear-gradient(135deg, var(--primary-blue), #0ea5e9);
            color: white; border-radius: 50px; padding: 0.8rem 2rem;
            font-weight: 700; text-transform: uppercase; font-size: 0.9rem; letter-spacing: 0.05em;
            box-shadow: 0 4px 15px rgba(2, 132, 199, 0.3);
            transition: transform 0.2s, box-shadow 0.2s;
            border: none; cursor: pointer;
        }
        .btn-submit:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(2, 132, 199, 0.4); }

        .form-label { color: var(--primary-dark); font-weight: 600; font-size: 0.95rem; margin-bottom: 6px; display: block; }
    </style>

    <div class="dashboard-wrapper">
        
        <div class="max-w-4xl mx-auto mb-8 flex justify-between items-center" style="max-width: 800px;">
            <div>
                <h1 style="font-size: 2rem; font-weight: 800; color: var(--primary-dark); display: flex; align-items: center; gap: 12px;">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" color="var(--primary-blue)">
                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                    </svg>
                    Edit User
                </h1>
                <p style="color: var(--text-muted); margin-left: 44px; margin-top: -5px;">Update details for {{ $user->name }}</p>
            </div>
            
            <a href="{{ route('users.index') }}" class="text-sm font-semibold text-slate-500 hover:text-slate-800 transition flex items-center gap-1">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
                Back to Users
            </a>
        </div>

        <div class="glass-card">
            <form method="POST" action="{{ route('users.update', $user->id) }}">
                @csrf
                @method('PUT')

                <div class="section-title">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                    Account Information
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                    <div>
                        <label class="form-label">Name</label>
                        <input type="text" name="name" value="{{ $user->name }}" class="glass-input block w-full py-3 px-4" required>
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <div>
                        <label class="form-label">Email</label>
                        <input type="email" name="email" value="{{ $user->email }}" class="glass-input block w-full py-3 px-4" required>
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>
                </div>

                <div class="section-title">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                    Role & Permissions
                </div>

                <div class="mb-8">
                    <label class="form-label">System Role</label>
                    <div class="relative">
                        <select name="role" class="glass-input block w-full py-3 px-4 appearance-none">
                            <option value="staff" {{ $user->hasRole('staff') ? 'selected' : '' }}>Staff (Front Desk)</option>
                            <option value="admin" {{ $user->hasRole('admin') ? 'selected' : '' }}>Admin (Full Access)</option>
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-slate-500">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </div>
                    </div>
                </div>

                <div class="section-title">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 2l-2 2m-7.61 7.61a5.5 5.5 0 1 1-7.778 7.778 5.5 5.5 0 0 1 7.777-7.777zm0 0L15.5 7.5m0 0l3 3L22 7l-3-3m-3.5 3.5L19 4"></path></svg>
                    Change Password <span class="text-xs font-normal text-slate-400 ml-2 normal-case">(Optional)</span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                    <div>
                        <label class="form-label">New Password</label>
                        <input type="password" name="password" class="glass-input block w-full py-3 px-4" placeholder="Leave blank to keep current">
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <div>
                        <label class="form-label">Confirm New Password</label>
                        <input type="password" name="password_confirmation" class="glass-input block w-full py-3 px-4" placeholder="Confirm new password">
                    </div>
                </div>

                <div class="flex justify-end pt-4 border-t border-slate-200/50">
                    <button type="submit" class="btn-submit flex items-center gap-2">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path><polyline points="17 21 17 13 7 13 7 21"></polyline><polyline points="7 3 7 8 15 8"></polyline></svg>
                        Update User
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>