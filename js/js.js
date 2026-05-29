<script>
document.addEventListener("DOMContentLoaded", function () {
    const form = document.querySelector("form");
    const passwordInput = document.getElementById("password");
    
    const formGroupPassword = passwordInput.parentElement;
    
    const confirmGroup = document.createElement("div");
    confirmGroup.className = "form-group";
    confirmGroup.innerHTML = `
        <label for="confirm_password">Konfirmasi Kata Sandi</label>
        <input type="password" id="confirm_password" placeholder="Ulangi kata sandi Anda" required>
        <small id="msg-match" style="display:block; margin-top: 8px; font-size: 12px; font-weight: 500;"></small>
    `;
    
    // Memasukkan kolom konfirmasi tepat di bawah kolom password utama
    formGroupPassword.parentNode.insertBefore(confirmGroup, formGroupPassword.nextSibling);
    
    const confirmInput = document.getElementById("confirm_password");
    const msgMatch = document.getElementById("msg-match");

    // 2. Fungsi Mengecek Kesamaan Password
    function checkPasswordMatch() {
        const valPassword = passwordInput.value;
        const valConfirm  = confirmInput.value;

        if (valConfirm === "") {
            msgMatch.textContent = "";
            return false;
        }

        if (valPassword === valConfirm) {
            msgMatch.textContent = "✓ Kata sandi cocok";
            msgMatch.style.color = "#2a7e43"; // Hijau elegan
            confirmInput.style.borderColor = "#cfead6";
            return true;
        } else {
            msgMatch.textContent = "✕ Kata sandi belum cocok";
            msgMatch.style.color = "#c94a4a"; // Merah premium
            confirmInput.style.borderColor = "#f2cfcf";
            return false;
        }
    }

    // Jalankan pengecekan setiap kali user mengetik
    passwordInput.addEventListener("input", checkPasswordMatch);
    confirmInput.addEventListener("input", checkPasswordMatch);

    // 3. Validasi saat Form akan Dikirim (Submit)
    form.addEventListener("submit", function (e) {
        // Cek minimal panjang karakter password
        if (passwordInput.value.length < 6) {
            e.preventDefault(); // Batalkan pengiriman form
            alert("Demi keamanan akun, kata sandi minimal harus 6 karakter.");
            passwordInput.focus();
            return;
        }

        // Cek apakah konfirmasi password sudah benar
        if (!checkPasswordMatch()) {
            e.preventDefault(); // Batalkan pengiriman form
            alert("Pendaftaran gagal. Pastikan konfirmasi kata sandi sudah cocok.");
            confirmInput.focus();
        }
    });
});
</script>