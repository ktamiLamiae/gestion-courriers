<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rapport des Courriers</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f4f4f4;
        }
    </style>
</head>
<body>
    {{-- @dd($courriers) --}}
    <div class="col">
        <h4 class="page-title d-flex align-items-center">
            Rapport des Courriers
        </h4>
    </div>
    <table>
        <thead>
            <tr>
                <th>Référence</th>
                <th>Titre</th>
                <th>Date</th>
                <th>Type</th>
            </tr>
        </thead>
        <tbody>
            {{-- {{ dd($courriers) }} --}}
            @foreach ($courriers as $courrier)
                <tr>
                    <td>{{ $courrier->reference_number }}</td>
                    <td>{{ $courrier->titre }}</td>
                    <td>{{ $courrier->type == 'entrant' ? $courrier->date_reception->format('d/m/Y') : $courrier->date_envoi->format('d/m/Y') }}</td>
                    <td>{{ ucfirst($courrier->type) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
