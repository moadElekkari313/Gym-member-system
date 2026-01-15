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
            display: flex;
            justify-content: space-between;
            align-items: center;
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
            margin: 0 auto;
            max-width: 1200px;
        }

        /* Use this for primary buttons */
        .btn-primary {
            background: linear-gradient(135deg, var(--primary-blue), #0ea5e9);
            color: white;
            border-radius: 50px;
            padding: 0.8rem 2rem;
            font-weight: 700;
            box-shadow: 0 4px 15px rgba(2, 132, 199, 0.3);
            display: inline-flex;
            align-items: center;
            transition: transform 0.2s;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
        }

        .table-custom {
            width: 100%;
            border-collapse: collapse;
        }

        .table-custom th {
            text-align: left;
            padding: 1rem;
            color: var(--text-muted);
            font-weight: 600;
            border-bottom: 2px solid rgba(0, 0, 0, 0.05);
        }

        .table-custom td {
            padding: 1rem;
            color: var(--text-main);
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }

        .table-custom tr:last-child td {
            border-bottom: none;
        }
    </style>

    <div class="dashboard-wrapper">
        <div class="header">
            <h1>Plans Management</h1>
            <a href="{{ route('plans.create') }}" class="btn-primary">
                + Add Plan
            </a>
        </div>

        @if(session('success'))
            <div
                style="background: rgba(16, 185, 129, 0.1); border: 1px solid rgba(16, 185, 129, 0.2); color: #10b981; padding: 1rem; border-radius: 12px; margin-bottom: 2rem; max-width: 1200px; margin-left: auto; margin-right: auto;">
                {{ session('success') }}
            </div>
        @endif

        <div class="glass-card">
            <table class="table-custom">
                <thead>
                    <tr>
                        <th>Plan Name</th>
                        <th>Price</th>
                        <th>Duration</th>
                        <th>Slug</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($plans as $plan)
                        <tr>
                            <td style="font-weight: bold;">{{ $plan->name }}</td>
                            <td style="color: #10b981; font-weight: 600;">${{ $plan->price }}</td>
                            <td>{{ $plan->duration_in_days }} Days</td>
                            <td style="color: var(--text-muted);">{{ $plan->slug }}</td>
                            <td>
                                <a href="{{ route('plans.edit', $plan->id) }}"
                                    style="color: var(--primary-blue); font-weight: 600; text-decoration: none;">Edit</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align: center; color: var(--text-muted); padding: 2rem;">
                                No plans yet. Create one!
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>