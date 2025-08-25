<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Relatoriu Finansial</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #000; padding: 5px; text-align: left; }
    </style>
</head>
<body>
    <h2>Relatoriu Finansial</h2>
    <p><strong>Deskripsaun:</strong> {{ $report->description }}</p>
    <p><strong>Periodu:</strong> {{ $report->start_date }} - {{ $report->end_date }}</p>
    <p><strong>Status:</strong> {{ $report->status }}</p>

    <hr>

    <h4>Lista Ibadah / Kultu & Oferta</h4>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Data</th>
                <th>Atendimentu</th>
                <th>Tipu Misa</th>
                <th>Tipu Kultu</th>
                <th>Tipu Oferta</th>
                <th>Total (USD)</th>
            </tr>
        </thead>
        <tbody>
            @php $no = 1; @endphp
            @foreach ($report->events as $event)
                @foreach ($event->offerings as $offering)
                    <tr>
                        <td>{{ $no++ }}</td>
                        <td>{{ \Carbon\Carbon::parse($event->date)->format('d-m-Y') }}</td>
                        <td>{{ $event->attendance }}</td>
                        <td>{{ $event->worshipType?->name ?? '-' }}</td>
                        <td>{{ $event->fellowshipType?->name ?? '-' }}</td>
                        <td>{{ $offering->name }}</td>
                        <td>${{ number_format($offering->amount, 2) }}</td>
                    </tr>
                @endforeach
                @if($event->offerings->isEmpty())
                    <tr>
                        <td>{{ $no++ }}</td>
                        <td>{{ \Carbon\Carbon::parse($event->date)->format('d-m-Y') }}</td>
                        <td>{{ $event->attendance }}</td>
                        <td>{{ $event->worshipType?->name ?? '-' }}</td>
                        <td>{{ $event->fellowshipType?->name ?? '-' }}</td>
                        <td>-</td>
                        <td>0.00</td>
                    </tr>
                @endif
            @endforeach
        </tbody>
    </table>
</body>
</html>
