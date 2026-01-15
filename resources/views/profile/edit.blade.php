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
            font-family: 'Segoe UI', Inter, system-ui, sans-serif;
            padding: 2rem;
        }

        .header {
            margin-bottom: 3rem;
            max-width: 1200px;
            margin-left: auto;
            margin-right: auto;
        }

        .header h1 {
            color: var(--primary-dark);
            font-weight: 800;
            font-size: 2rem;
        }

        .glass-card {
            background: var(--glass-bg);
            backdrop-filter: blur(20px);
            border: var(--glass-border);
            border-radius: var(--radius-xl);
            box-shadow: var(--shadow-soft);
            padding: 2rem;
            margin-bottom: 2rem;
        }

        /* Use this for inputs */
        .glass-input {
            background: rgba(255, 255, 255, 0.5);
            border: 1px solid rgba(2, 132, 199, 0.15);
            border-radius: 12px;
            width: 100%;
            padding: 0.75rem 1rem;
            margin-top: 0.5rem;
            color: var(--text-main);
        }

        .glass-input:focus {
            outline: none;
            border-color: var(--primary-blue);
            background: rgba(255, 255, 255, 0.8);
        }

        /* Use this for primary buttons */
        .btn-primary {
            background: linear-gradient(135deg, var(--primary-blue), #0ea5e9);
            color: white;
            border-radius: 50px;
            padding: 0.8rem 2rem;
            font-weight: 700;
            box-shadow: 0 4px 15px rgba(2, 132, 199, 0.3);
            border: none;
            cursor: pointer;
        }

        .btn-danger {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: white;
            border-radius: 50px;
            padding: 0.8rem 2rem;
            font-weight: 700;
            box-shadow: 0 4px 15px rgba(239, 68, 68, 0.3);
            border: none;
            cursor: pointer;
        }

        .btn-secondary {
            background: white;
            color: var(--text-muted);
            border: 1px solid var(--text-muted);
            border-radius: 50px;
            padding: 0.8rem 2rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-secondary:hover {
            background: #f1f5f9;
            color: var(--text-main);
        }

        label {
            font-weight: 600;
            color: var(--primary-dark);
            font-size: 0.95rem;
            display: block;
            margin-bottom: 0.5rem;
        }

        .form-section-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--primary-dark);
            margin-bottom: 0.5rem;
        }

        .form-section-desc {
            color: var(--text-muted);
            font-size: 0.9rem;
            margin-bottom: 1.5rem;
        }
    </style>

    <div class="dashboard-wrapper">
        <div class="header">
            <h1>{{ __('Profile') }}</h1>
        </div>

        <div class="max-w-4xl mx-auto space-y-6">
            <div class="glass-card">
                @include('profile.partials.update-profile-information-form')
            </div>

            <div class="glass-card">
                @include('profile.partials.update-password-form')
            </div>

            <div class="glass-card">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
</x-app-layout>