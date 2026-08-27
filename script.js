const form = document.querySelector('form');

form.addEventListener('submit', (e) => {
    e.preventDefault();

    const captchaResponse = grecaptcha.getResponse();

    if (!captchaResponse.length > 0) {
        alert("Fill out the captcha");
        throw new Error("");

    }

    const fd = new FormData(e.target);
    const params = new URLSearchParams(fd);


    fetch('http://httpbin.org/post', {
        method: "POST",
        body: URLSearchParams,
    })
        .then(res => res.json())
        .then(data => console.log(data))
        .catch(err => console.error(err))

})

$(document).ready(function () {
    var emailValid = false;
    var passwordValid = false;
    var ageValid = false;
    var phoneValid = false;

    $('#signup-form').submit(function (event) {
        // Reset validation flags
        emailValid = false;
        passwordValid = false;
        ageValid = false;
        phoneValid = false;

        // Email validation
        var emailFormat = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        var email = $('#email').val();
        if (!emailFormat.test(email)) {
            alert('Please enter a valid email address.');
            event.preventDefault();
        } else {
            emailValid = true;
        }

        // Password validation
        var passwordFormat = /^.{8,}$/;
        var password = $('#password').val();
        if (!passwordFormat.test(password)) {
            alert('Password must be at least 8 characters long.');
            event.preventDefault();
        } else {
            passwordValid = true;
        }

        // Age validation
        var age = $('#age').val();
        if (age.length !== 2) {
            alert('Please enter a valid age with 2 digits.');
            event.preventDefault();
        } else {
            ageValid = true;
        }

        // Phone number validation
        var phoneNumberInput = $('#phone').val().trim();
        var phoneNumberRegex = /^(?:\+?63|0)?\d{10}$/;
        if (!phoneNumberRegex.test(phoneNumberInput)) {
            alert('Please enter a valid phone number for the Philippines.');
            event.preventDefault();
        } else {
            phoneValid = true;
        }

        // Check if all validations passed before submitting the form
        if (emailValid && passwordValid && ageValid && phoneValid) {
            // If all validations are true, allow form submission
            return true;
        } else {
            // If any validation fails, prevent form submission
            event.preventDefault();
        }
    });



});

