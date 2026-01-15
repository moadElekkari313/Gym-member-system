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
            max-width: 800px; /* عرض مناسب للنموذج */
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
        
        <div class="max-w-4xl mx-auto mb-8 flex justify-between items-center">
            <div>
                <h1 style="font-size: 2rem; font-weight: 800; color: var(--primary-dark); display: flex; align-items: center; gap: 12px;">
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" color="var(--primary-blue)">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                        <circle cx="8.5" cy="7" r="4"></circle>
                        <line x1="20" y1="8" x2="20" y2="14"></line>
                        <line x1="23" y1="11" x2="17" y2="11"></line>
                    </svg>
                    New Member
                </h1>
                <p style="color: var(--text-muted); margin-left: 44px; margin-top: -5px;">Register a new client and assign a plan</p>
            </div>
            
            <a href="{{ route('members.index') }}" class="text-sm font-semibold text-slate-500 hover:text-slate-800 transition flex items-center gap-1">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
                Back to List
            </a>
        </div>

        <div class="glass-card">
            <form action="{{ route('members.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="section-title">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                    Personal Information
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                    <div class="md:col-span-2">
                        <label for="name" class="form-label">Full Name</label>
                        <input id="name" type="text" name="name" 
                            class="glass-input block w-full py-3 px-4"
                            placeholder="e.g. Ahmed Ali" required autofocus />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <div>
                        <label for="phone" class="form-label">Phone Number</label>
                        <input id="phone" type="text" name="phone" 
                            class="glass-input block w-full py-3 px-4"
                            placeholder="e.g. 091 123 4567" required />
                        <x-input-error :messages="$errors->get('phone')" class="mt-2" />
                    </div>

                    <div>
                        <label for="email" class="form-label">Email Address (Optional)</label>
                        <input id="email" type="email" name="email" 
                            class="glass-input block w-full py-3 px-4"
                            placeholder="e.g. ahmed@example.com" />
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>
                </div>

                <div class="section-title">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"></rect><line x1="1" y1="10" x2="23" y2="10"></line></svg>
                    Subscription Details
                </div>

                <div class="mb-8">
                    <label for="plan_id" class="form-label">Select Membership Plan</label>
                    <div class="relative">
                        <select id="plan_id" name="plan_id" class="glass-input block w-full py-3 px-4 appearance-none" required>
                            <option value="">-- Choose a Plan --</option>
                            @foreach($plans as $plan)
                                <option value="{{ $plan->id }}">
                                    {{ $plan->name }} — ${{ number_format($plan->price, 2) }} / {{ $plan->duration_in_days }} Days
                                </option>
                            @endforeach
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-4 text-slate-500">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </div>
                    </div>
                    <x-input-error :messages="$errors->get('plan_id')" class="mt-2" />
                </div>

                <div class="flex justify-end pt-4 border-t border-slate-200/50">
                    <button type="submit" class="btn-submit flex items-center gap-2">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="8.5" cy="7" r="4"></circle><line x1="20" y1="8" x2="20" y2="14"></line><line x1="23" y1="11" x2="17" y2="11"></line></svg>
                        Register Member
                    </button>
                </div>

            </form>
        </div>
    </div>
</x-app-layout>