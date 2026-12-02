
// PROSES PENDAFTARAN
const registerForm = document.getElementById("registerForm");

if (registerForm) {
    registerForm.addEventListener("submit", async function (event) {
        event.preventDefault();

        const formData = new FormData(registerForm);

        try {
            const response = await fetch("auth/register.php", {
                method: "POST",
                body: formData
            });

            const result = await response.json();

            alert(result.message);

            if (result.success) {
                window.location.href = "login.html";
            }

        } catch (error) {
            alert("Terjadi kesalahan saat menghubungi server.");
            console.error(error);
        }
    });
}


// PROSES LOGIN
const loginForm = document.getElementById("loginForm");

if (loginForm) {
    loginForm.addEventListener("submit", async function (event) {
        event.preventDefault();

        const formData = new FormData(loginForm);

        try {
            const response = await fetch("auth/login.php", {
                method: "POST",
                body: formData
            });

            const result = await response.json();

            if (result.success) {
                alert(result.message);
                window.location.href = result.redirect;
            } else {
                alert(result.message);
            }

        } catch (error) {
            alert("Terjadi kesalahan saat menghubungi server.");
            console.error(error);
        }
    });
}


// PROSES LOGOUT
async function logoutAkun() {
    try {
        const response = await fetch("auth/logout.php", {
            method: "POST"
        });

        const result = await response.json();

        if (result.success) {
            window.location.href = "login.html";
        } else {
            alert(result.message);
        }

    } catch (error) {
        alert("Gagal melakukan logout.");
        console.error(error);
    }
}
