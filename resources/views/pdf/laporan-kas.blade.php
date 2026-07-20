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
            margin-top:8px;
            font-size:12px;
        }

        hr{
            border:0;
            border-top:2px solid #000;
            margin:15px 0 25px;
        }

        .info{
            width:100%;
            margin-bottom:20px;
        }

        .info td{
            border:none;
            padding:4px 0;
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

        .text-center{
            text-align:center;
        }

        .text-right{
            text-align:right;
        }

        .total{
            background:#f2f2f2;
            font-weight:bold;
        }

        .footer{
            margin-top:35px;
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

    <h3>LAPORAN KAS MASUK / KELUAR</h3>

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

<table class="info">

<tr>
<td width="20%"><strong>Jenis Laporan</strong></td>
<td width="2%">:</td>
<td>

@if($jenis=='masuk')

Kas Masuk

@elseif($jenis=='keluar')

Kas Keluar

@else

Semua Transaksi Kas

@endif

</td>
</tr>

<tr>
<td><strong>Total Nominal</strong></td>
<td>:</td>
<td>

Rp {{ number_format($totalNominal,0,',','.') }}

</td>
</tr>

</table>

<table>

<thead>

<tr>

<th width="13%">Tanggal</th>

<th width="18%">Kode</th>

<th width="15%">Jenis Kas</th>

<th>Nama Akun</th>

<th>Keterangan</th>

<th width="12%">User</th>

<th width="18%">Nominal</th>

</tr>

</thead>

<tbody>

@forelse($data as $item)

@php

/*
|--------------------------------------------------------------------------
| Penentuan Kas Masuk / Keluar
|--------------------------------------------------------------------------
|
| Berdasarkan jenis akun.
|
*/

$jenisKas = in_array($item->akun->jenis,['pendapatan','modal'])
            ? 'Kas Masuk'
            : 'Kas Keluar';

@endphp

<tr>

<td class="text-center">

{{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d-m-Y') }}

</td>

<td>

{{ $item->kode }}

</td>

<td class="text-center">

{{ $jenisKas }}

</td>

<td>

{{ $item->akun->nama_akun }}

</td>

<td>

{{ $item->keterangan ?: '-' }}

</td>

<td class="text-center">

{{ $item->user->name ?? '-' }}

</td>

<td class="text-right">

Rp {{ number_format($item->total,0,',','.') }}

</td>

</tr>

@empty

<tr>

<td colspan="7" class="text-center">

Tidak ada data.

</td>

</tr>

@endforelse

<tr class="total">

<td colspan="6" class="text-right">

TOTAL

</td>

<td class="text-right">

Rp {{ number_format($totalNominal,0,',','.') }}

</td>

</tr>

</tbody>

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
