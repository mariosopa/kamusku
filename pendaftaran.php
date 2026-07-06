<?php include("inc_header.php") ?>

<style>
    table {
        width: 600px;
    }

    @media screen and (max-width: 700px) {
        table {
            width: 90%;
        }
    }

    table td {
        padding: 5px;
    }

    td.label {
        width: 40%
    }

    .input {
        border: 1px solid #CCCCCC;
        background-color: #dfdfdf;
        border-radius: 5px;
        padding: 10px;
        width: 100%;
    }

    input.tbl-biru {
        border: none;
        background-color: #3f72af;
        border-radius: 20px;
        margin-top: 20px;
        padding: 15px 20px 15px 20px;
        color: #FFFFFF;
        cursor: pointer;
        font-weight: bold;
    }

    input.tbl-biru:hover {
        background-color: #fc5185;
        text-decoration: none;

    }

    .error {
        padding: 20px;
        background-color: #f44336;
        color: #FFFFFF;
        margin-bottom: 15px;
    }

    .sukses {
        padding: 20px;
        background-color: #2196f3;
        color: #FFFFFF;
        margin-bottom: 15px;
    }

    .error ul {
        margin-left: 10px;
    }
</style>

<h3>Pendaftaran</h3>
<?php
$email          = "";
$nama_lengkap   = "";
$err            = "";
$sukses         = "";

if (isset($_POST['simpan'])) {
    $email                         = $_POST['email'];
    $nama_lengkap                  = $_POST['nama_lengkap'];
    $password                      = $_POST['password'];
    $konfirmasi_password           = $_POST['konfirmasi_password'];

    if ($email == '' or $nama_lengkap == '' or $password == '' or $konfirmasi_password == '') {
        $err .= "<li>Silakan Masukkan Semua Data Isian.</li>";
    }

    if ($email != '') {
        $sql1       = "SELECT email FROM members where email = '$email'";
        $q1         = mysqli_query($koneksi, $sql1);
        $n1         = mysqli_num_rows($q1);
        if ($n1 > 0) {
            $err .= "<li>Email yang kamu masukkan sudah terdaftar.</li>";
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $err .= "<li>Email yang kamu masukkan tidak valid.</li>";
        }
    }
    if ($password != $konfirmasi_password) {
        $err .= "<li>Password Tidak Sesuai dengan konfirmasi Password</li>";
    }
    if (strlen($password) < 6) {
        $err .= "<li>Panjang Karakter yang diizinkan untuk password harus minimal 6 karakter</li>";
    }
    if (empty($err)) {
        $sukses = "Proses Berhasil.";
    }
}
?>
<?php if ($err) {
    echo "<div class='error'><ul>$err</ul></div>";
} ?>
<?php if ($sukses) {
    echo "<div class='sukses'>$sukses</div>";
} ?>
<form action="" method="POST">
    <table>
        <tr>

            <td class="label">Email</td>
            <td>
                <input type="text" name="email" class="input" value="<?php echo $email ?>" />

            </td>
        </tr>
        <tr>

            <td class="label">Nama Lengkap</td>
            <td>
                <input type="text" name="nama_lengkap" class="input" value="<?php echo $nama_lengkap ?>" />

            </td>
        </tr>
        <tr>
            <td class="label">Password</td>
            <td>
                <input type="password" name="password" class="input" />

            </td>
        </tr>
        <tr>
            <td class="label">Konfirmasi Password</td>
            <td>
                <input type="password" name="konfirmasi_password" class="input" />

            </td>
        </tr>
        <tr>
            <td class="label">Password</td>
            <td>
                <input type="submit" name="simpan" class="tbl-biru" value="simpan" />

            </td>
        </tr>
    </table>

    <?php include("inc_footer.php") ?>