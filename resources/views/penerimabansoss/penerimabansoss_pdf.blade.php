<html>
    <head>
        <title>LAPORAN PENERIMA BANSOS</title>
        <style>
            body {
                font-size: 12px;
                color: #333;
                font-family: Arial, sans-serif;
                margin: 20px;
            }
            header{
                text-align: center;
                margin-bottom: 25px;
                border-bottom: 3px solid blue;
                padding-bottom: 10px;
            }
            .title{
                font-size: 18px;
            }
            table{
                width: 100%;
                border-collapse: collapse;
            }
            th{
                background-color: #cec8c8;
                font-weight: bold;
                padding: 8px;
                border: 1px solid #8f8d8d;
            }
            td{
                padding: 8px;
                background-color: #f5f5f5;
                border: 1px solid #8f8d8d;
            }
            .text-center{
                text-align: center;
            }
        </style>
    </head>
    <body>
        <header>
            <h1 class="title">LAPORAN PENERIMA BANSOS</h1>
        </header>
        <table>
            <thead>
                <tr>
                    <th style="width: 5%">No</th>
                    <th>Nama Warga</th>
                    <th>Alamat</th>
                    <th>Jenis Bansos</th>
                    <th>Nilai</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($penerimabansoss as $key => $p)
                    <tr>
                        <td class="text-center">{{ $key + 1 }}</td>
                        <td>{{ $p->nama_warga }}</td>
                        <td>{{ $p->alamat }}</td>
                        <td>{{ $p->jenis_bansos }}</td>
                        <td>{{ 'Rp ' . number_format($p->nilai, 0, ',', '.') }}</td>
                        <td>{{ $p->keterangan }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </body>
</html>