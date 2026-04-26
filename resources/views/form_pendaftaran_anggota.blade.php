<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Formulir Pendaftaran Anggota</title>
</head>
<body>
    <h1>Formulir Pendaftaran Anggota</h1>
    <table>
        @csrf
        <form action="/proses-pendaftaran" method="post">
            <tr>
                <td><label for="nama">Masukkan Nama</label></td>
                <td><input type="text" name="nama" id="nama"></td>
            </tr>
            <tr>
                <td><label for="nim">Masukkan NIM</label></td>
                <td><input type="text" name="nim" id="nim"></td>
            </tr>
            <tr>
                <td><label for="area">Alasan Masuk HIMMI</label></td>
                <td><textarea name="area" id="area" cols="30" rows="10"></textarea></td>
            </tr>
            <tr>
                <td rowspan="1">
                    <button type="submit">Submit</button>
                </td>
            </tr>
        </form>
    </table>
</body>
</html>