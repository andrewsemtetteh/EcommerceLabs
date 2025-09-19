$(document).ready(function() {
    $('#login-form').submit(function(e) {
        e.preventDefault();

        const email = $('#email').val().trim();
        const password = $('#password').val();

        // Basic validation
        if (email === '' || password === '') {
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: 'Please fill in all fields!',
            });
            return;
        }

        // Email validation using regex
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(email)) {
            Swal.fire({
                icon: 'error',
                title: 'Invalid Email',
                text: 'Please enter a valid email address!',
            });
            return;
        }

        // Password validation - at least 6 characters
        if (password.length < 6) {
            Swal.fire({
                icon: 'error',
                title: 'Invalid Password',
                text: 'Password must be at least 6 characters long!',
            });
            return;
        }

        // Show loading state
        $('#loading').addClass('show');
        $('#login-text').hide();
        $('#login-btn').prop('disabled', true);

        // Make AJAX request
        $.ajax({
            url: '../actions/login_customer_action.php',
            type: 'POST',
            data: {
                email: email,
                password: password
            },
            success: function(response) {
                // Hide loading state
                $('#loading').removeClass('show');
                $('#login-text').show();
                $('#login-btn').prop('disabled', false);

                if (response.status === 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success',
                        text: response.message,
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => {
                        window.location.href = response.redirect;
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Login Failed',
                        text: response.message,
                    });
                }
            },
            error: function() {
                // Hide loading state
                $('#loading').removeClass('show');
                $('#login-text').show();
                $('#login-btn').prop('disabled', false);

                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: 'An error occurred! Please try again later.',
                });
            }
        });
    });
});
