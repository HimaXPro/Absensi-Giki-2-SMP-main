<?php

include("../../config/config.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $nama = $_POST['nama'];
  $username = $_POST['username'];
  $nis_nip = $_POST['nis_nip'];
  $email = $_POST['email'];
  $password = $_POST['password'];
  $confirm_password = $_POST['confirm_password'];
  $role = $_POST['role'];

  $query = "INSERT INTO users (nama, username, nis_nip, email, password, role) VALUES ('$nama', '$username', '$nis_nip', '$email', '$password', '$role')";

  if ($password == $confirm_password){
     if ($conn->query($query)) {
       header("Location: login.php");
     } else {
      echo "Gagal menambah data: " . $conn->error;
     } 
    }else{
        echo"password tidak sama";
    }

}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
</head>

<body class="bg-light">

    <div class="container-fluid vh-100 d-flex align-items-center justify-content-center">
        <div class="row shadow-lg rounded-4 overflow-hidden"
            style="max-width: 1100px; background-color: white; width: 100%;">

            <!-- KIRI -->
            <div class="col-md-6 text-center text-white d-flex flex-column justify-content-center p-5"
                style="background: linear-gradient(to bottom right, #729ad8, #4f78c8);">
                <h5 class="fw-bold mb-5">SMP GIKI 2 Surabaya</h5>
                <div class="mb-4">
                    <i class="bi bi-journal-text" style="font-size: 3.2rem;"></i>
                </div>
                <h6 class="fw-semibold mb-4">ABSENSI SISWA</h6>
                <div>
                    <a href="login.php" class="btn btn-outline-light fw-semibold mb-2 w-50">LOGIN</a><br>
                    <button class="btn btn-light text-primary fw-semibold w-50">SIGN UP</button>
                </div>
            </div>

            <!-- KANAN -->
            <div class="col-md-6 bg-light d-flex flex-column justify-content-center p-5" style="padding: 3rem 3.2rem;">
                <div class="text-center mb-4">
                    <i class="bi bi-person-plus" style="font-size: 3rem; color: #4f78c8;"></i>
                    <h4 class="fw-bold mt-2 text-primary">SIGN UP</h4>
                </div>

                <form method="POST">
                    <div class="mb-3 input-group">
                        <span class="input-group-text"><i class="bi bi-person"></i></span>
                        <input type="text" name="nama"class="form-control" placeholder="Nama" required>
                    </div>
                    <div class="mb-3 input-group">
                        <span class="input-group-text"><i class="bi bi-card-text"></i></span>
                        <input type="text" name="nis_nip" class="form-control" placeholder="NIS / NIP" required>
                    </div>

                    <div class="mb-3">
                        <select class="form-select" name="role" id="roleSelect" required>
                            <option selected disabled>Pilih Role</option>
                            <option value="Siswa">Siswa</option>
                            <option value="Wali Kelas">Wali Kelas</option>
                            <option value="Guru">Guru</option>
                            <option value="Tata Usaha">Tata Usaha</option>
                        </select>
                    </div>

                    <!-- KELAS (Hidden terlebih dahulu) -->
                    <div class="mb-3 d-none" id="kelasDiv">
                        <select class="form-select" name = "kelas_id"> 
                            <option selected disabled>Pilih Kelas</option>
                            <option>7A</option>
                            <option>7B</option> 
                            <option>7C</option>
                            <option>7D</option>
                            <option>7E</option>
                            <option>8A</option>
                            <option>8B</option>
                            <option>8C</option>
                            <option>8D</option>
                            <option>8E</option>
                            <option>9A</option>
                            <option>9B</option>
                            <option>9C</option>
                            <option>9D</option>
                            <option>9E</option>
                        </select>
                    </div>

                    <div class="mb-3 input-group">
                        <span class="input-group-text"><i class="bi bi-person-badge"></i></span>
                        <input type="text" name ="username" class="form-control" placeholder="Username" required>
                    </div>

                    <div class="mb-3 input-group">
                        <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                        <input type="email" name = "email" class="form-control" placeholder="Email" required>
                    </div>

                    <div class="mb-3 input-group">
                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                        <input type="password" name ="password" class="form-control" placeholder="Password" required>
                    </div>

                    <div class="mb-4 input-group">
                        <span class="input-group-text"><i class="bi bi-shield-lock"></i></span>
                        <input type="password" name ="confirm_password" class="form-control" placeholder="Confirm Password" required>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 rounded-3">Sign Up</button>
                </form>
            </div>

        </div>
    </div>

    <script src="js/bootstrap.bundle.min.js"></script>

    <script>
        const roleSelect = document.getElementById("roleSelect");
        const kelasDiv = document.getElementById("kelasDiv");

        roleSelect.addEventListener("change", function () {
            if (this.value === "Siswa" || this.value === "Wali Kelas") {
                kelasDiv.classList.remove("d-none");
            } else {
                kelasDiv.classList.add("d-none");
            }
        });
    </script>

</body>

</html>
