$(document).ready(function () {
    var emails = false;
    var pass = false;
    var ages = false;
    var phones = false;


    
    // Optional: Form validation
    $('#signup-form').submit(function (event) {
        var emailFormat = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        var passwordFormat = /^.{8,}$/;
        var email = $('#email').val();
        var password = $('#password').val();


        if (!emailFormat.test(email)) {
            alert('Please enter a valid email address.');
            event.preventDefault();
        } else {
            emails = true;
            event.preventDefault();
        }

        if (!passwordFormat.test(password)) {
            alert('Password must be at least 8 characters long.');
            event.preventDefault();
        } else {
            pass = true;
            event.preventDefault();
        }
    });



    // Form validation
    $('#signupForm').submit(function (event) {
        var age = $('#age').val();

        // Check if age is exactly 2 digits
        if (age.length !== 2) {
            alert('Please enter a valid age with 2 digits.');
            event.preventDefault();
        } else {
            ages = true;
            event.preventDefault();
        }
    });


    $("#signup-form").submit(function (event) {
        event.preventDefault(); // prevent form submission 


        // Get the phone number input value
        const phoneNumberInput = $("#phone").val().trim();

        // Regular expression to match Philippine phone numbers (starting with +63 or 0 followed by 9 digits)
        const phoneNumberRegex = /^(?:\+?63|0)?\d{10}$/;

        // Validate the phone number against the regex
        if (phoneNumberRegex.test(phoneNumberInput)) {
            // Valid phone number
            phones = true;
            // Here you can submit the form or perform any other action
        } else {
            // Invalid phone number
            alert("Please enter a valid phone number for the Philippines.");
        }
    });

    // Final form submission
    $("#signup-form").on("submit", function (event) {
        event.preventDefault(); // prevent form submission 
        // Check if all validations are true
        if (emailValid && passwordValid && ageValid && phoneValid) {
            // Get form data
            var formData = $(this).serializeArray();
            // Display form data in console
            console.log(formData);
            // Example: You can add form validation or send data to server here
            alert("Form submitted successfully!");
        } else {
            // If any validation fails, display an error message
            alert("Please fill out the form correctly before submitting.");
        }
    });


    $('#accounts').click(function() {
        $('.signup-container').toggleClass('show');
    });

    $("#signup-box").click(function() {
        // Redirect to another file
        window.location.href = "index.html";
    });


});
