<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
        }
        
        h1 {
            text-align: left;
            margin-bottom: 20px;
            font-size: 24px;
        }
        
        table {
            border-collapse: collapse;
            width: 350px;
        }
        
        th, td {
            border: 1px solid #000;
            padding: 6px 10px;
            text-align: left;
        }
        
        th {
            background-color: #f0f0f0;
            font-weight: bold;
            text-align: center;
        }
        
        td {
            vertical-align: top;
        }
        
        .col-no {
            width: 40px;
            text-align: center;
        }
        
        .col-item {
            width: 220px;
        }
        
        .col-nilai {
            width: 90px;
            text-align: right;
        }
        
        .bidang {
            font-weight: bold;
        }
        
        .subbidang {
            padding-left: 20px;
        }
        
        .item {
            padding-left: 40px;
        }
        
        .total-row {
            font-weight: bold;
        }
        
        .total-row td {
            text-align: center;
        }
        
        .total-row .col-nilai {
            text-align: right;
        }
    </style>
</head>
<body>
    <h1>Laporan Keuangan</h1>
    
    <table>
        <thead>
            <tr>
                <th class="col-no">No</th>
                <th class="col-item">Bidang/Sub Bidang/Item</th>
                <th class="col-nilai">Nilai</th>
            </tr>
        </thead>
        <tbody>
            @php $no = 1; @endphp
            @foreach($bidangs as $bidang)
                <tr>
                    <td class="col-no">{{ $no++ }}</td>
                    <td class="bidang">{{ $bidang->bidang }}</td>
                    <td class="col-nilai"></td>
                </tr>
                
                @foreach($bidang->subbidangs as $subbidang)
                    <tr>
                        <td class="col-no"></td>
                        <td class="subbidang">{{ $loop->iteration }}. {{ $subbidang->subbidang }}</td>
                        <td class="col-nilai"></td>
                    </tr>
                    
                    @foreach($subbidang->items as $item)
                        <tr>
                            <td class="col-no"></td>
                            <td class="item">{{ $loop->iteration }}. {{ $item->item }}</td>
                            <td class="col-nilai">{{ number_format($item->nilai, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                @endforeach
            @endforeach
            
            <tr class="total-row">
                <td colspan="2">Total</td>
                <td class="col-nilai">{{ number_format($totalKeseluruhan, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>
</body>
</html>
