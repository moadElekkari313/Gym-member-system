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

        .header-title {
            color: var(--primary-dark);
            font-weight: 800;
            font-size: 2rem;
            text-align: center;
            margin-bottom: 2rem;
        }

        .glass-card {
            background: var(--glass-bg);
            backdrop-filter: blur(20px);
            border: var(--glass-border);
            border-radius: var(--radius-xl);
            box-shadow: var(--shadow-soft);
            padding: 2rem;
            margin: 0 auto;
            max-width: 800px;
        }

        .glass-input {
            background: rgba(255, 255, 255, 0.5);
            border: 1px solid rgba(2, 132, 199, 0.15);
            border-radius: 12px;
            width: 100%;
            padding: 0.75rem 1rem;
            margin-top: 0.5rem;
            font-size: 1rem;
            color: var(--text-main);
            transition: all 0.3s ease;
        }

        .glass-input:focus {
            outline: none;
            border-color: var(--primary-blue);
            background: rgba(255, 255, 255, 0.8);
            box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.1);
        }

        .form-label {
            font-weight: 600;
            color: var(--primary-dark);
            font-size: 0.95rem;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-blue), #0ea5e9);
            color: white;
            border-radius: 50px;
            padding: 0.8rem 2.5rem;
            font-weight: 700;
            box-shadow: 0 4px 15px rgba(2, 132, 199, 0.3);
            border: none;
            cursor: pointer;
            transition: transform 0.2s;
            font-size: 1rem;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
        }
    </style>

    <div class="dashboard-wrapper">
        <h1 class="header-title">Create New Plan</h1>

        <div class="glass-card">
            <form action="{{ route('plans.store') }}" method="POST">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="form-label">Plan Name (Ex: Gold)</label>
                        <input type="text" name="name" class="glass-input" required>
                    </div>

                    <div>
                        <label class="form-label">Slug (Ex: gold-monthly)</label>
                        <input type="text" name="slug" class="glass-input" required>
                        <p style="font-size: 0.8rem; color: var(--text-muted); margin-top: 0.5rem;">Must be unique, no
                            spaces (use -)</p>
                    </div>

                    <div>
                        <label class="form-label">Duration (Days)</label>
                        <input type="number" name="duration_in_days" placeholder="30" class="glass-input" required>
                    </div>

                    <div>
                        <label class="form-label">Price ($)</label>
                        <input type="number" step="0.01" name="price" placeholder="50.00" class="glass-input" required>
                    </div>

                    <div class="md:col-span-2">
                        <label class="form-label">Description</label>
                        <textarea name="description" rows="3" class="glass-input"></textarea>
                    </div>
                </div>

                <div class="flex items-center justify-end mt-8">
                    <button type="submit" class="btn-primary">
                        Save Plan
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>