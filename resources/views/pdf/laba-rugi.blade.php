<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">

    <style>
        body{
            font-family: DejaVu Sans, sans-serif;
            font-size:12px;
            color:#000;
        }

        h2,h3,h4{
            margin:0;
            padding:0;
        }

        .header{
            text-align:center;
            margin-bottom:20px;
        }

        .header h2{
            font-size:20px;
        }

        .header h3{
            font-size:16px;
            margin-top:3px;
        }

        .periode{
            margin-top:8px;
            font-size:12px;
        }

        hr{
            border:0;
            border-top:2px solid #000;
            margin-top:10px;
            margin-bottom:20px;
        }

        table{
            width:100%;
            border-collapse:collapse;
            margin-bottom:20px;
        }

        table th{
            background:#efefef;
            border:1px solid #000;
            padding:8px;
        }

        table td{
            border:1px solid #000;
            padding:8px;
        }

        .text-right{
            text-align:right;
        }

        .text-center{
            text-align:center;
        }

        .section-title{
            margin-top:20px;
            margin-bottom:8px;
            font-size:14px;
            font-weight:bold;
        }

        .total{
            background:#f3f3f3;
            font-weight:bold;
        }

        .grand-total{
            background:#d9d9d9;
            font-weight:bold;
            font-size:14px;
        }

        .footer{
            margin-top:60px;
            font-size:11px;
        }

        .signature{
            margin-top:60px;
            width:250px;
            float:right;
            text-align:center;
        }
    </style>

</head>

<body>

<div class="header">

    <h2>UMKM SARI RASA</h2>

    <h3>SISTEM INFORMASI KEUANGAN UMKM</h3>

    <h3>LAPORAN LABA RUGI</h3>

    <div class="periode">

        Periode

        <strong>

            {{ \Carbon\Carbon::parse($tanggalAwal)->translatedFormat('d F Y') }}

        </strong>

        s.d

        <strong>

            {{ \Carbon\Carbon::parse($tanggalAkhir)->translatedFormat('d F Y') }}

        </strong>

    </div>

</div>

<hr>

<div class="section-title">
Pendapatan
</div>

<table>

<thead>

<tr>

<th width="18%">Kode Akun</th>

<th>Nama Akun</th>

<th width="25%">Nominal</th>

</tr>

</thead>

<tbody>

@foreach($pendapatanItems as $item)

<tr>

<td class="text-center">

{{ $item->akun->kode_akun }}

</td>

<td>

{{ $item->akun->nama_akun }}

</td>

<td class="text-right">

Rp {{ number_format($item->total,0,',','.') }}

</td>

</tr>

@endforeach

<tr class="total">

<td colspan="2" class="text-right">

TOTAL PENDAPATAN

</td>

<td class="text-right">

Rp {{ number_format($totalPendapatan,0,',','.') }}

</td>

</tr>

</tbody>

</table>

<div class="section-title">
Beban
</div>

<table>

<thead>

<tr>

<th width="18%">Kode Akun</th>

<th>Nama Akun</th>

<th width="25%">Nominal</th>

</tr>

</thead>

<tbody>

@foreach($bebanItems as $item)

<tr>

<td class="text-center">

{{ $item->akun->kode_akun }}

</td>

<td>

{{ $item->akun->nama_akun }}

</td>

<td class="text-right">

Rp {{ number_format($item->total,0,',','.') }}

</td>

</tr>

@endforeach

<tr class="total">

<td colspan="2" class="text-right">

TOTAL BEBAN

</td>

<td class="text-right">

Rp {{ number_format($totalBeban,0,',','.') }}

</td>

</tr>

</tbody>

</table>

<table>

<tr class="grand-total">

<td width="75%">

LABA / RUGI BERSIH

</td>

<td class="text-right">

Rp {{ number_format($labaBersih,0,',','.') }}

</td>

</tr>

</table>

<div class="footer">

Dicetak pada :

{{ now()->translatedFormat('d F Y H:i') }} WIB

</div>

<div class="signature">

Mengetahui,

<br><br><br><br>

(...................................)

<br>

Pemilik UMKM

</div>

</body>

</html>
