<!DOCTYPE html>
<html>
<head>
    <title>Domains Expiring Soon</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px;">

    <div style="max-width: 685px; margin: auto; background: white; border: 1px solid #ddd; border-radius: 8px; padding: 20px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
        
        <h3 style="color: #333; border-bottom: 2px solid #007bff; padding-bottom: 10px;">
            Domains Expiring Within the Next 15 Days
        </h3>

        @if($expiringDomains->isEmpty())
            <p style="color: #555;">No domains are expiring within the next 30 days.</p>
        @else
            <table style="width: 100%; border-collapse: collapse; margin-top: 15px;font-size:16px;">
                <thead>
                    <tr style="background-color: #007bff; color: white; text-align: left;">
                        <th style="padding: 10px; border-bottom: 2px solid #0056b3;">Sr.no</th>
                        <th style="padding: 10px; border-bottom: 2px solid #0056b3;">Name</th>
                        <th style="padding: 10px; border-bottom: 2px solid #0056b3;">Type</th>
                        <th style="padding: 10px; border-bottom: 2px solid #0056b3;">URL</th>
                        <th style="padding: 10px; border-bottom: 2px solid #0056b3;">Expiration Date</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($expiringDomains as $index=> $domain)
                    <tr style="border-bottom: 1px solid #ddd;">
                        <td style="padding: 10px; color: #333;">{{ $index+1}}</td>
                        <td style="padding: 10px; color: #333;">{{ $domain->name }}</td>
                        <td style="padding: 10px; color: #333;">{{ $domain->type == 'Domain' ? 'D' : 'H' }}</td>
                        <td style="padding: 10px; color: #333;">{{ $domain->url }}</td>
                        <td style="padding: 10px; color: #333;">{{ $domain->expiration_date->format('d, M y')}}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @endif

    </div>

</body>
</html>
