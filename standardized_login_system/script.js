document.addEventListener('DOMContentLoaded', () => {
    const loginSection = document.getElementById('loginSection');
    const registerSection = document.getElementById('registerSection');
    const showRegisterBtn = document.getElementById('showRegisterBtn');
    const showLoginBtn = document.getElementById('showLoginBtn');

    showRegisterBtn.addEventListener('click', (e) => {
        e.preventDefault();
        loginSection.classList.add('d-none');
        registerSection.classList.remove('d-none');
    });

    showLoginBtn.addEventListener('click', (e) => {
        e.preventDefault();
        registerSection.classList.add('d-none');
        loginSection.classList.remove('d-none');
    });

    const togglePasswordBtns = document.querySelectorAll('.toggle-password');
    togglePasswordBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const targetId = this.getAttribute('data-target');
            const inputField = document.getElementById(targetId);
            const icon = this.querySelector('i');

            if (inputField.type === 'password') {
                inputField.type = 'text';
                icon.classList.remove('bi-eye');
                icon.classList.add('bi-eye-slash');
            } else {
                inputField.type = 'password';
                icon.classList.remove('bi-eye-slash');
                icon.classList.add('bi-eye');
            }
        });
    });

    const registerForm = document.getElementById('registerForm');
    const regPassword = document.getElementById('regPassword');
    const regConfirmPassword = document.getElementById('regConfirmPassword');
    const passwordError = document.getElementById('passwordError');

    registerForm.addEventListener('submit', (e) => {
        e.preventDefault();
        if (regPassword.value !== regConfirmPassword.value) {
            passwordError.classList.remove('d-none');
            regConfirmPassword.classList.add('is-invalid');
        } else {
            passwordError.classList.add('d-none');
            regConfirmPassword.classList.remove('is-invalid');
            
            const name = registerForm.querySelector('input[placeholder="Juan Dela Cruz"]').value;
            const email = registerForm.querySelector('input[type="email"]').value;
            const password = regPassword.value;

            // Updated path
            fetch('register.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ name, email, password })
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    alert(data.message);
                    document.getElementById('showLoginBtn').click(); 
                } else {
                    alert(data.message); 
                }
            });
        }
    });

    regConfirmPassword.addEventListener('input', () => {
        passwordError.classList.add('d-none');
        regConfirmPassword.classList.remove('is-invalid');
    });

    const loginForm = document.getElementById('loginForm');
    loginForm.addEventListener('submit', (e) => {
        e.preventDefault();
        const email = loginForm.querySelector('input[type="email"]').value;
        const password = document.getElementById('loginPassword').value;

        // Updated path
        fetch('login.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ email, password })
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                // Updated path
                window.location.href = 'dashboard.php'; 
            } else {
                alert(data.message); 
            }
        });
    });
});