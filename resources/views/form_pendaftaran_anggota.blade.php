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
    @csrf
    <form action="/proses-pendaftaran" method="post">
        <table>
            <tr>
                <td><label for="nama">Masukkan Nama</label></td>
                <td><input type="text" name="nama" id="nama"></td>
            </tr>
            <tr>
                <td><label for="nim">Masukkan NIM</label></td>
                <td><input type="text" name="nim" id="nim"></td>
            </tr>
            <tr>
                <td>Jenis Kelamin</td>
                <td>
                    <input type="radio" name="jenis_kelamin" id="jk_lk" value="Laki-laki">
                    <label for="jk_lk">Laki-laki</label>
                    <input type="radio" name="jenis_kelamin" id="jk_pr" value="Perempuan">
                    <label for="jk_pr">Perempuan</label>
                </td>
            </tr>
            <tr>
                <td><label for="alasan">Alasan Masuk HIMMI</label></td>
                <td><textarea name="alasan" id="alasan" cols="30" rows="10"></textarea></td>
            </tr>
            <tr>
                <td rowspan="2">
                    <button type="submit">Submit</button>
                </td>
            </tr>
        </table>
    </form>
</body>
</html>