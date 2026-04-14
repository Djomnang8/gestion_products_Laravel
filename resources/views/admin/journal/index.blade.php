<div class="card">
    <div class="card-header">Journal des Activités (Lecture seule)</div>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Utilisateur</th>
                    <th>Action</th>
                    <th>Adresse IP</th>
                    <th>Détails</th>
                </tr>
            </thead>
            <tbody>
                @foreach($logs as $log)
                <tr>
                    <td>{{ $log->created_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $log->user->name }} ({{ $log->user->getRoleNames()->first() }})</td>
                    <td><strong>{{ $log->action }}</strong></td>
                    <td>{{ $log->ip_address }}</td>
                    <td><small>{{ $log->details }}</small></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
