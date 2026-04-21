<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <style>
        body { background-color: #f4f7f6; padding: 40px 0; }
        .container-box { max-width: 600px; margin: auto; background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
        .error { color: #dc3545; font-size: 0.875em; margin-top: 5px; }
        input.error, select.error { border-color: #dc3545; }
    </style>
</head>
<body>

<div class="container">
    <div class="container-box">
        
        <?php if ($_SERVER["REQUEST_METHOD"] != "POST"): ?>

            <h2 class="text-center mb-4">Student Registration Form</h2>
            <form id="regForm" action="" method="post">
                
                <div class="mb-3">
                    <label for="name" class="form-label">Name:</label>
                    <input type="text" name="name" class="form-control" id="name">
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email:</label>
                    <input type="email" name="email" class="form-control" id="email">
                </div>

                <div class="mb-3">
                    <label class="form-label d-block">Gender:</label>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="gender" value="Male" id="m">
                        <label class="form-check-label" for="m">Male</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="gender" value="Female" id="f">
                        <label class="form-check-label" for="f">Female</label>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label d-block">Courses:</label>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="courses[]" value="Python" id="c1">
                        <label class="form-check-label" for="c1">Python</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="courses[]" value="Java" id="c2">
                        <label class="form-check-label" for="c2">Java</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="courses[]" value="C++" id="c3">
                        <label class="form-check-label" for="c3">C++</label>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="department" class="form-label">Department:</label>
                    <select name="department" class="form-select" id="department">
                        <option value="">Select Department</option>
                        <option value="Computer Science">Computer Science</option>
                        <option value="Information Technology">Information Technology</option>
                        <option value="Electronics">Electronics</option>
                    </select>
                </div>

                <input type="submit" name="submit" value="Register" class="btn btn-primary w-100 fw-bold">
            </form>

        <?php else: ?>
            <!-- SECTION 2: DISPLAY DETAILS (From Image 3) -->
            <h2 class="text-center mb-4">Student Registration Details</h2>
            <div class="alert alert-dark">
                <?php
                    echo "<strong>Name:</strong> " . htmlspecialchars($_POST["name"]) . "<br>";
                    echo "<strong>Email:</strong> " . htmlspecialchars($_POST["email"]) . "<br>";
                    echo "<strong>Gender:</strong> " . (isset($_POST["gender"]) ? $_POST["gender"] : "Not selected") . "<br>";

                    if (!empty($_POST["courses"])) {
                        echo "<strong>Courses:</strong> " . implode(", ", $_POST["courses"]) . "<br>";
                    } else {
                        echo "<strong>Courses:</strong> None selected<br>";
                    }

                    echo "<strong>Department:</strong> " . $_POST["department"] . "<br>";
                ?>
            </div>
            <a href="studentregistrationpage.php" class="btn btn-danger w-100">Back to Registration</a>
        <?php endif; ?>

    </div>
</div>

<!-- Scripts: jQuery and Validation -->
<script src="https://jquery.com"></script>
<script src="https://jsdelivr.net"></script>

<script>
$(document).ready(function() {
    $("#regForm").validate({
        rules: {
            name: { required: true, minlength: 2 },
            email: { required: true, email: true },
            gender: "required",
            "courses[]": { required: true },
            department: "required"
        },
        messages: {
            name: "Enter your full name",
            email: "Enter a valid email address",
            gender: "Pick a gender",
            "courses[]": "Pick at least one course",
            department: "Select your department"
        },
        errorElement: "div",
        errorPlacement: function(error, element) {
            error.addClass("error");
            if (element.is(":radio") || element.is(":checkbox")) {
                error.insertAfter(element.closest(".mb-3").find(".form-label"));
            } else {
                error.insertAfter(element);
            }
        }
    });
});
</script>
</body>
</html>
