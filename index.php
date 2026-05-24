```php
<?php
$tool = $_POST['tool'] ?? '';
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Web Tools Kriptografi</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>

        *{
            font-family:'Poppins',sans-serif;
        }

        body{
            background:
            linear-gradient(135deg,#ff9ecf,#c084fc,#7c3aed);
            min-height:100vh;
            padding:40px 0;
            color:white;
        }

        .main-card{
            background:rgba(255,255,255,0.15);
            backdrop-filter:blur(18px);
            border-radius:30px;
            padding:40px;
            border:1px solid rgba(255,255,255,0.2);
            box-shadow:0 10px 40px rgba(0,0,0,0.2);
        }

        .title{
            font-size:42px;
            font-weight:700;
        }

        .subtitle{
            color:#ffe4f4;
            font-size:18px;
        }

        .feature-card{
            background:rgba(255,255,255,0.15);
            border-radius:25px;
            padding:30px;
            text-align:center;
            cursor:pointer;
            transition:0.3s;
            height:100%;
            border:1px solid rgba(255,255,255,0.1);
        }

        .feature-card:hover{
            transform:translateY(-8px) scale(1.02);
            background:rgba(255,255,255,0.22);
            box-shadow:0 10px 20px rgba(0,0,0,0.2);
        }

        .feature-icon{
            font-size:55px;
            margin-bottom:15px;
        }

        .feature-card h4{
            font-weight:600;
        }

        .feature-card p{
            color:#fff0f8;
            font-size:14px;
        }

        .form-label{
            font-size:20px;
            font-weight:600;
            color:white;
        }

        .form-select,
        .form-control{
            background:rgba(255,255,255,0.2);
            border:none;
            color:white;
            padding:15px;
            border-radius:18px;
        }

        .form-select option{
            color:black;
        }

        .form-control::placeholder{
            color:#ffe4f4;
        }

        .form-control:focus,
        .form-select:focus{
            background:rgba(255,255,255,0.25);
            color:white;
            border:2px solid #ffb6d9;
            box-shadow:none;
        }

        .btn-custom{
            background:linear-gradient(135deg,#ff4fa3,#c026d3);
            border:none;
            color:white;
            padding:14px;
            border-radius:18px;
            font-weight:600;
            transition:0.3s;
        }

        .btn-custom:hover{
            transform:translateY(-2px);
            background:linear-gradient(135deg,#ec4899,#a21caf);
        }

        textarea{
            min-height:140px;
        }

        .result-box{
            background:rgba(255,255,255,0.18);
            padding:20px;
            border-radius:20px;
            margin-top:25px;
            word-wrap:break-word;
            border:1px solid rgba(255,255,255,0.2);
        }

        .footer-text{
            margin-top:30px;
            text-align:center;
            color:#fff0f8;
            font-size:14px;
        }

        .tool-title{
            margin-bottom:20px;
            font-weight:700;
        }

    </style>
</head>

<body>

<div class="container">

    <div class="row justify-content-center">

        <div class="col-lg-10">

            <div class="main-card">

                <!-- HEADER -->
                <div class="text-center mb-5">

                    <h1 class="title">
                        🔐 Web Tools Kriptografi
                    </h1>

                    <p class="subtitle">
                        UTS Kriptografi • Teknik Informatika
                    </p>

                </div>

                <!-- CARD MENU -->
                <div class="row g-4 mb-5">

                    <!-- CAESAR -->
                    <div class="col-md-4">

                        <form method="POST">

                            <input type="hidden" name="tool" value="caesar">

                            <button type="submit" style="border:none;background:none;width:100%;">

                                <div class="feature-card">

                                    <div class="feature-icon">
                                        🔑
                                    </div>

                                    <h4>Caesar Cipher</h4>

                                    <p>
                                        Enkripsi dan dekripsi teks menggunakan metode pergeseran huruf.
                                    </p>

                                </div>

                            </button>

                        </form>

                    </div>

                    <!-- XOR -->
                    <div class="col-md-4">

                        <form method="POST">

                            <input type="hidden" name="tool" value="xor">

                            <button type="submit" style="border:none;background:none;width:100%;">

                                <div class="feature-card">

                                    <div class="feature-icon">
                                        ⚡
                                    </div>

                                    <h4>XOR Cipher</h4>

                                    <p>
                                        Enkripsi menggunakan operasi XOR dan HEX.
                                    </p>

                                </div>

                            </button>

                        </form>

                    </div>

                    <!-- SHA -->
                    <div class="col-md-4">

                        <form method="POST">

                            <input type="hidden" name="tool" value="sha">

                            <button type="submit" style="border:none;background:none;width:100%;">

                                <div class="feature-card">

                                    <div class="feature-icon">
                                        🛡️
                                    </div>

                                    <h4>SHA-256</h4>

                                    <p>
                                        Generate hashing keamanan SHA-256.
                                    </p>

                                </div>

                            </button>

                        </form>

                    </div>

                </div>

                <!-- DROPDOWN -->
                <form method="POST">

                    <div class="mb-4">

                        <label class="form-label">
                            ✨ Pilih Tools Kriptografi
                        </label>

                        <select
                        name="tool"
                        class="form-select"
                        onchange="this.form.submit()">

                            <option value="">
                                🌸 -- Pilih Tools Kriptografi --
                            </option>

                            <option value="caesar"
                            <?= $tool == 'caesar' ? 'selected' : '' ?>>
                                🔑 Caesar Cipher
                            </option>

                            <option value="xor"
                            <?= $tool == 'xor' ? 'selected' : '' ?>>
                                ⚡ XOR Cipher
                            </option>

                            <option value="sha"
                            <?= $tool == 'sha' ? 'selected' : '' ?>>
                                🛡️ SHA-256 Hash
                            </option>

                        </select>

                    </div>

                </form>

<?php

switch($tool){

// ==================================================
// CAESAR
// ==================================================

case 'caesar':

?>

<h3 class="tool-title">
    🔑 Caesar Cipher
</h3>

<form method="POST">

    <input type="hidden" name="tool" value="caesar">

    <div class="mb-3">

        <textarea
        name="text"
        class="form-control"
        placeholder="Masukkan teks..."
        required></textarea>

    </div>

    <div class="mb-3">

        <input
        type="number"
        name="shift"
        class="form-control"
        placeholder="Masukkan jumlah shift"
        required>

    </div>

    <div class="d-grid gap-3">

        <button
        type="submit"
        name="encrypt_caesar"
        class="btn btn-custom">

            Encrypt Caesar

        </button>

        <button
        type="submit"
        name="decrypt_caesar"
        class="btn btn-light">

            Decrypt Caesar

        </button>

    </div>

</form>

<?php

if(isset($_POST['encrypt_caesar']) || isset($_POST['decrypt_caesar'])){

    $text = $_POST['text'];
    $shift = $_POST['shift'];

    if(isset($_POST['decrypt_caesar'])){
        $shift = -$shift;
    }

    $hasil = '';

    for($i=0; $i<strlen($text); $i++){

        $char = $text[$i];

        if(ctype_alpha($char)){

            $ascii = ord($char);

            if(ctype_upper($char)){

                $hasil .= chr((($ascii - 65 + $shift + 26) % 26) + 65);

            }else{

                $hasil .= chr((($ascii - 97 + $shift + 26) % 26) + 97);

            }

        }else{

            $hasil .= $char;

        }

    }

    echo "<div class='result-box'>";
    echo "<h5>Hasil</h5>";
    echo "<p>$hasil</p>";
    echo "</div>";

}

break;


// ==================================================
// XOR
// ==================================================

case 'xor':

?>

<h3 class="tool-title">
    ⚡ XOR Cipher
</h3>

<form method="POST">

    <input type="hidden" name="tool" value="xor">

    <div class="mb-3">

        <textarea
        name="text_xor"
        class="form-control"
        placeholder="Masukkan teks..."
        required></textarea>

    </div>

    <div class="mb-3">

        <input
        type="text"
        name="key_xor"
        class="form-control"
        placeholder="Masukkan key..."
        required>

    </div>

    <button
    type="submit"
    name="encrypt_xor"
    class="btn btn-custom w-100">

        Encrypt XOR

    </button>

</form>

<?php

if(isset($_POST['encrypt_xor'])){

    $text = $_POST['text_xor'];
    $key = $_POST['key_xor'];

    $hasil = '';

    for($i=0; $i<strlen($text); $i++){

        $hasil .= chr(
            ord($text[$i]) ^
            ord($key[$i % strlen($key)])
        );

    }

    $hex = bin2hex($hasil);

    echo "<div class='result-box'>";
    echo "<h5>Hasil XOR (HEX)</h5>";
    echo "<p>$hex</p>";
    echo "</div>";

}

break;


// ==================================================
// SHA
// ==================================================

case 'sha':

?>

<h3 class="tool-title">
    🛡️ SHA-256 Hash Generator
</h3>

<form method="POST">

    <input type="hidden" name="tool" value="sha">

    <div class="mb-3">

        <textarea
        name="text_sha"
        class="form-control"
        placeholder="Masukkan teks..."
        required></textarea>

    </div>

    <button
    type="submit"
    name="generate_sha"
    class="btn btn-custom w-100">

        Generate SHA-256

    </button>

</form>

<?php

if(isset($_POST['generate_sha'])){

    $text = $_POST['text_sha'];

    $hash = hash('sha256', $text);

    echo "<div class='result-box'>";
    echo "<h5>Hasil Hash SHA-256</h5>";
    echo "<p>$hash</p>";
    echo "</div>";

}

break;

}

?>

                <div class="footer-text">

                    💖 Dibuat oleh Zeynita Bayhaqie • Teknik Informatika

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>
