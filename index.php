<!DOCTYPE html>
<html>
<head>
    <title>Task 1 - ApexPlanet Internship</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="container">
        <h1>Welcome to ApexPlanet Internship</h1>

        <p>Task 1 Completed Successfully</p>

        <h3>Technologies Used</h3>

        <ul>
            <li>PHP</li>
            <li>HTML</li>
            <li>CSS</li>
            <li>GitHub</li>
        </ul>

        <button onclick="showMessage()">
            Click Me
        </button>

        <p id="msg"></p>
    </div>

    <script>
        function showMessage() {
            document.getElementById("msg").innerHTML =
            "PHP Environment is Working Successfully!";
        }
    </script>

</body>
</html>