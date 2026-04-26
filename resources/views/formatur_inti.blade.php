<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>HIMMI Dashboard</title>
    <style>
        h1{
            text-align: center;
            margin-top: 40px
        }
        table{
            width: 30%;
            padding: 10px;
            border-collapse: collapse;
            table-layout: fixed; 
            align-self: center;
            margin: 70px auto;
        }
        th, td{
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }
        th{
            background-color: antiquewhite;
            text-align: center;
        }
    </style>
</head>
<body>
    <h1>Pengurus Inti HIMMI 2025/2026</h1>
    <table>
        <tr>
            <th>Jabatan</th>
            <th>Nama</th>
        </tr>
        @foreach ($pengurus_inti as $jabatan => $inti)
        <tr>
            <td>{{$jabatan}}</td>
            <td>{{$inti}}</td>
        </tr>
        @endforeach
    </table>
</body>
</html>