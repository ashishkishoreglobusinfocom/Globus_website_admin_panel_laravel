<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Contacts Export</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        h2 { text-align: center; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #1e2a3a; color: #fff; padding: 8px; text-align: left; }
        td { padding: 7px 8px; border-bottom: 1px solid #ddd; }
        tr:nth-child(even) { background: #f9f9f9; }
        .date { font-size: 11px; color: #666; text-align: right; margin-bottom: 10px; }
    </style>
</head>
<body>
    <h2>Contact Us Enquiries</h2>
    <div class="date">Generated: {{ now()->format('d/m/Y H:i') }}</div>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Company</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Message</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            @forelse($contacts as $i => $contact)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $contact->name }}</td>
                <td>{{ $contact->company ?? '-' }}</td>
                <td>{{ $contact->email }}</td>
                <td>{{ $contact->phone }}</td>
                <td>{{ $contact->message }}</td>
                <td>{{ $contact->created_at->format('d/m/Y H:i') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align:center;">No contacts found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <script>window.print();</script>
</body>
</html>