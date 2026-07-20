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

        h2,h3{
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
            margin-top:4px;
        }

        .periode{
            margin-top:10px;
            font-size:12px;
        }

        hr{
            border:0;
            border-top:2px solid #000;
            margin:15px 0 25px;
        }

        .card{
            margin-bottom:35px;
        }

        .info{
            width:100%;
            margin-bottom:10px;
        }

        .info td{
            padding:3px 0;
            border:none;
        }

        table{
            width:100%;
            border-collapse:collapse;
        }

        table th{
            background:#efefef;
            border:1px solid #000;
            padding:8px;
            text-align:center;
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

        .total{
            background:#f2f2f2;
            font-weight:bold;
        }

        .footer{
            margin-top:40px;
            font-size:11px;
        }

        .signature{
            width:220px;
            float:right;
            text-align:center;
            margin-top:60px;
        }
    </style>

</head>

<body>

<div class="header">

    <h2>UMKM SARI RASA</h2>

    <h3>SISTEM INFORMASI KEUANGAN UMKM</h3>

    <h3>LAPORAN JURNAL UMUM</h3>

    <div class="periode">

        Periode

        <strong>

            {{ \Carbon\Carbon::parse($tanggalAwal)->translatedFormat('d F Y') }}

        </strong>

        s.d.

        <strong>

            {{ \Carbon\Carbon::parse($tanggalAkhir)->translatedFormat('d F Y') }}

        </strong>

    </div>

</div>

<hr>

@foreach($data as $jurnal)

<div class="card">

<table class="info">

<tr>
<td width="25%"><strong>No. Jurnal</strong></td>
<td width="2%">:</td>
<td>{{ $jurnal->no_jurnal }}</td>
</tr>

<tr>
<td><strong>Tanggal</strong></td>
<td>:</td>
<td>{{ \Carbon\Carbon::parse($jurnal->tanggal)->translatedFormat('d F Y') }}</td>
</tr>

<tr>
<td><strong>Kode Transaksi</strong></td>
<td>:</td>
<td>{{ $jurnal->transaksi->kode ?? '-' }}</td>
</tr>

<tr>
<td><strong>Keterangan</strong></td>
<td>:</td>
<td>{{ $jurnal->keterangan ?? '-' }}</td>
</tr>

</table>

<table>

<thead>

<tr>

<th width="15%">Kode</th>

<th>Nama Akun</th>

<th width="15%">Posisi</th>

<th width="22%">Debit</th>

<th width="22%">Kredit</th>

</tr>

</thead>

<tbody>

@php
$totalDebit = 0;
$totalKredit = 0;
@endphp

@foreach($jurnal->detailJurnal as $detail)

<tr>

<td class="text-center">

{{ $detail->akun->kode_akun }}

</td>

<td>

{{ $detail->akun->nama_akun }}

</td>

<td class="text-center">

{{ ucfirst($detail->posisi) }}

</td>

<td class="text-right">

@if($detail->posisi == 'debit')

@php
$totalDebit += $detail->nominal;
@endphp

Rp {{ number_format($detail->nominal,0,',','.') }}

@else

-

@endif

</td>

<td class="text-right">

@if($detail->posisi == 'kredit')

@php
$totalKredit += $detail->nominal;
@endphp

Rp {{ number_format($detail->nominal,0,',','.') }}

@else

-

@endif

</td>

</tr>

@endforeach

<tr class="total">

<td colspan="3" class="text-right">

TOTAL

</td>

<td class="text-right">

Rp {{ number_format($totalDebit,0,',','.') }}

</td>

<td class="text-right">

Rp {{ number_format($totalKredit,0,',','.') }}

</td>

</tr>

</tbody>

</table>

</div>

@endforeach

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
